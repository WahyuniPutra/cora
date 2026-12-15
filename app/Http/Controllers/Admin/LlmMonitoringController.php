<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InterviewSession;
use App\Models\LlmUsageLog;
use App\Models\Message;
use App\Models\Project;
use App\Models\Setting;
use App\Services\GeminiClient;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class LlmMonitoringController extends Controller
{
    public function index(Request $request, GeminiClient $llm)
    {
        $providerFilter = (string) $request->query('provider', '');
        $statusFilter = (string) $request->query('status', '');
        $typeFilter = (string) $request->query('request_type', '');

        $metrics = $this->collectUsageMetrics($llm);

        // Paginated request log
        $logsQuery = LlmUsageLog::latest('created_at');
        if (in_array($providerFilter, ['openai', 'gemini'], true)) {
            $logsQuery->where('provider', $providerFilter);
        }
        if (in_array($statusFilter, [LlmUsageLog::STATUS_SUCCESS, LlmUsageLog::STATUS_ERROR], true)) {
            $logsQuery->where('status', $statusFilter);
        }
        if (in_array($typeFilter, [LlmUsageLog::TYPE_CHAT, LlmUsageLog::TYPE_EMBEDDING], true)) {
            $logsQuery->where('request_type', $typeFilter);
        }
        $logs = $logsQuery->paginate(15)->withQueryString();

        return view('admin.monitoring.llm_usage', array_merge($metrics, [
            'logs' => $logs,
            'providerFilter' => $providerFilter,
            'statusFilter' => $statusFilter,
            'typeFilter' => $typeFilter,
        ]));
    }

    /**
     * GET /admin/monitoring/llm-usage/export-pdf
     * Ekspor Laporan Eksekutif Mendalam Pemakaian API Key LLM (PDF) sesuai preferensi bahasa (ID / EN).
     * Secara default memanfaatkan LLM aktif untuk menyusun narasi analisis & kesimpulan mendalam,
     * lalu langsung memasukkan log panggilan LLM pembuatan laporan itu sendiri ke dalam total & sampel PDF.
     */
    public function exportExecutivePdf(Request $request, GeminiClient $llm)
    {
        $requestedLang = strtolower((string) $request->query('lang', ''));
        $locale = in_array($requestedLang, ['id', 'en'], true)
            ? $requestedLang
            : (app()->getLocale() === 'en' ? 'en' : 'id');
        $isEn = $locale === 'en';
        $useAiNarrative = $request->query('ai', '1') !== '0';

        $maxLogIdBefore = (int) (LlmUsageLog::max('id') ?? 0);

        // 1. Kumpulkan metrik awal untuk bahan prompt LLM & fallback deterministik
        $preMetrics = $this->collectUsageMetrics($llm);
        $preDeep = $this->collectDeepAnalytics($preMetrics);
        $baseNarrative = $this->buildExecutiveNarrative($preMetrics, $isEn, $preDeep);

        // 2. Panggil LLM untuk menyusun analisis deskriptif & kesimpulan (otomatis tercatat di llm_usage_logs)
        $aiNarrative = null;
        $narrativeSource = 'deterministic';
        if ($useAiNarrative && ($preMetrics['activeKeyConfigured'] ?? false)) {
            $aiNarrative = $this->synthesizeNarrativeWithLlm($llm, $preMetrics, $preDeep, $isEn);
            if ($aiNarrative !== null) {
                $narrativeSource = 'llm';
            }
        }

        // 3. Re-query metrik & sampel SETELAH panggilan LLM selesai agar request pembuatan laporan
        //    ikut langsung terhitung di KPI, total token, biaya, grafik 14 hari, dan tabel sampel Request In/Out!
        $reportGenLog = LlmUsageLog::where('id', '>', $maxLogIdBefore)
            ->latest('id')
            ->first();

        if ($reportGenLog) {
            $metrics = $this->collectUsageMetrics($llm);
            $deepAnalytics = $this->collectDeepAnalytics($metrics);
            $narrative = $this->buildExecutiveNarrative($metrics, $isEn, $deepAnalytics);
        } else {
            $metrics = $preMetrics;
            $deepAnalytics = $preDeep;
            $narrative = $baseNarrative;
        }

        if ($aiNarrative !== null) {
            foreach ([
                'executive_summary',
                'executive_takeaway',
                'budget_analysis',
                'performance_analysis',
                'trend_analysis',
            ] as $field) {
                if (! empty($aiNarrative[$field])) {
                    $narrative[$field] = $aiNarrative[$field];
                }
            }

            if (! empty($aiNarrative['conclusion_paragraphs'])) {
                $narrative['conclusion_paragraphs'] = $aiNarrative['conclusion_paragraphs'];
            }
        }

        $narrative['source'] = $narrativeSource;

        $recentErrors = LlmUsageLog::where('status', LlmUsageLog::STATUS_ERROR)
            ->latest('created_at')
            ->limit(5)
            ->get();

        $firstLogAt = LlmUsageLog::min('created_at');
        $lastLogAt = LlmUsageLog::max('created_at');

        $exportedAt = now()->timezone('Asia/Jakarta');

        $pdf = Pdf::loadView('admin.monitoring.llm_usage_executive_pdf', array_merge($metrics, [
            'isEn' => $isEn,
            'locale' => $locale,
            'deep' => $deepAnalytics,
            'narrative' => $narrative,
            'narrativeSource' => $narrativeSource,
            'reportGenLog' => $reportGenLog,
            'recentErrors' => $recentErrors,
            'firstLogAt' => $firstLogAt ? Carbon::parse($firstLogAt)->timezone('Asia/Jakarta') : null,
            'lastLogAt' => $lastLogAt ? Carbon::parse($lastLogAt)->timezone('Asia/Jakarta') : null,
            'exportedAt' => $exportedAt,
            'generatedBy' => Auth::user()?->name ?? 'Administrator',
            'logoDataUri' => $this->getPdfLogoDataUri(),
        ]))->setPaper('a4', 'portrait');

        $fileName = $isEn
            ? 'executive-llm-api-usage-report-' . $exportedAt->format('Y-m-d') . '.pdf'
            : 'laporan-eksekutif-pemakaian-api-llm-' . $exportedAt->format('Y-m-d') . '.pdf';

        return $pdf->download($fileName);
    }

    /**
     * Gunakan LLM aktif untuk menyusun narasi analisis eksekutif & kesimpulan yang mendalam,
     * berbasis 100% pada metrik terverifikasi (tanpa mengarang angka). Mengembalikan null jika gagal
     * sehingga PDF tetap ter-generate aman melalui fallback deterministik.
     */
    public function synthesizeNarrativeWithLlm(GeminiClient $llm, array $metrics, array $deep, bool $isEn): ?array
    {
        $chatStats = $deep['type_stats'][LlmUsageLog::TYPE_CHAT] ?? [];
        $embStats = $deep['type_stats'][LlmUsageLog::TYPE_EMBEDDING] ?? [];
        $overallLat = $deep['overall_latency'] ?? [];
        $platCtx = $deep['platform_context'] ?? [];

        $facts = [
            'provider' => strtoupper((string) ($metrics['activeProvider'] ?? '')),
            'chat_model' => (string) ($metrics['activeModel'] ?? ''),
            'embedding_model' => (string) ($metrics['activeEmbeddingModel'] ?? ''),
            'masked_api_key' => (string) ($metrics['activeKeyMasked'] ?? '-'),
            'total_requests' => (int) ($metrics['totalRequests'] ?? 0),
            'success_requests' => (int) ($metrics['successRequests'] ?? 0),
            'error_requests' => (int) ($metrics['errorRequests'] ?? 0),
            'success_rate_pct' => (float) ($metrics['successRate'] ?? 100),
            'prompt_tokens' => (int) ($metrics['promptTokens'] ?? 0),
            'completion_tokens' => (int) ($metrics['completionTokens'] ?? 0),
            'total_tokens' => (int) ($metrics['totalTokens'] ?? 0),
            'total_cost_usd' => round((float) ($metrics['totalCostUsd'] ?? 0), 6),
            'budget_usd' => round((float) ($metrics['budgetUsd'] ?? 0), 2),
            'remaining_usd' => round((float) ($metrics['remainingUsd'] ?? 0), 4),
            'budget_used_pct' => (float) ($metrics['budgetUsedPct'] ?? 0),
            'alert_pct' => (int) ($metrics['alertPct'] ?? 80),
            'credit_expiry' => (string) ($metrics['creditExpiry'] ?? ''),
            'days_until_expiry' => $metrics['daysUntilExpiry'],
            'month_requests' => (int) ($metrics['monthRequests'] ?? 0),
            'month_tokens' => (int) ($metrics['monthTokens'] ?? 0),
            'month_cost_usd' => round((float) ($metrics['monthCostUsd'] ?? 0), 6),
            'overall_latency_ms' => $overallLat,
            'chat_workload' => $chatStats,
            'embedding_workload' => $embStats,
            'chat_input_output_ratio' => $deep['chat_in_out_ratio'] ?? 0,
            'platform_context' => $platCtx,
            'daily_14d_active' => collect($metrics['dailyChart'] ?? [])
                ->filter(fn ($d) => ($d['requests'] ?? 0) > 0)
                ->values()
                ->all(),
            'note_about_this_call' => 'This report synthesis itself executes 1 chat API call that will be logged immediately and added to the final KPI tables right after this narrative is returned.',
        ];

        $factsJson = json_encode($facts, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        if ($isEn) {
            $system = <<<'SYS'
You are a Principal AI Infrastructure & Cost Governance Analyst writing a sharp, evidence-driven Executive Report on LLM API Key usage for the CORA (Conversational Oracle for Requirements Analysis) platform.

STRICT QUALITY & GROUNDING RULES:
1. Rely EXCLUSIVELY on the verified quantitative telemetry provided in the JSON input. NEVER invent, guess, or alter numbers.
2. EVERY SINGLE SECTION MUST CITE CONCRETE NUMBERS from the telemetry (exact request counts, percentages, token counts, USD spend, P50/P95 latency ms, expiry dates, projected capacity).
3. STRICTLY BAN generic corporate fluff and empty AI platitudes such as "demonstrates high operational readiness", "supports strategic organizational goals", "enhances productivity and output quality", "efficient and effective requirements analysis", or "In conclusion, this report shows...". Start directly with concrete evidence and verdicts.
4. Write in crisp, authoritative, factual executive English prose. DO NOT use markdown syntax (no asterisks **, no bullet points, no headings inside values).
5. Return ONLY a valid raw JSON object with these exact 6 keys:
   - "executive_summary": string (1 dense factual paragraph, 4-5 sentences with exact provider, models, total requests, success rate, error count, total input/output tokens, USD spend, and remaining credit + expiry date).
   - "executive_takeaway": string (1 sharp comparative paragraph, 2-3 sentences contrasting Chat vs. Embedding share of volume and cost, plus exact cost per interview and projected remaining interview capacity).
   - "budget_analysis": string (1 detailed financial paragraph, 4-5 sentences analyzing cumulative & monthly spend, cost per 1,000 calls, estimated cost per full interview, remaining runway in calls/sessions/active days, and reconciliation with OpenAI Analytics -> Spend).
   - "performance_analysis": string (1 technical performance paragraph, 4-5 sentences contrasting overall and per-type Min/P50/P95/Max latency, explaining why Chat P95 is higher due to long-context summarization prompts and input:output ratio vs. sub-second RAG embeddings).
   - "trend_analysis": string (1 analytical paragraph, 3-4 sentences naming exact active day count in the last 14 days, peak date with exact request/token/cost figures, daily average, and operational cause of peak load).
   - "conclusion_paragraphs": array of EXACTLY 2 concrete, data-backed concluding paragraphs (NO generic filler):
       * Paragraph 1 (Operational & Technical Verdict): State the exact verdict on API stability and workload profile using actual figures—total requests, success rate & error count, Chat vs. Embedding split, total tokens, and Chat vs. Embedding P50/P95 latency—highlighting the concrete engineering trade-off (fast RAG retrieval vs. heavier long-context Chat synthesis).
       * Paragraph 2 (Financial Runway, Expiry & Governance Verdict): State the exact financial verdict using actual USD spent (% of ceiling), exact remaining USD balance, projected remaining full interviews, exact credit expiration date & remaining days (explicitly flagging renewal/rotation timing if close), plus the concrete privacy/security posture (masked keys, telemetry-only logging with zero stakeholder dialogue stored, and reconciliation with OpenAI Analytics -> Spend).
SYS;
            $user = "Synthesize the executive report narrative JSON strictly from this verified CORA LLM telemetry:\n{$factsJson}";
        } else {
            $system = <<<'SYS'
Anda adalah Principal Analyst Infrastruktur AI & Tata Kelola Biaya yang menyusun Laporan Eksekutif pemakaian API Key LLM berbasis bukti kuantitatif untuk platform CORA (Conversational Oracle for Requirements Analysis).

ATURAN KUALITAS & AKURASI KETAT:
1. Gunakan HANYA data telemetri terverifikasi yang diberikan dalam input JSON. DILARANG mengarang, menebak, atau mengubah angka.
2. SETIAP BAGIAN WAJIB MENYEBUTKAN ANGKA SPESIFIK dari data (jumlah request, persentase keberhasilan, jumlah error, total token input/output, biaya USD, persentase kuota, latensi P50/P95 dalam ms, tanggal kedaluwarsa, proyeksi kapasitas sesi).
3. DILARANG KERAS menulis kalimat klise/normatif kosong khas AI seperti "Kesimpulan dari laporan ini menunjukkan...", "kesiapan operasional yang tinggi", "mendukung tujuan strategis organisasi", "meningkatkan produktivitas dan kualitas output", atau "layanan analisis persyaratan yang efisien dan efektif". Gunakan istilah "elisitasi kebutuhan" (bukan "analisis persyaratan") dan langsung tulis temuan faktual serta keputusan konkret.
4. Tulis dalam Bahasa Indonesia formal, lugas, padat data, dan bernilai bagi pimpinan proyek maupun penguji skripsi. DILARANG menggunakan format markdown (tanpa tanda bintang **, tanpa bullet points, tanpa judul di dalam teks).
5. Kembalikan HANYA objek JSON valid dengan tepat 6 key berikut:
   - "executive_summary": string (1 paragraf padat 4-5 kalimat memuat provider, model aktif, total request, tingkat keberhasilan & error, total token input/output, estimasi biaya USD, serta sisa saldo & tanggal kedaluwarsa).
   - "executive_takeaway": string (1 paragraf sorotan tajam 2-3 kalimat membandingkan porsi volume vs porsi biaya Chat terhadap Embedding, biaya per sesi wawancara, dan proyeksi jumlah sesi wawancara tersisa).
   - "budget_analysis": string (1 paragraf finansial mendalam 4-5 kalimat mengulas realisasi biaya total & bulan berjalan, biaya per 1.000 request, biaya per sesi wawancara penuh, proyeksi ketahanan kuota dalam sesi/hari aktif, serta perlunya rekonsiliasi dengan OpenAI Analytics -> Spend).
   - "performance_analysis": string (1 paragraf teknis 4-5 kalimat mengulas distribusi latensi Min/P50/P95/Max, kontras latensi Chat vs Embedding, rasio token Input:Output, serta alasan teknis lonjakan P95 pada sintesis ringkasan/resume berkonteks panjang).
   - "trend_analysis": string (1 paragraf analitis 3-4 kalimat menyebut jumlah hari aktif 14 hari terakhir, tanggal puncak beserta angka request/token/biayanya, rata-rata harian, dan kaitan lonjakan dengan gelombang evaluasi).
   - "conclusion_paragraphs": array berisi TEPAT 2 paragraf kesimpulan padat data & keputusan konkret (TANPA basa-basi klise):
       * Paragraf 1 (Vonis Kinerja & Beban Kerja Aktual): Langsung simpulkan kondisi teknis nyata dengan menyebut total request, tingkat keberhasilan & jumlah error, porsi Chat vs Embedding, total token, serta angka latensi P50/P95 Chat dibanding Embedding — jelaskan secara konkret apa artinya bagi kelancaran sesi wawancara stakeholder.
       * Paragraf 2 (Vonis Biaya, Tenggat Kredit & Tindak Lanjut Tata Kelola): Langsung simpulkan posisi anggaran nyata dengan menyebut total biaya USD (% dari plafon), sisa saldo USD, proyeksi berapa sesi wawancara penuh yang masih tertampung, tanggal kedaluwarsa kredit beserta sisa harinya (tegaskan tindak lanjut perpanjangan/rotasi bila tenggat dekat), serta kepastian kepatuhan privasi AI-Consent (API key tersamar, log hanya menyimpan metrik token/biaya tanpa teks percakapan pribadi, dan rekonsiliasi berkala dengan OpenAI Analytics -> Spend).
SYS;
            $user = "Susun JSON narasi laporan eksekutif berbasis data secara ketat dari telemetri LLM CORA terverifikasi berikut:\n{$factsJson}";
        }

        try {
            $raw = $llm->chat([
                ['role' => 'system', 'content' => $system],
                ['role' => 'user', 'content' => $user],
            ], [
                'temperature' => 0.15,
                'max_retries' => 1,
                'timeout_seconds' => 25,
            ]);

            $cleaned = trim($raw);
            if (preg_match('/```(?:json)?\s*(\{.*\})\s*```/s', $cleaned, $m)) {
                $cleaned = $m[1];
            } elseif (preg_match('/(\{.*\})/s', $cleaned, $m)) {
                $cleaned = $m[1];
            }

            $parsed = json_decode($cleaned, true);
            if (! is_array($parsed)) {
                return null;
            }

            $sanitize = static function ($value): string {
                if (! is_string($value)) {
                    return '';
                }
                $clean = str_replace(['**', '__', '##', '###'], '', $value);

                return trim(preg_replace('/\s+/u', ' ', $clean) ?? '');
            };

            $result = [
                'executive_summary' => $sanitize($parsed['executive_summary'] ?? ''),
                'executive_takeaway' => $sanitize($parsed['executive_takeaway'] ?? ''),
                'budget_analysis' => $sanitize($parsed['budget_analysis'] ?? ''),
                'performance_analysis' => $sanitize($parsed['performance_analysis'] ?? ''),
                'trend_analysis' => $sanitize($parsed['trend_analysis'] ?? ''),
                'conclusion_paragraphs' => [],
            ];

            if (is_array($parsed['conclusion_paragraphs'] ?? null)) {
                foreach ($parsed['conclusion_paragraphs'] as $p) {
                    $cleanP = $sanitize($p);
                    if ($cleanP !== '') {
                        $result['conclusion_paragraphs'][] = $cleanP;
                    }
                }
            } elseif (is_string($parsed['conclusion_paragraphs'] ?? null)) {
                $cleanP = $sanitize($parsed['conclusion_paragraphs']);
                if ($cleanP !== '') {
                    $result['conclusion_paragraphs'][] = $cleanP;
                }
            }

            // Pastikan minimal executive_summary & conclusion_paragraphs benar-benar terisi
            if ($result['executive_summary'] === '' || empty($result['conclusion_paragraphs'])) {
                return null;
            }

            return $result;
        } catch (\Throwable $e) {
            Log::warning('Executive PDF LLM narrative synthesis failed, using deterministic fallback: ' . $e->getMessage());

            return null;
        }
    }

    /**
     * Kumpulkan metrik lengkap pemakaian API Key LLM untuk halaman dashboard & laporan eksekutif PDF.
     */
    public function collectUsageMetrics(GeminiClient $llm): array
    {
        $activeProvider = $llm->activeProvider();
        $activeModel = $llm->activeModel();
        $activeEmbeddingModel = $activeProvider === 'openai'
            ? (string) config('openai.embedding_model', 'text-embedding-3-small')
            : 'gemini-embedding-001';

        $openaiKey = (string) config('openai.api_key');
        $geminiKey = (string) config('gemini.api_key');
        $activeKey = $activeProvider === 'openai' ? $openaiKey : $geminiKey;

        // Budget / Allowance settings
        $budgetUsd = (float) Setting::get('llm_budget_usd', 100.00);
        $creditExpiry = (string) Setting::get('llm_credit_expiry', '2027-01-04');
        $alertPct = (int) Setting::get('llm_budget_alert_pct', 80);

        $expiryDate = null;
        $daysUntilExpiry = null;
        if ($creditExpiry !== '') {
            try {
                $expiryDate = Carbon::parse($creditExpiry)->endOfDay();
                $daysUntilExpiry = (int) now()->startOfDay()->diffInDays($expiryDate->copy()->startOfDay(), false);
            } catch (\Throwable $e) {
                $expiryDate = null;
            }
        }

        // KPI aggregates (all time & current month)
        $allTime = LlmUsageLog::selectRaw('
            COUNT(*) as total_requests,
            SUM(CASE WHEN status = "success" THEN 1 ELSE 0 END) as success_requests,
            SUM(CASE WHEN status = "error" THEN 1 ELSE 0 END) as error_requests,
            COALESCE(SUM(prompt_tokens), 0) as prompt_tokens,
            COALESCE(SUM(completion_tokens), 0) as completion_tokens,
            COALESCE(SUM(total_tokens), 0) as total_tokens,
            COALESCE(SUM(estimated_cost_usd), 0) as total_cost_usd,
            COALESCE(AVG(CASE WHEN latency_ms IS NOT NULL THEN latency_ms END), 0) as avg_latency_ms
        ')->first();

        $monthStart = now()->startOfMonth();
        $monthStats = LlmUsageLog::where('created_at', '>=', $monthStart)
            ->selectRaw('
                COUNT(*) as month_requests,
                COALESCE(SUM(total_tokens), 0) as month_tokens,
                COALESCE(SUM(estimated_cost_usd), 0) as month_cost_usd
            ')->first();

        $totalCostUsd = (float) ($allTime->total_cost_usd ?? 0);
        $remainingUsd = max(0, $budgetUsd - $totalCostUsd);
        $budgetUsedPct = $budgetUsd > 0 ? min(100, round(($totalCostUsd / $budgetUsd) * 100, 2)) : 0;

        $totalReq = (int) ($allTime->total_requests ?? 0);
        $successReq = (int) ($allTime->success_requests ?? 0);
        $errorReq = (int) ($allTime->error_requests ?? 0);
        $successRate = $totalReq > 0 ? round(($successReq / $totalReq) * 100, 1) : 100.0;

        // Model breakdown
        $modelBreakdown = LlmUsageLog::selectRaw('
            provider,
            model,
            request_type,
            COUNT(*) as requests_count,
            SUM(CASE WHEN status = "success" THEN 1 ELSE 0 END) as success_count,
            SUM(CASE WHEN status = "error" THEN 1 ELSE 0 END) as error_count,
            COALESCE(SUM(prompt_tokens), 0) as prompt_tokens,
            COALESCE(SUM(completion_tokens), 0) as completion_tokens,
            COALESCE(SUM(total_tokens), 0) as total_tokens,
            COALESCE(SUM(estimated_cost_usd), 0) as cost_usd,
            COALESCE(AVG(CASE WHEN latency_ms IS NOT NULL THEN latency_ms END), 0) as avg_latency_ms
        ')
            ->groupBy('provider', 'model', 'request_type')
            ->orderByDesc('requests_count')
            ->get();

        // Daily usage last 14 days
        $since = now()->subDays(13)->startOfDay();
        $dailyRows = LlmUsageLog::where('created_at', '>=', $since)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as requests, COALESCE(SUM(total_tokens), 0) as tokens, COALESCE(SUM(estimated_cost_usd), 0) as cost_usd')
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('day')
            ->get()
            ->keyBy('day');

        $dailyChart = [];
        $maxDailyRequests = 1;
        for ($i = 13; $i >= 0; $i--) {
            $dayKey = now()->subDays($i)->format('Y-m-d');
            $row = $dailyRows->get($dayKey);
            $reqCount = (int) ($row->requests ?? 0);
            if ($reqCount > $maxDailyRequests) {
                $maxDailyRequests = $reqCount;
            }
            $dailyChart[] = [
                'date' => $dayKey,
                'label' => Carbon::parse($dayKey)->format('d M'),
                'requests' => $reqCount,
                'tokens' => (int) ($row->tokens ?? 0),
                'cost_usd' => (float) ($row->cost_usd ?? 0),
            ];
        }

        return [
            'activeProvider' => $activeProvider,
            'activeModel' => $activeModel,
            'activeEmbeddingModel' => $activeEmbeddingModel,
            'activeKeyConfigured' => trim($activeKey) !== '',
            'activeKeyMasked' => $this->maskKey($activeKey),
            'openaiKeyConfigured' => trim($openaiKey) !== '',
            'openaiKeyMasked' => $this->maskKey($openaiKey),
            'geminiKeyConfigured' => trim($geminiKey) !== '',
            'geminiKeyMasked' => $this->maskKey($geminiKey),
            'budgetUsd' => $budgetUsd,
            'creditExpiry' => $creditExpiry,
            'expiryDate' => $expiryDate,
            'daysUntilExpiry' => $daysUntilExpiry,
            'alertPct' => $alertPct,
            'totalCostUsd' => $totalCostUsd,
            'remainingUsd' => $remainingUsd,
            'budgetUsedPct' => $budgetUsedPct,
            'monthCostUsd' => (float) ($monthStats->month_cost_usd ?? 0),
            'monthRequests' => (int) ($monthStats->month_requests ?? 0),
            'monthTokens' => (int) ($monthStats->month_tokens ?? 0),
            'totalRequests' => $totalReq,
            'successRequests' => $successReq,
            'errorRequests' => $errorReq,
            'successRate' => $successRate,
            'promptTokens' => (int) ($allTime->prompt_tokens ?? 0),
            'completionTokens' => (int) ($allTime->completion_tokens ?? 0),
            'totalTokens' => (int) ($allTime->total_tokens ?? 0),
            'avgLatencyMs' => (int) round((float) ($allTime->avg_latency_ms ?? 0)),
            'modelBreakdown' => $modelBreakdown,
            'dailyChart' => $dailyChart,
            'maxDailyRequests' => $maxDailyRequests,
        ];
    }

    /**
     * Kumpulkan statistik distribusi mendalam: Chat vs Embedding, persentil latensi (Min/P50/P95/Max),
     * statistik token, korelasi beban operasional CORA, tarif referensi, dan contoh sampel Request In/Out aktual.
     */
    public function collectDeepAnalytics(array $metrics): array
    {
        $totalReq = max(0, (int) ($metrics['totalRequests'] ?? 0));
        $totalTokens = max(0, (int) ($metrics['totalTokens'] ?? 0));
        $totalCost = (float) ($metrics['totalCostUsd'] ?? 0);
        $remainingUsd = (float) ($metrics['remainingUsd'] ?? 0);

        // 1. Distribusi Chat vs Embedding + Min/P50/P95/Max Latency & Token Stats
        $typeStats = [];
        foreach ([LlmUsageLog::TYPE_CHAT, LlmUsageLog::TYPE_EMBEDDING] as $type) {
            $agg = LlmUsageLog::where('request_type', $type)
                ->selectRaw('
                    COUNT(*) as req_count,
                    SUM(CASE WHEN status = "success" THEN 1 ELSE 0 END) as success_count,
                    SUM(CASE WHEN status = "error" THEN 1 ELSE 0 END) as error_count,
                    COALESCE(SUM(prompt_tokens), 0) as prompt_tokens,
                    COALESCE(SUM(completion_tokens), 0) as completion_tokens,
                    COALESCE(SUM(total_tokens), 0) as total_tokens,
                    COALESCE(AVG(prompt_tokens), 0) as avg_prompt_tokens,
                    COALESCE(AVG(completion_tokens), 0) as avg_completion_tokens,
                    COALESCE(AVG(total_tokens), 0) as avg_total_tokens,
                    COALESCE(MAX(total_tokens), 0) as max_total_tokens,
                    COALESCE(SUM(estimated_cost_usd), 0) as cost_usd,
                    COALESCE(MIN(latency_ms), 0) as min_latency_ms,
                    COALESCE(AVG(latency_ms), 0) as avg_latency_ms,
                    COALESCE(MAX(latency_ms), 0) as max_latency_ms
                ')->first();

            $latencies = LlmUsageLog::where('request_type', $type)
                ->whereNotNull('latency_ms')
                ->orderBy('latency_ms')
                ->pluck('latency_ms')
                ->map(fn ($v) => (int) $v)
                ->values()
                ->all();

            $reqCount = (int) ($agg->req_count ?? 0);
            $costUsd = (float) ($agg->cost_usd ?? 0);
            $totTok = (int) ($agg->total_tokens ?? 0);

            $typeStats[$type] = [
                'requests' => $reqCount,
                'req_share_pct' => $totalReq > 0 ? round(($reqCount / $totalReq) * 100, 1) : 0.0,
                'success_count' => (int) ($agg->success_count ?? 0),
                'error_count' => (int) ($agg->error_count ?? 0),
                'prompt_tokens' => (int) ($agg->prompt_tokens ?? 0),
                'completion_tokens' => (int) ($agg->completion_tokens ?? 0),
                'total_tokens' => $totTok,
                'token_share_pct' => $totalTokens > 0 ? round(($totTok / $totalTokens) * 100, 1) : 0.0,
                'avg_prompt_tokens' => (int) round((float) ($agg->avg_prompt_tokens ?? 0)),
                'avg_completion_tokens' => (int) round((float) ($agg->avg_completion_tokens ?? 0)),
                'avg_total_tokens' => (int) round((float) ($agg->avg_total_tokens ?? 0)),
                'max_total_tokens' => (int) ($agg->max_total_tokens ?? 0),
                'cost_usd' => $costUsd,
                'cost_share_pct' => $totalCost > 0 ? round(($costUsd / $totalCost) * 100, 2) : 0.0,
                'avg_cost_per_req' => $reqCount > 0 ? ($costUsd / $reqCount) : 0.0,
                'min_latency_ms' => (int) ($agg->min_latency_ms ?? 0),
                'p50_latency_ms' => $this->percentile($latencies, 50),
                'avg_latency_ms' => (int) round((float) ($agg->avg_latency_ms ?? 0)),
                'p95_latency_ms' => $this->percentile($latencies, 95),
                'max_latency_ms' => (int) ($agg->max_latency_ms ?? 0),
            ];
        }

        // Overall latency percentiles
        $allLatencies = LlmUsageLog::whereNotNull('latency_ms')
            ->orderBy('latency_ms')
            ->pluck('latency_ms')
            ->map(fn ($v) => (int) $v)
            ->values()
            ->all();

        $overallLatency = [
            'min' => ! empty($allLatencies) ? $allLatencies[0] : 0,
            'p50' => $this->percentile($allLatencies, 50),
            'avg' => (int) ($metrics['avgLatencyMs'] ?? 0),
            'p95' => $this->percentile($allLatencies, 95),
            'max' => ! empty($allLatencies) ? $allLatencies[count($allLatencies) - 1] : 0,
        ];

        // 2. Konteks Beban Operasional CORA & Proyeksi Kapasitas Sisa Kredit
        $projectCount = Schema::hasTable('projects') ? Project::count() : 0;
        $sessionCount = Schema::hasTable('interview_sessions') ? InterviewSession::count() : 0;
        $messageCount = Schema::hasTable('messages') ? Message::count() : 0;

        $avgCostPerRequest = $totalReq > 0 ? ($totalCost / $totalReq) : 0.0;
        // Asumsi 1 sesi wawancara penuh rata-rata ~18 chat + ~18 embedding = ~36 request LLM (atau menggunakan rasio aktual bila sesi > 0)
        $estCostPerFullInterview = $typeStats['chat']['requests'] > 0
            ? (($typeStats['chat']['avg_cost_per_req'] * 18) + ($typeStats['embedding']['avg_cost_per_req'] * 18))
            : ($avgCostPerRequest * 36);

        $projectedRemainingRequests = $avgCostPerRequest > 0 ? (int) floor($remainingUsd / $avgCostPerRequest) : 0;
        $projectedRemainingInterviews = $estCostPerFullInterview > 0 ? (int) floor($remainingUsd / $estCostPerFullInterview) : 0;

        // 3. Tarif Referensi Model yang Digunakan
        $pricingTable = collect($metrics['modelBreakdown'] ?? [])
            ->map(function ($row) {
                [$inRate, $outRate] = LlmUsageLog::modelRatesPerMillion((string) $row->model);

                return [
                    'provider' => strtoupper((string) $row->provider),
                    'model' => (string) $row->model,
                    'request_type' => strtoupper((string) $row->request_type),
                    'input_rate_per_1m' => $inRate,
                    'output_rate_per_1m' => $outRate,
                    'prompt_tokens' => (int) $row->prompt_tokens,
                    'completion_tokens' => (int) $row->completion_tokens,
                    'input_cost_usd' => round(((int) $row->prompt_tokens / 1_000_000) * $inRate, 6),
                    'output_cost_usd' => round(((int) $row->completion_tokens / 1_000_000) * $outRate, 6),
                    'total_cost_usd' => (float) $row->cost_usd,
                ];
            })
            ->values()
            ->all();

        // 4. Contoh Sampel Request In/Out Aktual dari Log (Representatif & Bebas Isi Percakapan Pribadi)
        $sampleRequests = $this->collectRepresentativeSamples();

        // Ambil 1 contoh transaksi Chat aktual untuk simulasi langkah perhitungan biaya transparan
        $workedExample = LlmUsageLog::where('request_type', LlmUsageLog::TYPE_CHAT)
            ->where('status', LlmUsageLog::STATUS_SUCCESS)
            ->where('total_tokens', '>', 0)
            ->orderByDesc('total_tokens')
            ->first();

        $workedCost = null;
        if ($workedExample) {
            [$wInRate, $wOutRate] = LlmUsageLog::modelRatesPerMillion((string) $workedExample->model);
            $wInCost = ((int) $workedExample->prompt_tokens / 1_000_000) * $wInRate;
            $wOutCost = ((int) $workedExample->completion_tokens / 1_000_000) * $wOutRate;

            $workedCost = [
                'id' => $workedExample->id,
                'timestamp' => $workedExample->created_at
                    ? $workedExample->created_at->timezone('Asia/Jakarta')->format('d M Y H:i:s') . ' WIB'
                    : '-',
                'provider' => strtoupper((string) $workedExample->provider),
                'model' => (string) $workedExample->model,
                'prompt_tokens' => (int) $workedExample->prompt_tokens,
                'completion_tokens' => (int) $workedExample->completion_tokens,
                'total_tokens' => (int) $workedExample->total_tokens,
                'input_rate' => $wInRate,
                'output_rate' => $wOutRate,
                'input_cost' => round($wInCost, 6),
                'output_cost' => round($wOutCost, 6),
                'total_cost' => round($wInCost + $wOutCost, 6),
                'latency_ms' => (int) ($workedExample->latency_ms ?? 0),
            ];
        }

        // 5. Input-to-Output Ratio (Chat)
        $chatPrompt = $typeStats['chat']['prompt_tokens'];
        $chatCompletion = $typeStats['chat']['completion_tokens'];
        $chatInOutRatio = $chatCompletion > 0 ? round($chatPrompt / $chatCompletion, 1) : 0.0;

        return [
            'type_stats' => $typeStats,
            'overall_latency' => $overallLatency,
            'chat_in_out_ratio' => $chatInOutRatio,
            'platform_context' => [
                'projects' => $projectCount,
                'sessions' => $sessionCount,
                'messages' => $messageCount,
                'avg_cost_per_req' => $avgCostPerRequest,
                'est_cost_per_interview' => $estCostPerFullInterview,
                'projected_remaining_requests' => $projectedRemainingRequests,
                'projected_remaining_interviews' => $projectedRemainingInterviews,
            ],
            'pricing_table' => $pricingTable,
            'sample_requests' => $sampleRequests,
            'worked_cost' => $workedCost,
        ];
    }

    /**
     * Ambil sampel representatif Request In/Out aktual dari llm_usage_logs:
     * Peak Chat, Typical Chat, Fast Chat, Peak Embedding, Typical Embedding, & Latest Request.
     */
    protected function collectRepresentativeSamples(): array
    {
        $samples = [];
        $usedIds = [];

        $pushSample = function (string $categoryKey, ?LlmUsageLog $log) use (&$samples, &$usedIds) {
            if (! $log || in_array($log->id, $usedIds, true)) {
                return;
            }
            $usedIds[] = $log->id;
            $samples[] = [
                'category_key' => $categoryKey,
                'id' => $log->id,
                'timestamp' => $log->created_at
                    ? $log->created_at->timezone('Asia/Jakarta')->format('d M Y H:i:s')
                    : '-',
                'provider' => strtoupper((string) $log->provider),
                'model' => (string) $log->model,
                'request_type' => strtoupper((string) $log->request_type),
                'status' => (string) $log->status,
                'http_status' => $log->http_status ?? '-',
                'prompt_tokens' => (int) $log->prompt_tokens,
                'completion_tokens' => (int) $log->completion_tokens,
                'total_tokens' => (int) $log->total_tokens,
                'latency_ms' => (int) ($log->latency_ms ?? 0),
                'estimated_cost_usd' => (float) $log->estimated_cost_usd,
            ];
        };

        // 1. Chat dengan token tertinggi (mis. sintesis ringkasan / konteks panjang)
        $pushSample(
            'chat_peak',
            LlmUsageLog::where('request_type', LlmUsageLog::TYPE_CHAT)
                ->where('status', LlmUsageLog::STATUS_SUCCESS)
                ->orderByDesc('total_tokens')
                ->first()
        );

        // 2. Chat tipikal (sekitar median token)
        $chatCount = LlmUsageLog::where('request_type', LlmUsageLog::TYPE_CHAT)
            ->where('status', LlmUsageLog::STATUS_SUCCESS)
            ->count();
        if ($chatCount > 0) {
            $pushSample(
                'chat_typical',
                LlmUsageLog::where('request_type', LlmUsageLog::TYPE_CHAT)
                    ->where('status', LlmUsageLog::STATUS_SUCCESS)
                    ->orderBy('total_tokens')
                    ->skip((int) floor($chatCount / 2))
                    ->first()
            );
        }

        // 3. Chat respons tercepat (latensi minimum)
        $pushSample(
            'chat_fastest',
            LlmUsageLog::where('request_type', LlmUsageLog::TYPE_CHAT)
                ->where('status', LlmUsageLog::STATUS_SUCCESS)
                ->whereNotNull('latency_ms')
                ->orderBy('latency_ms')
                ->first()
        );

        // 4. Embedding dengan token tertinggi (RAG / knowledge indexing)
        $pushSample(
            'embedding_peak',
            LlmUsageLog::where('request_type', LlmUsageLog::TYPE_EMBEDDING)
                ->where('status', LlmUsageLog::STATUS_SUCCESS)
                ->orderByDesc('total_tokens')
                ->first()
        );

        // 5. Embedding tipikal (sekitar median token)
        $embCount = LlmUsageLog::where('request_type', LlmUsageLog::TYPE_EMBEDDING)
            ->where('status', LlmUsageLog::STATUS_SUCCESS)
            ->count();
        if ($embCount > 0) {
            $pushSample(
                'embedding_typical',
                LlmUsageLog::where('request_type', LlmUsageLog::TYPE_EMBEDDING)
                    ->where('status', LlmUsageLog::STATUS_SUCCESS)
                    ->orderBy('total_tokens')
                    ->skip((int) floor($embCount / 2))
                    ->first()
            );
        }

        // 6. Transaksi terbaru yang tercatat
        $pushSample(
            'latest_call',
            LlmUsageLog::latest('created_at')->latest('id')->first()
        );

        // Lengkapi hingga maksimal 6 sampel terbaru jika kategori di atas sedikit (mis. hanya 1 tipe)
        if (count($samples) < 6) {
            $extras = LlmUsageLog::whereNotIn('id', $usedIds)
                ->latest('created_at')
                ->limit(6 - count($samples))
                ->get();
            foreach ($extras as $extra) {
                $pushSample('recent_call', $extra);
            }
        }

        return $samples;
    }

    protected function percentile(array $sortedValues, float $percentile): int
    {
        $count = count($sortedValues);
        if ($count === 0) {
            return 0;
        }
        if ($count === 1) {
            return (int) $sortedValues[0];
        }

        $rank = ($percentile / 100.0) * ($count - 1);
        $low = (int) floor($rank);
        $high = (int) ceil($rank);
        if ($low === $high) {
            return (int) $sortedValues[$low];
        }

        $fraction = $rank - $low;

        return (int) round($sortedValues[$low] + ($sortedValues[$high] - $sortedValues[$low]) * $fraction);
    }

    /**
     * Susun analisis deskriptif laporan eksekutif secara mendalam dan dinamis berdasarkan data aktual
     * dalam Bahasa Indonesia (id) atau Bahasa Inggris (en).
     */
    public function buildExecutiveNarrative(array $m, bool $isEn, ?array $deep = null): array
    {
        $deep = $deep ?? $this->collectDeepAnalytics($m);

        $providerUpper = strtoupper((string) $m['activeProvider']);
        $totalReq = (int) $m['totalRequests'];
        $successReq = (int) $m['successRequests'];
        $errorReq = (int) $m['errorRequests'];
        $successRate = (float) $m['successRate'];
        $totalTokens = (int) $m['totalTokens'];
        $promptTokens = (int) $m['promptTokens'];
        $completionTokens = (int) $m['completionTokens'];
        $totalCost = (float) $m['totalCostUsd'];
        $monthCost = (float) $m['monthCostUsd'];
        $monthReq = (int) $m['monthRequests'];
        $budgetUsd = (float) $m['budgetUsd'];
        $remainingUsd = (float) $m['remainingUsd'];
        $budgetUsedPct = (float) $m['budgetUsedPct'];
        $alertPct = (int) $m['alertPct'];
        $avgLatency = (int) $m['avgLatencyMs'];
        $daysUntilExpiry = $m['daysUntilExpiry'];
        $expiryDate = $m['expiryDate'];

        $avgTokensPerReq = $totalReq > 0 ? (int) round($totalTokens / $totalReq) : 0;
        $costPer1kReq = $totalReq > 0 ? ($totalCost / $totalReq) * 1000 : 0.0;
        $promptSharePct = $totalTokens > 0 ? round(($promptTokens / $totalTokens) * 100, 1) : 0.0;
        $completionSharePct = $totalTokens > 0 ? round(($completionTokens / $totalTokens) * 100, 1) : 0.0;

        $chatStats = $deep['type_stats'][LlmUsageLog::TYPE_CHAT];
        $embStats = $deep['type_stats'][LlmUsageLog::TYPE_EMBEDDING];
        $overallLat = $deep['overall_latency'];
        $platCtx = $deep['platform_context'];
        $chatRatio = $deep['chat_in_out_ratio'];

        // 14-day window analytics
        $daily = collect($m['dailyChart'] ?? []);
        $activeDays14 = $daily->filter(fn ($d) => ($d['requests'] ?? 0) > 0);
        $activeDayCount = $activeDays14->count();
        $totalReq14 = (int) $daily->sum('requests');
        $totalTokens14 = (int) $daily->sum('tokens');
        $totalCost14 = (float) $daily->sum('cost_usd');
        $avgDailyCostActive = $activeDayCount > 0 ? ($totalCost14 / $activeDayCount) : 0.0;
        $peakDay = $activeDays14->sortByDesc('requests')->first();

        // Dominant model
        $topModel = collect($m['modelBreakdown'] ?? [])->first();

        // Health statuses
        $budgetStatusCode = $budgetUsedPct >= $alertPct
            ? 'alert'
            : ($budgetUsedPct >= ($alertPct * 0.6) ? 'monitor' : 'healthy');

        $reliabilityCode = $totalReq === 0
            ? 'idle'
            : ($successRate >= 98.0 ? 'excellent' : ($successRate >= 95.0 ? 'good' : 'attention'));

        $latencyCode = $totalReq === 0
            ? 'idle'
            : ($avgLatency <= 1800 ? 'fast' : ($avgLatency <= 3500 ? 'moderate' : 'slow'));

        if ($isEn) {
            $budgetStatusLabel = match ($budgetStatusCode) {
                'alert' => 'Threshold Reached (Action Required)',
                'monitor' => 'Moderate Usage (Monitor Closely)',
                default => 'Healthy (Within Budget)',
            };
            $reliabilityLabel = match ($reliabilityCode) {
                'idle' => 'No Activity Yet',
                'excellent' => 'High Reliability',
                'good' => 'Acceptable Reliability',
                default => 'Needs Investigation',
            };
            $latencyLabel = match ($latencyCode) {
                'idle' => 'No Activity Yet',
                'fast' => 'Responsive',
                'moderate' => 'Normal',
                default => 'Elevated Latency',
            };

            $expiryPhrase = $expiryDate
                ? ($daysUntilExpiry !== null && $daysUntilExpiry >= 0
                    ? "valid through {$expiryDate->format('d M Y')} ({$daysUntilExpiry} days remaining)"
                    : "expired on {$expiryDate->format('d M Y')}")
                : 'with no expiration date configured';

            if ($totalReq === 0) {
                $executiveSummary = "CORA is currently configured to operate on {$providerUpper} using chat model {$m['activeModel']} and embedding model {$m['activeEmbeddingModel']}. "
                    . ($m['activeKeyConfigured']
                        ? "The active API key ({$m['activeKeyMasked']}) is properly installed in server-side environment variables, and no API calls have been logged yet."
                        : 'No active API key is currently configured in the server environment; please configure a valid API key before starting live interviews.')
                    . ' The allocated credit allowance stands at US$' . number_format($budgetUsd, 2) . " ({$expiryPhrase}), leaving 100% of the credit available for upcoming elicitation waves.";
                $executiveTakeaway = 'The platform is provisioned and ready for initial connection testing. Once stakeholder interviews and AI-Consent draft extractions commence, full token telemetry and unit economics will automatically populate this report.';
            } else {
                $executiveSummary = "CORA is actively operating on {$providerUpper} with chat model {$m['activeModel']} and semantic embedding model {$m['activeEmbeddingModel']} (masked key: {$m['activeKeyMasked']}). "
                    . 'Across both development and live evaluation usage recorded in the synchronized log database, the platform processed ' . number_format($totalReq) . ' total API calls ('
                    . number_format($successReq) . ' succeeded and ' . number_format($errorReq) . " failed — {$successRate}% operational reliability), consuming "
                    . number_format($totalTokens) . ' tokens (' . number_format($promptTokens) . " input / {$promptSharePct}% and "
                    . number_format($completionTokens) . " output / {$completionSharePct}%). "
                    . 'Cumulative estimated expenditure is US$' . number_format($totalCost, 4)
                    . ' (' . number_format($budgetUsedPct, 2) . '% of the US$' . number_format($budgetUsd, 2) . ' allowance), preserving an estimated remaining balance of US$'
                    . number_format($remainingUsd, 4) . " ({$expiryPhrase}).";

                $executiveTakeaway = sprintf(
                    'Operational Highlights: Chat completions accounted for %s requests (%.1f%% of volume) and %.2f%% of total spend (US$%s), whereas vector embeddings accounted for %s requests (%.1f%% of volume) at only %.2f%% of total spend (US$%s). '
                    . 'With an estimated average cost of US$%s per 36-call full interview session, the remaining US$%s credit allowance provides substantial headroom for approximately %s additional full-length interviews.',
                    number_format($chatStats['requests']),
                    $chatStats['req_share_pct'],
                    $chatStats['cost_share_pct'],
                    number_format($chatStats['cost_usd'], 4),
                    number_format($embStats['requests']),
                    $embStats['req_share_pct'],
                    $embStats['cost_share_pct'],
                    number_format($embStats['cost_usd'], 4),
                    number_format($platCtx['est_cost_per_interview'], 4),
                    number_format($remainingUsd, 2),
                    number_format($platCtx['projected_remaining_interviews'])
                );
            }

            $budgetAnalysis = 'Based on granular per-request token accounting logged inside CORA, cumulative estimated spend stands at US$' . number_format($totalCost, 4)
                . ', with current-month activity contributing ' . number_format($monthReq) . ' requests and US$' . number_format($monthCost, 4) . '. ';
            if ($totalReq > 0) {
                $budgetAnalysis .= 'Observed unit economics average US$' . number_format($costPer1kReq, 4) . ' per 1,000 API calls ('
                    . number_format($avgTokensPerReq) . ' tokens per call; US$' . number_format($platCtx['est_cost_per_interview'], 4) . ' estimated per standard 18-turn interview combining chat and RAG embeddings). ';
                $budgetAnalysis .= 'At this cost profile, the remaining US$' . number_format($remainingUsd, 4) . ' credit supports roughly '
                    . number_format($platCtx['projected_remaining_requests']) . ' additional API requests (approximately '
                    . number_format($platCtx['projected_remaining_interviews']) . ' full stakeholder interviews). ';
            }
            if ($avgDailyCostActive > 0) {
                $estActiveDaysLeft = (int) floor($remainingUsd / $avgDailyCostActive);
                $budgetAnalysis .= 'Across the ' . $activeDayCount . ' active day(s) in the last 14 days, daily burn averaged US$' . number_format($avgDailyCostActive, 4)
                    . ', projecting approximately ' . number_format($estActiveDaysLeft) . ' active operating days of runway. ';
            }
            $budgetAnalysis .= 'Overall budget governance status is "' . $budgetStatusLabel . '" against the ' . $alertPct . '% alert threshold. '
                . 'Because internal calculations rely on reference per-million-token pricing, administrators should routinely reconcile totals against the official provider billing portal (OpenAI Analytics -> Spend).';

            if ($totalReq === 0) {
                $performanceAnalysis = 'No chat or embedding requests have been recorded yet. Latency percentiles (Min, P50, P95, Max), token efficiency ratios, and model distribution will appear automatically once API traffic begins.';
            } else {
                $topModelText = $topModel
                    ? sprintf(
                        'The highest-volume model is %s / %s (%s) with %s requests (%.1f%% of total volume), consuming %s tokens at an estimated cost of US$%s.',
                        strtoupper((string) $topModel->provider),
                        (string) $topModel->model,
                        strtoupper((string) $topModel->request_type),
                        number_format((int) $topModel->requests_count),
                        $totalReq > 0 ? (((int) $topModel->requests_count / $totalReq) * 100) : 0,
                        number_format((int) $topModel->total_tokens),
                        number_format((float) $topModel->cost_usd, 4)
                    )
                    : '';

                $performanceAnalysis = "Service reliability is classified as \"{$reliabilityLabel}\" at {$successRate}% ({$errorReq} failed call(s) out of {$totalReq} total). "
                    . 'Combined response latency spans Min ' . number_format($overallLat['min']) . ' ms, Median (P50) ' . number_format($overallLat['p50'])
                    . ' ms, Mean ' . number_format($overallLat['avg']) . ' ms, P95 ' . number_format($overallLat['p95']) . ' ms, and Max ' . number_format($overallLat['max']) . ' ms. '
                    . 'Separating by workload type clarifies system behavior: Chat completions average ' . number_format($chatStats['avg_latency_ms'])
                    . ' ms (P50 ' . number_format($chatStats['p50_latency_ms']) . ' ms, P95 ' . number_format($chatStats['p95_latency_ms']) . ' ms) with an input-to-output token ratio of '
                    . $chatRatio . ':1 (reflecting structured AI-Consent guardrails, proto-persona context, and multi-turn conversation history), while RAG embedding calls average just '
                    . number_format($embStats['avg_latency_ms']) . ' ms (P95 ' . number_format($embStats['p95_latency_ms']) . ' ms). '
                    . $topModelText;
            }

            if ($activeDayCount === 0) {
                $trendAnalysis = 'No API requests were logged during the most recent 14-day observation window.';
            } else {
                $peakPhrase = $peakDay
                    ? "Peak load occurred on {$peakDay['label']} ({$peakDay['date']}) with " . number_format((int) $peakDay['requests']) . ' requests, '
                        . number_format((int) $peakDay['tokens']) . ' tokens, and US$' . number_format((float) $peakDay['cost_usd'], 4) . ' estimated spend.'
                    : '';
                $trendAnalysis = "Over the last 14 days, CORA logged activity across {$activeDayCount} active day(s), totaling "
                    . number_format($totalReq14) . ' requests, ' . number_format($totalTokens14) . ' tokens, and US$'
                    . number_format($totalCost14, 4) . ' in estimated spend (averaging '
                    . number_format($totalReq14 / $activeDayCount, 1) . " requests per active day). {$peakPhrase} "
                    . 'Burst spikes typically correspond to synchronous multi-group evaluation waves where multiple stakeholders conduct interviews and administrators run summary generation.';
            }

            $sampleExplanation = 'To ensure audit transparency without exposing confidential stakeholder dialogue, the table below presents actual representative API transactions recorded in llm_usage_logs (covering peak token usage, median chat turns, fastest responses, and RAG embedding queries), followed by a sanitized JSON Request (IN) / Response (OUT) schema example and a worked cost formula check.';

            $recommendations = [];
            if (! $m['activeKeyConfigured']) {
                $recommendations[] = 'Configure a valid active LLM API key in server environment variables (.env) and verify connectivity using "Test API Connection Now" before starting evaluation sessions.';
            }
            if ($budgetUsedPct >= $alertPct) {
                $recommendations[] = "Estimated spend ({$budgetUsedPct}%) has reached or exceeded the {$alertPct}% threshold. Reconcile real-time billing immediately and adjust allowance limits before scheduling additional waves.";
            } else {
                $recommendations[] = 'Maintain bidirectional usage log synchronization (php artisan llm:usage-sync) on every production push so combined development and evaluation spend remains auditable in one ledger, and reconcile periodically with OpenAI Analytics -> Spend.';
            }
            if ($errorReq > 0) {
                $recommendations[] = "Review the {$errorReq} failed API call(s) in Section 7 to distinguish transient network timeouts from provider rate limits (HTTP 429) or invalid parameters.";
            } else {
                $recommendations[] = 'Zero API errors were recorded across the entire monitored window (100% success rate). Retain current retry/backoff settings and monitor P95 chat latency during simultaneous multi-group evaluations.';
            }
            if ($chatStats['p95_latency_ms'] > 6000) {
                $recommendations[] = 'Chat P95 latency (' . number_format($chatStats['p95_latency_ms']) . ' ms) reflects longer synthesis/summary turns with larger prompt context (>3,500 input tokens). Keep summary/resume requests on dedicated timeouts while preserving snappy turns for interactive Q&A.';
            }
            if ($daysUntilExpiry !== null && $daysUntilExpiry <= 30) {
                $recommendations[] = "Credit allowance expires in {$daysUntilExpiry} day(s). Coordinate credit renewal or API key rotation ahead of expiration to prevent unplanned interruption.";
            }
            $recommendations[] = 'Preserve strict AI-Consent privacy hygiene: API keys remain masked in all logs and reports, and raw stakeholder interview text is never persisted inside llm_usage_logs.';

            $conclusionParagraphs = [];
            if ($totalReq === 0) {
                $conclusionParagraphs[] = "In conclusion, CORA's LLM infrastructure is configured on {$providerUpper} ({$m['activeModel']} / {$m['activeEmbeddingModel']}) with a full US$" . number_format($budgetUsd, 2) . " credit allowance ({$expiryPhrase}) ready for upcoming evaluation sessions.";
                $conclusionParagraphs[] = 'All API credentials remain masked in reports and logs, and private stakeholder dialogue is never persisted inside API usage logs.';
            } else {
                $conclusionParagraphs[] = "In conclusion, the {$providerUpper} API key operating on CORA ({$m['activeModel']} and {$m['activeEmbeddingModel']}) has demonstrated {$successRate}% operational reliability across " . number_format($totalReq) . ' synchronized API requests (' . number_format($totalTokens) . ' total tokens) spanning both development and live evaluation activities, with ' . number_format($errorReq) . ' recorded failure(s).';
                $conclusionParagraphs[] = 'From a cost-efficiency standpoint, cumulative estimated expenditure stands at US$' . number_format($totalCost, 4) . ' (' . number_format($budgetUsedPct, 2) . '% of the US$' . number_format($budgetUsd, 2) . ' credit allowance), leaving US$' . number_format($remainingUsd, 4) . ' available—sufficient for approximately ' . number_format($platCtx['projected_remaining_interviews']) . ' additional full-length interviews—while keeping all API keys masked and excluding private stakeholder transcripts from usage telemetry.';
            }

            return [
                'budget_status_code' => $budgetStatusCode,
                'budget_status_label' => $budgetStatusLabel,
                'reliability_code' => $reliabilityCode,
                'reliability_label' => $reliabilityLabel,
                'latency_code' => $latencyCode,
                'latency_label' => $latencyLabel,
                'avg_tokens_per_req' => $avgTokensPerReq,
                'cost_per_1k_req' => $costPer1kReq,
                'prompt_share_pct' => $promptSharePct,
                'completion_share_pct' => $completionSharePct,
                'active_days_14' => $activeDayCount,
                'total_req_14' => $totalReq14,
                'total_tokens_14' => $totalTokens14,
                'total_cost_14' => $totalCost14,
                'peak_day' => $peakDay,
                'executive_summary' => $executiveSummary,
                'executive_takeaway' => $executiveTakeaway,
                'budget_analysis' => $budgetAnalysis,
                'performance_analysis' => $performanceAnalysis,
                'trend_analysis' => $trendAnalysis,
                'sample_explanation' => $sampleExplanation,
                'conclusion_paragraphs' => $conclusionParagraphs,
                'recommendations' => $recommendations,
            ];
        }

        // Bahasa Indonesia (id)
        $budgetStatusLabel = match ($budgetStatusCode) {
            'alert' => 'Ambang Peringatan Tercapai (Perlu Tindakan)',
            'monitor' => 'Pemakaian Menengah (Perlu Pemantauan)',
            default => 'Aman (Dalam Batas Anggaran)',
        };
        $reliabilityLabel = match ($reliabilityCode) {
            'idle' => 'Belum Ada Aktivitas',
            'excellent' => 'Keandalan Sangat Baik',
            'good' => 'Keandalan Baik',
            default => 'Perlu Investigasi',
        };
        $latencyLabel = match ($latencyCode) {
            'idle' => 'Belum Ada Aktivitas',
            'fast' => 'Responsif',
            'moderate' => 'Normal',
            default => 'Latensi Tinggi',
        };

        $expiryPhrase = $expiryDate
            ? ($daysUntilExpiry !== null && $daysUntilExpiry >= 0
                ? "berlaku hingga {$expiryDate->format('d M Y')} (sisa {$daysUntilExpiry} hari)"
                : "telah berakhir pada {$expiryDate->format('d M Y')}")
            : 'tanpa tanggal kedaluwarsa yang ditetapkan';

        if ($totalReq === 0) {
            $executiveSummary = "Platform CORA saat ini terkonfigurasi menggunakan provider {$providerUpper} dengan model chat {$m['activeModel']} serta model embedding {$m['activeEmbeddingModel']}. "
                . ($m['activeKeyConfigured']
                    ? "API key aktif ({$m['activeKeyMasked']}) telah terpasang dengan aman di environment server, dan hingga laporan ini dicetak belum terdapat transaksi pemanggilan API yang tercatat."
                    : 'Belum terdapat API key aktif yang terkonfigurasi pada environment server; mohon lengkapi API key sebelum memulai sesi wawancara.')
                . ' Total batas kuota kredit yang dialokasikan sebesar US$' . number_format($budgetUsd, 2) . " ({$expiryPhrase}), sehingga seluruh 100% kuota masih tersedia untuk mendukung pelaksanaan evaluasi dan elisitasi kebutuhan.";
            $executiveTakeaway = 'Infrastruktur telah siap digunakan untuk uji koneksi awal. Setelah wawancara stakeholder dan ekstraksi draf AI-Consent berjalan, seluruh metrik konsumsi token, distribusi latensi, dan ekonomi unit akan terisi otomatis pada laporan ini.';
        } else {
            $executiveSummary = "Platform CORA beroperasi aktif menggunakan provider {$providerUpper} dengan model chat {$m['activeModel']} dan model semantic embedding {$m['activeEmbeddingModel']} (API key tersamar: {$m['activeKeyMasked']}). "
                . 'Berdasarkan gabungan log pemakaian tahap pengembangan dan pengujian live yang telah tersinkronisasi, sistem telah memproses total ' . number_format($totalReq) . ' permintaan API ('
                . number_format($successReq) . ' berhasil dan ' . number_format($errorReq) . " gagal — tingkat keandalan operasional {$successRate}%), dengan total konsumsi "
                . number_format($totalTokens) . ' token (' . number_format($promptTokens) . " token input / {$promptSharePct}% dan "
                . number_format($completionTokens) . " token output / {$completionSharePct}%). "
                . 'Akumulasi estimasi biaya mencapai US$' . number_format($totalCost, 4)
                . ' (' . number_format($budgetUsedPct, 2) . '% dari total kuota kredit US$' . number_format($budgetUsd, 2) . '), menyisakan estimasi saldo sebesar US$'
                . number_format($remainingUsd, 4) . " ({$expiryPhrase}).";

            $executiveTakeaway = sprintf(
                'Sorotan Operasional: Pemanggilan Chat Completion menyumbang %s permintaan (%.1f%% volume) dan %.2f%% dari total biaya (US$%s), sedangkan pemanggilan Vector Embedding menyumbang %s permintaan (%.1f%% volume) namun hanya menyerap %.2f%% dari total biaya (US$%s). '
                . 'Dengan estimasi biaya rata-rata US$%s per 1 sesi wawancara penuh (estimasi 36 panggilan gabungan chat + embedding), sisa saldo US$%s diperkirakan masih mencukupi untuk sekitar %s sesi wawancara penuh berikutnya.',
                number_format($chatStats['requests']),
                $chatStats['req_share_pct'],
                $chatStats['cost_share_pct'],
                number_format($chatStats['cost_usd'], 4),
                number_format($embStats['requests']),
                $embStats['req_share_pct'],
                $embStats['cost_share_pct'],
                number_format($embStats['cost_usd'], 4),
                number_format($platCtx['est_cost_per_interview'], 4),
                number_format($remainingUsd, 2),
                number_format($platCtx['projected_remaining_interviews'])
            );
        }

        $budgetAnalysis = 'Berdasarkan pencatatan token per transaksi di internal CORA, total estimasi biaya kumulatif sebesar US$' . number_format($totalCost, 4)
            . ', dengan aktivitas bulan berjalan mencapai ' . number_format($monthReq) . ' permintaan dan estimasi biaya US$' . number_format($monthCost, 4) . '. ';
        if ($totalReq > 0) {
            $budgetAnalysis .= 'Ekonomi unit terukur menunjukkan rata-rata US$' . number_format($costPer1kReq, 4) . ' per 1.000 permintaan API ('
                . number_format($avgTokensPerReq) . ' token per permintaan; estimasi US$' . number_format($platCtx['est_cost_per_interview'], 4) . ' per sesi wawancara standar 18 putaran gabungan chat dan RAG embedding). ';
            $budgetAnalysis .= 'Pada profil biaya tersebut, sisa saldo US$' . number_format($remainingUsd, 4) . ' mampu menopang sekitar '
                . number_format($platCtx['projected_remaining_requests']) . ' permintaan API tambahan (setara sekitar '
                . number_format($platCtx['projected_remaining_interviews']) . ' sesi wawancara stakeholder penuh). ';
        }
        if ($avgDailyCostActive > 0) {
            $estActiveDaysLeft = (int) floor($remainingUsd / $avgDailyCostActive);
            $budgetAnalysis .= 'Pada ' . $activeDayCount . ' hari aktif dalam 14 hari terakhir, rata-rata pengeluaran harian sebesar US$' . number_format($avgDailyCostActive, 4)
                . ', memproyeksikan ketahanan kuota sekitar ' . number_format($estActiveDaysLeft) . ' hari operasional aktif pada intensitas penggunaan saat ini. ';
        }
        $budgetAnalysis .= 'Status pengendalian anggaran berada pada kategori "' . $budgetStatusLabel . '" terhadap ambang peringatan ' . $alertPct . '%. '
            . 'Karena perhitungan internal menggunakan tarif referensi per 1 juta token, administrator tetap disarankan melakukan rekonsiliasi berkala dengan dashboard penagihan resmi penyedia API (OpenAI Analytics -> Spend).';

        if ($totalReq === 0) {
            $performanceAnalysis = 'Belum terdapat permintaan chat maupun embedding yang tercatat. Persentil latensi (Min, P50, P95, Max), rasio efisiensi token, serta distribusi model akan terisi otomatis setelah aktivitas API dimulai.';
        } else {
            $topModelText = $topModel
                ? sprintf(
                    'Model dengan beban kerja terbesar adalah %s / %s (%s) sebanyak %s permintaan (%.1f%% dari total volume) dengan konsumsi %s token dan estimasi biaya US$%s.',
                    strtoupper((string) $topModel->provider),
                    (string) $topModel->model,
                    strtoupper((string) $topModel->request_type),
                    number_format((int) $topModel->requests_count),
                    $totalReq > 0 ? (((int) $topModel->requests_count / $totalReq) * 100) : 0,
                    number_format((int) $topModel->total_tokens),
                    number_format((float) $topModel->cost_usd, 4)
                )
                : '';

            $performanceAnalysis = "Keandalan layanan API berada pada kategori \"{$reliabilityLabel}\" sebesar {$successRate}% ({$errorReq} kegagalan dari {$totalReq} total permintaan). "
                . 'Distribusi latensi gabungan berada pada rentang Min ' . number_format($overallLat['min']) . ' ms, Median (P50) ' . number_format($overallLat['p50'])
                . ' ms, Rata-rata ' . number_format($overallLat['avg']) . ' ms, P95 ' . number_format($overallLat['p95']) . ' ms, dan Maksimum ' . number_format($overallLat['max']) . ' ms. '
                . 'Pemisahan per jenis beban kerja memperlihatkan karakteristik yang sangat jelas: Chat Completion mencatat rata-rata ' . number_format($chatStats['avg_latency_ms'])
                . ' ms (P50 ' . number_format($chatStats['p50_latency_ms']) . ' ms, P95 ' . number_format($chatStats['p95_latency_ms']) . ' ms) dengan rasio token Input terhadap Output sebesar '
                . $chatRatio . ':1 (mencerminkan pengiriman guardrail AI-Consent, konteks proto-persona, dan riwayat percakapan multi-putaran pada input), sedangkan permintaan RAG Embedding rata-rata hanya membutuhkan '
                . number_format($embStats['avg_latency_ms']) . ' ms (P95 ' . number_format($embStats['p95_latency_ms']) . ' ms). '
                . $topModelText;
        }

        if ($activeDayCount === 0) {
            $trendAnalysis = 'Tidak terdapat aktivitas pemanggilan API LLM selama jendela pengamatan 14 hari terakhir.';
        } else {
            $peakPhrase = $peakDay
                ? "Puncak beban terjadi pada {$peakDay['label']} ({$peakDay['date']}) sebanyak " . number_format((int) $peakDay['requests']) . ' permintaan, '
                    . number_format((int) $peakDay['tokens']) . ' token, dan estimasi biaya US$' . number_format((float) $peakDay['cost_usd'], 4) . '.'
                : '';
            $trendAnalysis = "Selama 14 hari terakhir, CORA mencatat aktivitas pada {$activeDayCount} hari aktif dengan total "
                . number_format($totalReq14) . ' permintaan, ' . number_format($totalTokens14) . ' token, dan estimasi biaya US$'
                . number_format($totalCost14, 4) . ' (rata-rata '
                . number_format($totalReq14 / $activeDayCount, 1) . " permintaan per hari aktif). {$peakPhrase} "
                . 'Lonjakan harian umumnya bertepatan dengan gelombang evaluasi multi-kelompok secara paralel ketika beberapa stakeholder menjalani wawancara bersamaan dengan pembuatan ringkasan kebutuhan.';
        }

        $sampleExplanation = 'Untuk memastikan transparansi audit tanpa membocorkan percakapan pribadi stakeholder, tabel berikut menyajikan contoh sampel transaksi API aktual dari tabel llm_usage_logs (mencakup beban token puncak, chat tipikal/median, respons tercepat, dan query embedding RAG), dilengkapi contoh anatomi Request Input (IN) / Response Output (OUT) yang disanitasi serta simulasi perhitungan biaya satu transaksi nyata.';

        $recommendations = [];
        if (! $m['activeKeyConfigured']) {
            $recommendations[] = 'Segera pasang API key LLM yang valid pada konfigurasi server (.env) lalu jalankan tombol "Uji Koneksi API Sekarang" sebelum sesi wawancara dimulai.';
        }
        if ($budgetUsedPct >= $alertPct) {
            $recommendations[] = "Estimasi pemakaian ({$budgetUsedPct}%) telah mencapai atau melewati ambang peringatan {$alertPct}%. Segera verifikasi tagihan real-time di dashboard penyedia API dan sesuaikan batas kuota sebelum gelombang evaluasi berikutnya.";
        } else {
            $recommendations[] = 'Pertahankan sinkronisasi dua arah log pemakaian (php artisan llm:usage-sync) pada setiap push produksi agar seluruh pemakaian pengembangan dan pengujian terhitung utuh, serta lakukan rekonsiliasi berkala dengan OpenAI Analytics -> Spend.';
        }
        if ($errorReq > 0) {
            $recommendations[] = "Tinjau {$errorReq} permintaan API gagal pada Bagian 7 untuk membedakan penyebab antara timeout jaringan sementara, batas kecepatan (HTTP 429), atau kesalahan parameter.";
        } else {
            $recommendations[] = 'Tidak ditemukan kegagalan API sepanjang periode pantauan (keberhasilan 100%). Pertahankan konfigurasi retry/backoff saat ini dan terus pantau latensi P95 chat saat evaluasi multi-kelompok paralel.';
        }
        if ($chatStats['p95_latency_ms'] > 6000) {
            $recommendations[] = 'Latensi P95 Chat (' . number_format($chatStats['p95_latency_ms']) . ' ms) dipengaruhi oleh panggilan sintesis ringkasan/resume dengan konteks input besar (>3.500 token). Pertahankan timeout memadai untuk generasi resume sekaligus menjaga respons cepat pada sesi tanya jawab.';
        }
        if ($daysUntilExpiry !== null && $daysUntilExpiry <= 30) {
            $recommendations[] = "Masa berlaku kredit tersisa {$daysUntilExpiry} hari lagi. Jadwalkan perpanjangan kuota atau rotasi API key sebelum tanggal kedaluwarsa agar operasional tidak terganggu.";
        }
        $recommendations[] = 'Jaga kepatuhan keamanan & privasi AI-Consent: seluruh API key disamarkan pada laporan/log, dan isi teks percakapan pribadi stakeholder tidak pernah disimpan di tabel llm_usage_logs.';

        $conclusionParagraphs = [];
        if ($totalReq === 0) {
            $conclusionParagraphs[] = "Secara keseluruhan, infrastruktur LLM CORA telah terkonfigurasi menggunakan {$providerUpper} ({$m['activeModel']} / {$m['activeEmbeddingModel']}) dengan kuota kredit penuh sebesar US$" . number_format($budgetUsd, 2) . " ({$expiryPhrase}) dan siap mendukung pelaksanaan evaluasi.";
            $conclusionParagraphs[] = 'Seluruh kredensial API key disamarkan secara aman pada laporan maupun log, serta tidak memuat isi percakapan pribadi stakeholder.';
        } else {
            $conclusionParagraphs[] = "Secara keseluruhan, pemakaian API key {$providerUpper} pada platform CORA ({$m['activeModel']} dan {$m['activeEmbeddingModel']}) berjalan sangat andal dengan tingkat keberhasilan {$successRate}% dari total " . number_format($totalReq) . ' permintaan tersinkronisasi (' . number_format($totalTokens) . ' token) yang mencakup seluruh aktivitas pengembangan maupun pengujian live, dengan ' . number_format($errorReq) . ' kegagalan tercatat.';
            $conclusionParagraphs[] = 'Dari sisi efisiensi biaya, total estimasi pengeluaran kumulatif baru mencapai US$' . number_format($totalCost, 4) . ' (' . number_format($budgetUsedPct, 2) . '% dari kuota US$' . number_format($budgetUsd, 2) . '), sehingga sisa saldo US$' . number_format($remainingUsd, 4) . ' (' . $expiryPhrase . ') masih sangat memadai untuk menopang sekitar ' . number_format($platCtx['projected_remaining_interviews']) . ' sesi wawancara penuh berikutnya, dengan tata kelola keamanan API key tersamar dan kepatuhan privasi AI-Consent tetap terjaga.';
        }

        return [
            'budget_status_code' => $budgetStatusCode,
            'budget_status_label' => $budgetStatusLabel,
            'reliability_code' => $reliabilityCode,
            'reliability_label' => $reliabilityLabel,
            'latency_code' => $latencyCode,
            'latency_label' => $latencyLabel,
            'avg_tokens_per_req' => $avgTokensPerReq,
            'cost_per_1k_req' => $costPer1kReq,
            'prompt_share_pct' => $promptSharePct,
            'completion_share_pct' => $completionSharePct,
            'active_days_14' => $activeDayCount,
            'total_req_14' => $totalReq14,
            'total_tokens_14' => $totalTokens14,
            'total_cost_14' => $totalCost14,
            'peak_day' => $peakDay,
            'executive_summary' => $executiveSummary,
            'executive_takeaway' => $executiveTakeaway,
            'budget_analysis' => $budgetAnalysis,
            'performance_analysis' => $performanceAnalysis,
            'trend_analysis' => $trendAnalysis,
            'sample_explanation' => $sampleExplanation,
            'conclusion_paragraphs' => $conclusionParagraphs,
            'recommendations' => $recommendations,
        ];
    }

    /**
     * POST /admin/monitoring/llm-usage/test
     * Uji koneksi API key aktif (1 prompt minimal) dan catat otomatis ke llm_usage_logs.
     */
    public function testConnection(GeminiClient $llm)
    {
        $provider = $llm->activeProvider();
        $model = $llm->activeModel();
        $start = microtime(true);

        try {
            $reply = $llm->chat([
                ['role' => 'user', 'content' => 'Reply with one word: OK'],
            ], [
                'model' => $model,
                'temperature' => 0,
                'max_retries' => 1,
                'timeout_seconds' => 20,
            ]);

            $ms = (int) round((microtime(true) - $start) * 1000);

            return back()->with('success', __(
                'Koneksi API :provider (:model) berhasil! Respons: ":reply" (:ms ms).',
                [
                    'provider' => strtoupper($provider),
                    'model' => $model,
                    'reply' => mb_substr(trim($reply), 0, 50),
                    'ms' => $ms,
                ]
            ));
        } catch (\Throwable $e) {
            return back()->withErrors([
                'llm_test' => __('Uji koneksi API :provider (:model) gagal: :error', [
                    'provider' => strtoupper($provider),
                    'model' => $model,
                    'error' => mb_substr($e->getMessage(), 0, 240),
                ]),
            ]);
        }
    }

    /**
     * POST /admin/monitoring/llm-usage/budget
     * Perbarui batas anggaran (USD), tanggal kedaluwarsa kredit, dan ambang peringatan.
     */
    public function updateBudget(Request $request)
    {
        $validated = $request->validate([
            'llm_budget_usd' => ['required', 'numeric', 'min:1', 'max:100000'],
            'llm_credit_expiry' => ['nullable', 'date'],
            'llm_budget_alert_pct' => ['required', 'integer', 'min:10', 'max:100'],
        ]);

        Setting::set('llm_budget_usd', (string) round((float) $validated['llm_budget_usd'], 2), 'LLM Budget Limit (USD)');
        Setting::set('llm_credit_expiry', (string) ($validated['llm_credit_expiry'] ?? ''), 'LLM Credit Expiry Date');
        Setting::set('llm_budget_alert_pct', (string) ((int) $validated['llm_budget_alert_pct']), 'LLM Budget Alert Percentage');

        return back()->with('success', __('Pengaturan batas anggaran & kedaluwarsa kredit LLM berhasil disimpan.'));
    }

    protected function maskKey(string $key): string
    {
        $trimmed = trim($key);
        if ($trimmed === '') {
            return '-';
        }
        $len = strlen($trimmed);
        if ($len <= 12) {
            return str_repeat('*', $len);
        }

        return substr($trimmed, 0, 10) . '••••••••' . substr($trimmed, -5);
    }

    protected function getPdfLogoDataUri(): ?string
    {
        $logoPath = public_path('assets/cora.png');

        if (! is_file($logoPath)) {
            return null;
        }

        $contents = @file_get_contents($logoPath);
        if ($contents === false) {
            return null;
        }

        return 'data:image/png;base64,' . base64_encode($contents);
    }
}
