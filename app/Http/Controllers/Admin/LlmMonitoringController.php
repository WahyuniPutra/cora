<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LlmUsageLog;
use App\Models\Setting;
use App\Services\GeminiClient;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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
     * Ekspor Laporan Eksekutif Pemakaian API Key LLM dalam format PDF sesuai preferensi bahasa (ID / EN).
     */
    public function exportExecutivePdf(Request $request, GeminiClient $llm)
    {
        $requestedLang = strtolower((string) $request->query('lang', ''));
        $locale = in_array($requestedLang, ['id', 'en'], true)
            ? $requestedLang
            : (app()->getLocale() === 'en' ? 'en' : 'id');
        $isEn = $locale === 'en';

        $metrics = $this->collectUsageMetrics($llm);
        $narrative = $this->buildExecutiveNarrative($metrics, $isEn);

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
            'narrative' => $narrative,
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
     * Susun analisis deskriptif laporan eksekutif secara dinamis berdasarkan data aktual
     * dalam Bahasa Indonesia (id) atau Bahasa Inggris (en).
     */
    public function buildExecutiveNarrative(array $m, bool $isEn): array
    {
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
                $executiveSummary = "CORA is currently configured to use {$providerUpper} with chat model {$m['activeModel']} and embedding model {$m['activeEmbeddingModel']}. "
                    . ($m['activeKeyConfigured']
                        ? "The active API key ({$m['activeKeyMasked']}) is properly registered in the server environment, and no API calls have been logged yet."
                        : 'No active API key is currently configured in the server environment; please configure a valid API key before starting live interviews.')
                    . ' The allocated credit allowance is US$' . number_format($budgetUsd, 2) . " ({$expiryPhrase}), leaving 100% of the quota available for upcoming requirements elicitation sessions.";
            } else {
                $executiveSummary = "CORA is actively operating on {$providerUpper} using chat model {$m['activeModel']} and embedding model {$m['activeEmbeddingModel']} (masked key: {$m['activeKeyMasked']}). "
                    . 'Across the monitored period, the platform processed ' . number_format($totalReq) . ' total API requests ('
                    . number_format($successReq) . ' succeeded and ' . number_format($errorReq) . " failed, achieving a {$successRate}% reliability rate), consuming "
                    . number_format($totalTokens) . ' tokens (' . number_format($promptTokens) . " input / {$promptSharePct}% and "
                    . number_format($completionTokens) . " output / {$completionSharePct}%). "
                    . 'Cumulative estimated expenditure stands at US$' . number_format($totalCost, 4)
                    . ' (' . number_format($budgetUsedPct, 2) . '% of the US$' . number_format($budgetUsd, 2) . ' credit allowance), leaving an estimated balance of US$'
                    . number_format($remainingUsd, 4) . " ({$expiryPhrase}).";
            }

            $budgetAnalysis = 'Based on token accounting recorded inside CORA, cumulative estimated API spend is US$' . number_format($totalCost, 4)
                . ', with current-month activity accounting for ' . number_format($monthReq) . ' requests and US$' . number_format($monthCost, 4) . '. ';
            if ($totalReq > 0) {
                $budgetAnalysis .= 'The observed average cost is US$' . number_format($costPer1kReq, 4) . ' per 1,000 requests (average ' . number_format($avgTokensPerReq) . ' tokens per request). ';
            }
            if ($avgDailyCostActive > 0) {
                $estActiveDaysLeft = (int) floor($remainingUsd / $avgDailyCostActive);
                $budgetAnalysis .= 'Across the ' . $activeDayCount . ' active day(s) in the last 14 days, the average daily spend was US$' . number_format($avgDailyCostActive, 4)
                    . ', which projects a runway of approximately ' . number_format($estActiveDaysLeft) . ' active operating days under current usage intensity. ';
            }
            $budgetAnalysis .= 'Budget status is classified as "' . $budgetStatusLabel . '" against the configured ' . $alertPct . '% alert threshold. '
                . 'Because internal token pricing is an estimate, administrators should periodically reconcile totals against the official provider billing dashboard (OpenAI Analytics -> Spend).';

            if ($totalReq === 0) {
                $performanceAnalysis = 'No chat or embedding requests have been recorded yet. Once stakeholders begin interviews or administrators run AI-Consent draft extractions, latency, model distribution, and success rates will automatically populate here.';
            } else {
                $topModelText = $topModel
                    ? sprintf(
                        'The primary workload is driven by %s / %s (%s), accounting for %s requests (%.1f%% of total volume) and US$%s in estimated spend.',
                        strtoupper((string) $topModel->provider),
                        (string) $topModel->model,
                        strtoupper((string) $topModel->request_type),
                        number_format((int) $topModel->requests_count),
                        $totalReq > 0 ? (((int) $topModel->requests_count / $totalReq) * 100) : 0,
                        number_format((float) $topModel->cost_usd, 4)
                    )
                    : '';

                $performanceAnalysis = "API service reliability is rated \"{$reliabilityLabel}\" at {$successRate}% ({$errorReq} error(s) out of {$totalReq} total requests), with an overall average response latency of "
                    . number_format($avgLatency) . " ms ({$latencyLabel}). "
                    . "Input tokens represent {$promptSharePct}% of total token volume while output tokens account for {$completionSharePct}%, reflecting structured system prompts and concise stakeholder interview turns. "
                    . $topModelText;
            }

            if ($activeDayCount === 0) {
                $trendAnalysis = 'No API requests were logged during the most recent 14-day observation window.';
            } else {
                $peakPhrase = $peakDay
                    ? "Peak usage occurred on {$peakDay['label']} ({$peakDay['date']}) with " . number_format((int) $peakDay['requests']) . ' requests, '
                        . number_format((int) $peakDay['tokens']) . ' tokens, and US$' . number_format((float) $peakDay['cost_usd'], 4) . ' estimated spend.'
                    : '';
                $trendAnalysis = "During the last 14 days, CORA recorded activity on {$activeDayCount} day(s), totaling "
                    . number_format($totalReq14) . ' requests, ' . number_format($totalTokens14) . ' tokens, and US$'
                    . number_format($totalCost14, 4) . " in estimated cost (averaging "
                    . number_format($totalReq14 / $activeDayCount, 1) . " requests per active day). {$peakPhrase}";
            }

            $recommendations = [];
            if (! $m['activeKeyConfigured']) {
                $recommendations[] = 'Configure a valid active LLM API key in the server environment (.env) and run "Test API Connection Now" before conducting stakeholder interviews.';
            }
            if ($budgetUsedPct >= $alertPct) {
                $recommendations[] = "Estimated spend ({$budgetUsedPct}%) has reached or exceeded the {$alertPct}% alert threshold. Verify real-time spend on the provider dashboard and consider pausing non-essential batch runs or increasing the credit allowance.";
            } else {
                $recommendations[] = 'Maintain routine billing reconciliation between CORA token estimates and the official OpenAI/Gemini billing console after each evaluation wave.';
            }
            if ($errorReq > 0) {
                $recommendations[] = "Inspect the {$errorReq} failed API call(s) logged in the monitoring history to verify whether errors stemmed from rate limits, transient timeouts, or quota exhaustion.";
            }
            if ($avgLatency > 3000) {
                $recommendations[] = 'Average latency exceeds 3,000 ms. Review system prompt size, conversation context window, and network timeout settings to preserve interview responsiveness.';
            }
            if ($daysUntilExpiry !== null && $daysUntilExpiry <= 30) {
                $recommendations[] = "The tracked credit allowance expires within {$daysUntilExpiry} day(s). Coordinate credit renewal or key rotation prior to expiration to avoid service disruption.";
            }
            $recommendations[] = 'Keep raw API keys strictly restricted to server-side environment variables; this report intentionally masks all credentials and excludes private conversation text.';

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
                'budget_analysis' => $budgetAnalysis,
                'performance_analysis' => $performanceAnalysis,
                'trend_analysis' => $trendAnalysis,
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
                    ? "API key aktif ({$m['activeKeyMasked']}) telah terpasang dengan aman di konfigurasi server, dan hingga saat laporan ini dicetak belum terdapat transaksi pemanggilan API yang tercatat."
                    : 'Belum terdapat API key aktif yang terkonfigurasi pada environment server; mohon lengkapi API key sebelum memulai sesi wawancara.')
                . ' Total batas kuota kredit yang dialokasikan sebesar US$' . number_format($budgetUsd, 2) . " ({$expiryPhrase}), sehingga seluruh 100% kuota masih tersedia untuk mendukung pelaksanaan evaluasi dan elisitasi kebutuhan.";
        } else {
            $executiveSummary = "Platform CORA beroperasi aktif menggunakan provider {$providerUpper} dengan model chat {$m['activeModel']} dan model embedding {$m['activeEmbeddingModel']} (API key tersamar: {$m['activeKeyMasked']}). "
                . 'Sepanjang periode pemantauan, sistem telah memproses total ' . number_format($totalReq) . ' permintaan API ('
                . number_format($successReq) . ' berhasil dan ' . number_format($errorReq) . " gagal dengan tingkat keandalan {$successRate}%), dengan total konsumsi "
                . number_format($totalTokens) . ' token (' . number_format($promptTokens) . " token input / {$promptSharePct}% dan "
                . number_format($completionTokens) . " token output / {$completionSharePct}%). "
                . 'Akumulasi estimasi biaya pemakaian mencapai US$' . number_format($totalCost, 4)
                . ' (' . number_format($budgetUsedPct, 2) . '% dari total kuota kredit US$' . number_format($budgetUsd, 2) . '), menyisakan estimasi saldo sebesar US$'
                . number_format($remainingUsd, 4) . " ({$expiryPhrase}).";
        }

        $budgetAnalysis = 'Berdasarkan pencatatan token internal CORA, total estimasi biaya kumulatif sebesar US$' . number_format($totalCost, 4)
            . ', dengan aktivitas bulan berjalan sebesar ' . number_format($monthReq) . ' permintaan dan estimasi biaya US$' . number_format($monthCost, 4) . '. ';
        if ($totalReq > 0) {
            $budgetAnalysis .= 'Rata-rata biaya terukur adalah US$' . number_format($costPer1kReq, 4) . ' per 1.000 permintaan (rata-rata ' . number_format($avgTokensPerReq) . ' token per permintaan). ';
        }
        if ($avgDailyCostActive > 0) {
            $estActiveDaysLeft = (int) floor($remainingUsd / $avgDailyCostActive);
            $budgetAnalysis .= 'Pada ' . $activeDayCount . ' hari aktif dalam 14 hari terakhir, rata-rata pengeluaran harian tercatat sebesar US$' . number_format($avgDailyCostActive, 4)
                . ', yang memproyeksikan ketahanan kuota sekitar ' . number_format($estActiveDaysLeft) . ' hari operasional aktif pada intensitas penggunaan saat ini. ';
        }
        $budgetAnalysis .= 'Status pengendalian anggaran berada pada kategori "' . $budgetStatusLabel . '" terhadap ambang peringatan ' . $alertPct . '%. '
            . 'Mengingat angka biaya di CORA merupakan estimasi berbasis token tercatat, administrator disarankan melakukan rekonsiliasi berkala dengan dashboard penagihan resmi penyedia API (OpenAI Analytics -> Spend).';

        if ($totalReq === 0) {
            $performanceAnalysis = 'Belum terdapat permintaan chat maupun embedding yang tercatat. Setelah stakeholder mulai menjalani wawancara atau elicitor menjalankan ekstraksi draf AI-Consent, statistik performa latensi, distribusi model, dan tingkat keberhasilan akan tampil otomatis pada bagian ini.';
        } else {
            $topModelText = $topModel
                ? sprintf(
                    'Beban kerja utama berasal dari %s / %s (%s) sebanyak %s permintaan (%.1f%% dari total volume) dengan estimasi biaya US$%s.',
                    strtoupper((string) $topModel->provider),
                    (string) $topModel->model,
                    strtoupper((string) $topModel->request_type),
                    number_format((int) $topModel->requests_count),
                    $totalReq > 0 ? (((int) $topModel->requests_count / $totalReq) * 100) : 0,
                    number_format((float) $topModel->cost_usd, 4)
                )
                : '';

            $performanceAnalysis = "Keandalan layanan API berada pada kategori \"{$reliabilityLabel}\" sebesar {$successRate}% ({$errorReq} kegagalan dari {$totalReq} total permintaan), dengan rata-rata latensi respons "
                . number_format($avgLatency) . " ms ({$latencyLabel}). "
                . "Proporsi token input mencapai {$promptSharePct}% sedangkan token output sebesar {$completionSharePct}%, mencerminkan penggunaan prompt sistem terstruktur serta jawaban wawancara yang ringkas dan terarah. "
                . $topModelText;
        }

        if ($activeDayCount === 0) {
            $trendAnalysis = 'Tidak terdapat aktivitas pemanggilan API LLM selama jendela pengamatan 14 hari terakhir.';
        } else {
            $peakPhrase = $peakDay
                ? "Puncak aktivitas terjadi pada tanggal {$peakDay['label']} ({$peakDay['date']}) dengan " . number_format((int) $peakDay['requests']) . ' permintaan, '
                    . number_format((int) $peakDay['tokens']) . ' token, dan estimasi biaya US$' . number_format((float) $peakDay['cost_usd'], 4) . '.'
                : '';
            $trendAnalysis = "Selama 14 hari terakhir, CORA mencatat aktivitas pada {$activeDayCount} hari aktif dengan total "
                . number_format($totalReq14) . ' permintaan, ' . number_format($totalTokens14) . ' token, dan estimasi biaya US$'
                . number_format($totalCost14, 4) . ' (rata-rata '
                . number_format($totalReq14 / $activeDayCount, 1) . " permintaan per hari aktif). {$peakPhrase}";
        }

        $recommendations = [];
        if (! $m['activeKeyConfigured']) {
            $recommendations[] = 'Segera pasang API key LLM yang valid pada konfigurasi server (.env) lalu jalankan tombol "Uji Koneksi API Sekarang" sebelum sesi wawancara dimulai.';
        }
        if ($budgetUsedPct >= $alertPct) {
            $recommendations[] = "Estimasi pemakaian ({$budgetUsedPct}%) telah mencapai atau melewati ambang peringatan {$alertPct}%. Lakukan pengecekan real-time di dashboard penyedia API dan pertimbangkan penyesuaian kuota kredit atau pembatasan proses non-esensial.";
        } else {
            $recommendations[] = 'Lakukan rekonsiliasi berkala antara estimasi token di CORA dengan halaman tagihan resmi OpenAI/Gemini setelah setiap gelombang evaluasi selesai.';
        }
        if ($errorReq > 0) {
            $recommendations[] = "Tinjau {$errorReq} permintaan API yang gagal pada tabel log error untuk memastikan apakah penyebabnya berasal dari rate limit, timeout jaringan, atau batas kuota.";
        }
        if ($avgLatency > 3000) {
            $recommendations[] = 'Rata-rata latensi melebihi 3.000 ms. Evaluasi panjang prompt sistem, jendela konteks percakapan, serta konfigurasi timeout agar kenyamanan wawancara tetap terjaga.';
        }
        if ($daysUntilExpiry !== null && $daysUntilExpiry <= 30) {
            $recommendations[] = "Masa berlaku kredit tersisa {$daysUntilExpiry} hari lagi. Jadwalkan perpanjangan kuota atau rotasi API key sebelum tanggal kedaluwarsa agar operasional tidak terganggu.";
        }
        $recommendations[] = 'Pertahankan kerahasiaan kredensial API hanya di sisi server (.env); laporan ini menyamarkan seluruh API key dan tidak memuat isi percakapan pribadi stakeholder.';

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
            'budget_analysis' => $budgetAnalysis,
            'performance_analysis' => $performanceAnalysis,
            'trend_analysis' => $trendAnalysis,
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
