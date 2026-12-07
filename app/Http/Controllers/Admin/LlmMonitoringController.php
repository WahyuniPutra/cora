<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LlmUsageLog;
use App\Models\Setting;
use App\Services\GeminiClient;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LlmMonitoringController extends Controller
{
    public function index(Request $request, GeminiClient $llm)
    {
        $providerFilter = (string) $request->query('provider', '');
        $statusFilter = (string) $request->query('status', '');
        $typeFilter = (string) $request->query('request_type', '');

        $activeProvider = $llm->activeProvider();
        $activeModel = $llm->activeModel();
        $activeEmbeddingModel = $activeProvider === 'openai'
            ? (string) config('openai.embedding_model', 'text-embedding-3-small')
            : 'gemini-embedding-001';

        $openaiKey = (string) config('openai.api_key');
        $geminiKey = (string) config('gemini.api_key');
        $activeKey = $activeProvider === 'openai' ? $openaiKey : $geminiKey;

        // Budget / Allowance settings (default sesuai email Wei Wang: US$100, expiry 4 Jan 2027)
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

        return view('admin.monitoring.llm_usage', [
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
            'errorRequests' => (int) ($allTime->error_requests ?? 0),
            'successRate' => $successRate,
            'promptTokens' => (int) ($allTime->prompt_tokens ?? 0),
            'completionTokens' => (int) ($allTime->completion_tokens ?? 0),
            'totalTokens' => (int) ($allTime->total_tokens ?? 0),
            'avgLatencyMs' => (int) round((float) ($allTime->avg_latency_ms ?? 0)),
            'modelBreakdown' => $modelBreakdown,
            'dailyChart' => $dailyChart,
            'maxDailyRequests' => $maxDailyRequests,
            'logs' => $logs,
            'providerFilter' => $providerFilter,
            'statusFilter' => $statusFilter,
            'typeFilter' => $typeFilter,
        ]);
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
}
