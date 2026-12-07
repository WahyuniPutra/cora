<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class LlmUsageLog extends Model
{
    use HasFactory;

    public const STATUS_SUCCESS = 'success';
    public const STATUS_ERROR = 'error';

    public const TYPE_CHAT = 'chat';
    public const TYPE_EMBEDDING = 'embedding';

    protected $fillable = [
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
    ];

    protected $casts = [
        'http_status' => 'integer',
        'prompt_tokens' => 'integer',
        'completion_tokens' => 'integer',
        'total_tokens' => 'integer',
        'estimated_cost_usd' => 'float',
        'latency_ms' => 'integer',
    ];

    /**
     * Estimasi biaya USD per 1 juta token (referensi tarif resmi OpenAI & Google Gemini).
     * Mengembalikan [input_per_1m, output_per_1m].
     */
    public static function modelRatesPerMillion(string $model): array
    {
        $m = strtolower(trim($model));

        return match (true) {
            str_contains($m, 'gpt-4o-mini') => [0.15, 0.60],
            str_contains($m, 'gpt-4.1-mini') => [0.40, 1.60],
            str_contains($m, 'gpt-4.1-nano') => [0.10, 0.40],
            str_contains($m, 'gpt-4.1') => [2.00, 8.00],
            str_contains($m, 'gpt-4o') => [2.50, 10.00],
            str_contains($m, 'gpt-5-mini') => [0.25, 2.00],
            str_contains($m, 'gpt-5-nano') => [0.05, 0.40],
            str_contains($m, 'gpt-5') => [1.25, 10.00],
            str_contains($m, 'text-embedding-3-small') => [0.02, 0.00],
            str_contains($m, 'text-embedding-3-large') => [0.13, 0.00],
            str_contains($m, 'gemini-2.5-flash') => [0.30, 2.50],
            str_contains($m, 'gemini-2.5-pro') => [1.25, 10.00],
            str_contains($m, 'gemini-embedding') => [0.15, 0.00],
            default => [0.15, 0.60],
        };
    }

    public static function estimateCostUsd(string $model, int $promptTokens, int $completionTokens): float
    {
        [$inputRate, $outputRate] = self::modelRatesPerMillion($model);

        $cost = (($promptTokens / 1_000_000) * $inputRate) + (($completionTokens / 1_000_000) * $outputRate);

        return round($cost, 6);
    }

    /**
     * Simpan log pemakaian LLM secara aman (tidak pernah memutus jalannya percakapan bila DB gagal).
     */
    public static function safeRecord(array $attributes): void
    {
        try {
            if (! Schema::hasTable('llm_usage_logs')) {
                return;
            }

            $promptTokens = max(0, (int) ($attributes['prompt_tokens'] ?? 0));
            $completionTokens = max(0, (int) ($attributes['completion_tokens'] ?? 0));
            $totalTokens = max($promptTokens + $completionTokens, (int) ($attributes['total_tokens'] ?? 0));
            $model = (string) ($attributes['model'] ?? 'unknown');

            self::create([
                'provider' => (string) ($attributes['provider'] ?? 'unknown'),
                'model' => $model,
                'request_type' => (string) ($attributes['request_type'] ?? self::TYPE_CHAT),
                'status' => (string) ($attributes['status'] ?? self::STATUS_SUCCESS),
                'http_status' => isset($attributes['http_status']) ? (int) $attributes['http_status'] : null,
                'prompt_tokens' => $promptTokens,
                'completion_tokens' => $completionTokens,
                'total_tokens' => $totalTokens,
                'estimated_cost_usd' => self::estimateCostUsd($model, $promptTokens, $completionTokens),
                'latency_ms' => isset($attributes['latency_ms']) ? (int) $attributes['latency_ms'] : null,
                'error_message' => isset($attributes['error_message']) ? mb_substr((string) $attributes['error_message'], 0, 1000) : null,
            ]);
        } catch (\Throwable $e) {
            // Abaikan error logging agar tidak mengganggu alur utama wawancara
        }
    }
}
