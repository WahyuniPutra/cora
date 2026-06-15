<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiClient
{
    public function chat(array $messages, array $options = []): string
    {
        $apiKey = config('gemini.api_key');
        $model = $options['model'] ?? config('gemini.model', 'gemini-2.5-flash');
        $baseUrl = rtrim((string) config('gemini.base_url', 'https://generativelanguage.googleapis.com'), '/');

        // Force override if the model is deprecated
        if ($model === 'gemini-2.0-flash' || $model === 'gemini-1.5-flash') {
            $model = 'gemini-2.5-flash';
        }

        $systemParts = [];
        $contents = [];

        foreach ($messages as $msg) {
            $role = $msg['role'] ?? 'user';
            $content = $msg['content'] ?? '';

            if ($role === 'system') {
                $systemParts[] = $content;

                continue;
            }

            $apiRole = $role === 'assistant' ? 'model' : 'user';

            $contents[] = [
                'role' => $apiRole,
                'parts' => [
                    ['text' => $content],
                ],
            ];
        }

        $payload = [
            'contents' => $contents,
            'generationConfig' => [
                'temperature' => $options['temperature'] ?? 0.4,
                'topP' => $options['top_p'] ?? 0.9,
            ],
            'safetySettings' => [
                [
                    'category' => 'HARM_CATEGORY_HARASSMENT',
                    'threshold' => 'BLOCK_ONLY_HIGH',
                ],
                [
                    'category' => 'HARM_CATEGORY_HATE_SPEECH',
                    'threshold' => 'BLOCK_ONLY_HIGH',
                ],
                [
                    'category' => 'HARM_CATEGORY_SEXUALLY_EXPLICIT',
                    'threshold' => 'BLOCK_ONLY_HIGH',
                ],
                [
                    'category' => 'HARM_CATEGORY_DANGEROUS_CONTENT',
                    'threshold' => 'BLOCK_ONLY_HIGH',
                ],
            ],
        ];

        if (! empty($systemParts)) {
            $payload['systemInstruction'] = [
                'parts' => [
                    [
                        'text' => implode("\n\n", $systemParts),
                    ],
                ],
            ];
        }

        $endpoint = "{$baseUrl}/v1beta/models/{$model}:generateContent";

        Log::info('Gemini API Request Payload:', [
            'endpoint' => $endpoint,
            'model' => $model,
            // 'payload' => $payload // Uncomment untuk debug payload lengkap
        ]);

        if (empty($apiKey)) {
            Log::error('Gemini API Key is missing in configuration.');
            throw new \Exception('Gemini API Key is missing.');
        }

        $timeoutSeconds = max(5, (int) ($options['timeout_seconds'] ?? 30));
        $maxRetries = max(1, (int) ($options['max_retries'] ?? 3));
        $attempt = 0;
        $baseDelay = max(250, (int) ($options['base_delay_ms'] ?? 1000));
        $lastError = null;

        while ($attempt < $maxRetries) {
            $attempt++;

            try {
                $response = Http::timeout($timeoutSeconds)
                    ->withOptions(['verify' => false])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                        'X-Goog-Api-Key' => $apiKey,
                    ])
                    ->post($endpoint, $payload);

                if ($response->successful()) {
                    $data = $response->json();

                    $text = '';
                    if (isset($data['candidates'][0]['content']['parts'])) {
                        foreach ($data['candidates'][0]['content']['parts'] as $part) {
                            if (isset($part['text'])) {
                                $text .= $part['text'];
                            }
                        }
                    }

                    return trim($text) !== '' ? $text : '[Error: No response content from Gemini]';
                }

                $status = $response->status();
                $lastError = "HTTP {$status}: ".mb_substr((string) $response->body(), 0, 2000);

                $retryableStatuses = [408, 429, 500, 502, 503, 504];
                if (in_array($status, $retryableStatuses, true) && $attempt < $maxRetries) {
                    $retryAfterHeader = $response->header('Retry-After');
                    $retryAfterSeconds = is_string($retryAfterHeader) && ctype_digit($retryAfterHeader) ? (int) $retryAfterHeader : null;

                    $delay = $retryAfterSeconds !== null
                        ? max(250, $retryAfterSeconds * 1000)
                        : (int) ($baseDelay * pow(2, $attempt - 1));

                    $delay = max(250, $delay);
                    $jitter = random_int(0, 250);
                    $delay = $delay + $jitter;

                    Log::warning("Gemini API transient HTTP {$status}. Retrying in {$delay}ms (Attempt {$attempt}/{$maxRetries})...");
                    usleep($delay * 1000);

                    continue;
                }

                Log::error('Gemini API Error', [
                    'status' => $status,
                    'body' => $response->body(),
                ]);
                $response->throw();

            } catch (\Illuminate\Http\Client\ConnectionException $e) {
                // Network/Timeout error -> Retry
                $lastError = 'ConnectionException: '.$e->getMessage();

                if ($attempt >= $maxRetries) {
                    throw $e;
                }

                $delay = (int) ($baseDelay * pow(2, $attempt - 1));
                $delay = max(250, $delay) + random_int(0, 250);
                Log::warning("Gemini API Connection Error: {$e->getMessage()}. Retrying in {$delay}ms (Attempt {$attempt}/{$maxRetries})...");
                usleep($delay * 1000);

                continue;
            } catch (\Throwable $e) {
                $lastError = get_class($e).': '.$e->getMessage();

                if ($attempt >= $maxRetries) {
                    throw $e;
                }

                $delay = (int) ($baseDelay * pow(2, $attempt - 1));
                $delay = max(250, $delay) + random_int(0, 250);
                Log::warning("Gemini API Error: {$e->getMessage()}. Retrying in {$delay}ms (Attempt {$attempt}/{$maxRetries})...");
                usleep($delay * 1000);

                continue;
            }
        }

        $suffix = is_string($lastError) && trim($lastError) !== '' ? " ({$lastError})" : '';
        throw new \Exception("Gemini API failed after {$maxRetries} attempts{$suffix}.");
    }

    /**
     * Mendapatkan embedding vector dari teks menggunakan model embedding Gemini.
     * Mengembalikan array of floats.
     */
    public function embed(string $text): array
    {
        $apiKey = config('gemini.api_key');
        $model = 'gemini-embedding-001'; // Model embedding yang terverifikasi aktif dari ListModels
        $baseUrl = rtrim((string) config('gemini.base_url', 'https://generativelanguage.googleapis.com'), '/');

        $endpoint = "{$baseUrl}/v1beta/models/{$model}:embedContent";

        $payload = [
            'content' => [
                'parts' => [
                    ['text' => $text],
                ],
            ],
        ];

        $timeoutSeconds = 20;
        $maxRetries = 3;
        $attempt = 0;
        $baseDelay = 1000;
        $lastError = null;

        while ($attempt < $maxRetries) {
            $attempt++;

            try {
                $response = Http::timeout($timeoutSeconds)
                    ->withOptions(['verify' => false])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                        'X-Goog-Api-Key' => $apiKey,
                    ])->post($endpoint, $payload);

                if ($response->successful()) {
                    $data = $response->json();

                    return $data['embedding']['values'] ?? [];
                }

                $status = $response->status();
                $lastError = "HTTP {$status}: ".mb_substr((string) $response->body(), 0, 2000);

                $retryableStatuses = [408, 429, 500, 502, 503, 504];
                if (in_array($status, $retryableStatuses, true) && $attempt < $maxRetries) {
                    $retryAfterHeader = $response->header('Retry-After');
                    $retryAfterSeconds = is_string($retryAfterHeader) && ctype_digit($retryAfterHeader) ? (int) $retryAfterHeader : null;

                    $delay = $retryAfterSeconds !== null
                        ? max(250, $retryAfterSeconds * 1000)
                        : (int) ($baseDelay * pow(2, $attempt - 1));

                    $delay = max(250, $delay) + random_int(0, 250);
                    Log::warning("Gemini Embedding API transient HTTP {$status}. Retrying in {$delay}ms (Attempt {$attempt}/{$maxRetries})...");
                    usleep($delay * 1000);

                    continue;
                }

                Log::error('Gemini Embedding API Error', [
                    'status' => $status,
                    'body' => $response->body(),
                ]);

                return [];

            } catch (\Illuminate\Http\Client\ConnectionException $e) {
                $lastError = 'ConnectionException: '.$e->getMessage();

                if ($attempt >= $maxRetries) {
                    return [];
                }

                $delay = (int) ($baseDelay * pow(2, $attempt - 1));
                $delay = max(250, $delay) + random_int(0, 250);
                Log::warning("Gemini Embedding Connection Error. Retrying in {$delay}ms (Attempt {$attempt}/{$maxRetries})...");
                usleep($delay * 1000);

                continue;
            } catch (\Throwable $e) {
                $lastError = get_class($e).': '.$e->getMessage();

                if ($attempt >= $maxRetries) {
                    Log::error('Gemini Embedding Exception: '.$e->getMessage());

                    return [];
                }

                $delay = (int) ($baseDelay * pow(2, $attempt - 1));
                $delay = max(250, $delay) + random_int(0, 250);
                Log::warning("Gemini Embedding Error: {$e->getMessage()}. Retrying in {$delay}ms (Attempt {$attempt}/{$maxRetries})...");
                usleep($delay * 1000);

                continue;
            }
        }

        if (is_string($lastError) && trim($lastError) !== '') {
            Log::warning('Gemini Embedding API failed after retries', ['error' => $lastError]);
        }

        return [];
    }
}
