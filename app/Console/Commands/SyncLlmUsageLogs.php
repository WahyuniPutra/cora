<?php

namespace App\Console\Commands;

use App\Models\LlmUsageLog;
use App\Models\Setting;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SyncLlmUsageLogs extends Command
{
    protected $signature = 'llm:usage-sync
        {--export : Export seluruh llm_usage_logs dan pengaturan kuota sebagai JSON ke stdout}
        {--import= : Path file JSON hasil export untuk digabungkan tanpa duplikat (gunakan "-" untuk stdin)}
        {--sync-settings : Ikut menyinkronkan pengaturan budget jika nilai lokal belum diubah}';

    protected $description = 'Export dan import (merge idempoten tanpa duplikat) log pemakaian API key LLM antara lokal dan produksi.';

    public function handle(): int
    {
        if (! Schema::hasTable('llm_usage_logs')) {
            $this->error('Tabel llm_usage_logs belum tersedia. Jalankan migrasi terlebih dahulu.');

            return self::FAILURE;
        }

        if ($this->option('export')) {
            return $this->handleExport();
        }

        $importPath = $this->option('import');
        if ($importPath !== null && $importPath !== '') {
            return $this->handleImport((string) $importPath);
        }

        $this->error('Gunakan --export atau --import=<path|->.');

        return self::INVALID;
    }

    protected function handleExport(): int
    {
        $rows = DB::table('llm_usage_logs')
            ->orderBy('created_at', 'asc')
            ->orderBy('id', 'asc')
            ->get([
                'provider',
                'model',
                'request_type',
                'status',
                'http_status',
                'prompt_tokens',
                'completion_tokens',
                'total_tokens',
                'estimated_cost_usd',
                'latency_ms',
                'error_message',
                'created_at',
                'updated_at',
            ])
            ->map(fn ($r) => (array) $r)
            ->values()
            ->all();

        $payload = [
            'exported_at' => now()->toIso8601String(),
            'count' => count($rows),
            'settings' => [
                'llm_budget_usd' => Setting::get('llm_budget_usd'),
                'llm_credit_expiry' => Setting::get('llm_credit_expiry'),
                'llm_budget_alert_pct' => Setting::get('llm_budget_alert_pct'),
            ],
            'logs' => $rows,
        ];

        $this->output->write(json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        return self::SUCCESS;
    }

    protected function handleImport(string $path): int
    {
        $raw = $path === '-'
            ? stream_get_contents(STDIN)
            : (is_file($path) ? file_get_contents($path) : false);

        if ($raw === false || trim($raw) === '') {
            $this->error('Gagal membaca payload JSON import.');

            return self::FAILURE;
        }

        $decoded = json_decode($raw, true);
        if (! is_array($decoded) || ! isset($decoded['logs']) || ! is_array($decoded['logs'])) {
            $this->error('Format JSON tidak valid (field "logs" tidak ditemukan).');

            return self::FAILURE;
        }

        // Bangun multiset fingerprint dari seluruh baris yang sudah ada di DB saat ini
        // (menggunakan multiset agar 2 request identik di detik sama pada sumber yang sama tidak hilang,
        // namun proses sinkronisasi berulang 100% idempoten tanpa menduplikasi data).
        $existingCounts = [];
        $existingRows = DB::table('llm_usage_logs')->get([
            'provider',
            'model',
            'request_type',
            'status',
            'http_status',
            'prompt_tokens',
            'completion_tokens',
            'total_tokens',
            'estimated_cost_usd',
            'latency_ms',
            'error_message',
            'created_at',
        ]);

        foreach ($existingRows as $row) {
            $fp = $this->fingerprint((array) $row);
            $existingCounts[$fp] = ($existingCounts[$fp] ?? 0) + 1;
        }

        // Hitung kemunculan per fingerprint pada payload masuk
        $incomingBuckets = [];
        foreach ($decoded['logs'] as $row) {
            if (! is_array($row)) {
                continue;
            }
            $fp = $this->fingerprint($row);
            $incomingBuckets[$fp][] = $row;
        }

        $toInsert = [];
        $skipped = 0;

        foreach ($incomingBuckets as $fp => $bucketRows) {
            $alreadyHave = $existingCounts[$fp] ?? 0;
            $incomingTotal = count($bucketRows);

            if ($incomingTotal <= $alreadyHave) {
                $skipped += $incomingTotal;
                continue;
            }

            $skipped += $alreadyHave;
            $deltaRows = array_slice($bucketRows, $alreadyHave);

            foreach ($deltaRows as $row) {
                $toInsert[] = [
                    'provider' => (string) ($row['provider'] ?? 'unknown'),
                    'model' => (string) ($row['model'] ?? 'unknown'),
                    'request_type' => (string) ($row['request_type'] ?? LlmUsageLog::TYPE_CHAT),
                    'status' => (string) ($row['status'] ?? LlmUsageLog::STATUS_SUCCESS),
                    'http_status' => isset($row['http_status']) && $row['http_status'] !== '' ? (int) $row['http_status'] : null,
                    'prompt_tokens' => max(0, (int) ($row['prompt_tokens'] ?? 0)),
                    'completion_tokens' => max(0, (int) ($row['completion_tokens'] ?? 0)),
                    'total_tokens' => max(0, (int) ($row['total_tokens'] ?? 0)),
                    'estimated_cost_usd' => round((float) ($row['estimated_cost_usd'] ?? 0), 6),
                    'latency_ms' => isset($row['latency_ms']) && $row['latency_ms'] !== '' ? (int) $row['latency_ms'] : null,
                    'error_message' => isset($row['error_message']) && $row['error_message'] !== null
                        ? mb_substr((string) $row['error_message'], 0, 1000)
                        : null,
                    'created_at' => $row['created_at'] ?? now()->format('Y-m-d H:i:s'),
                    'updated_at' => $row['updated_at'] ?? ($row['created_at'] ?? now()->format('Y-m-d H:i:s')),
                ];
            }
        }

        if (! empty($toInsert)) {
            foreach (array_chunk($toInsert, 200) as $chunk) {
                DB::table('llm_usage_logs')->insert($chunk);
            }
        }

        if ($this->option('sync-settings') && is_array($decoded['settings'] ?? null)) {
            foreach (['llm_budget_usd', 'llm_credit_expiry', 'llm_budget_alert_pct'] as $key) {
                $val = $decoded['settings'][$key] ?? null;
                if ($val !== null && $val !== '' && Setting::get($key) === null) {
                    Setting::set($key, (string) $val);
                }
            }
        }

        $totals = DB::table('llm_usage_logs')->selectRaw(
            'COUNT(*) as total_rows, COALESCE(SUM(total_tokens), 0) as total_tokens, COALESCE(SUM(estimated_cost_usd), 0) as total_cost_usd'
        )->first();

        $summary = [
            'inserted' => count($toInsert),
            'skipped_duplicates' => $skipped,
            'total_rows' => (int) ($totals->total_rows ?? 0),
            'total_tokens' => (int) ($totals->total_tokens ?? 0),
            'total_cost_usd' => round((float) ($totals->total_cost_usd ?? 0), 6),
        ];

        $this->output->write(json_encode($summary, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        return self::SUCCESS;
    }

    protected function fingerprint(array $row): string
    {
        return implode('|', [
            strtolower(trim((string) ($row['provider'] ?? ''))),
            strtolower(trim((string) ($row['model'] ?? ''))),
            strtolower(trim((string) ($row['request_type'] ?? ''))),
            strtolower(trim((string) ($row['status'] ?? ''))),
            (string) ($row['http_status'] ?? ''),
            (string) ((int) ($row['prompt_tokens'] ?? 0)),
            (string) ((int) ($row['completion_tokens'] ?? 0)),
            (string) ((int) ($row['total_tokens'] ?? 0)),
            number_format((float) ($row['estimated_cost_usd'] ?? 0), 6, '.', ''),
            (string) ($row['latency_ms'] ?? ''),
            trim((string) ($row['created_at'] ?? '')),
            md5((string) ($row['error_message'] ?? '')),
        ]);
    }
}
