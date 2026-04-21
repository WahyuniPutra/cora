<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiClient
{
    public function chat(array $messages, array $options = []): string
    {
        $apiKey = config('gemini.api_key');
        $model = $options['model'] ?? config('gemini.model', 'gemini-2.5-pro');

        // Force override if the model is deprecated
        if ($model === 'gemini-2.0-flash' || $model === 'gemini-1.5-flash') {
            $model = 'gemini-2.5-pro';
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

        $endpoint = sprintf(
            'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent',
            $model
        );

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

                // Handle 429 specifically
                if ($response->status() === 429) {
                    $delay = $baseDelay * pow(2, $attempt - 1);
                    Log::warning("Gemini API 429 Resource Exhausted. Retrying in {$delay}ms (Attempt {$attempt}/{$maxRetries})...");
                    usleep($delay * 1000);

                    continue;
                }

                // Handle other errors immediately
                Log::error('Gemini API Error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                $response->throw();

            } catch (\Illuminate\Http\Client\ConnectionException $e) {
                // Network/Timeout error -> Retry
                $delay = $baseDelay * pow(2, $attempt - 1);
                Log::warning("Gemini API Connection Error: {$e->getMessage()}. Retrying in {$delay}ms...");
                usleep($delay * 1000);

                continue;
            } catch (\Exception $e) {
                // If it's the last attempt, rethrow
                if ($attempt >= $maxRetries) {
                    throw $e;
                }

                // If it was a 429 caught as exception (if throw() was called above for some reason, though we handled 429 explicitly)
                // Or other retryable exceptions?
                // Generally we rethrow non-connection exceptions unless we want to be very resilient
                throw $e;
            }
        }

        throw new \Exception("Gemini API failed after {$maxRetries} attempts.");
    }

    /**
     * Mendapatkan embedding vector dari teks menggunakan model embedding Gemini.
     * Mengembalikan array of floats.
     */
    public function embed(string $text): array
    {
        $apiKey = config('gemini.api_key');
        $model = 'gemini-embedding-001'; // Model embedding yang terverifikasi aktif dari ListModels

        $endpoint = sprintf(
            'https://generativelanguage.googleapis.com/v1beta/models/%s:embedContent',
            $model
        );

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

                // Handle 429 specifically
                if ($response->status() === 429) {
                    $delay = $baseDelay * pow(2, $attempt - 1);
                    Log::warning("Gemini Embedding API 429. Retrying in {$delay}ms...");
                    usleep($delay * 1000);

                    continue;
                }

                Log::error('Gemini Embedding API Error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return []; // Return empty on non-retryable error

            } catch (\Illuminate\Http\Client\ConnectionException $e) {
                $delay = $baseDelay * pow(2, $attempt - 1);
                Log::warning("Gemini Embedding Connection Error. Retrying in {$delay}ms...");
                usleep($delay * 1000);

                continue;
            } catch (\Exception $e) {
                Log::error('Gemini Embedding Exception: '.$e->getMessage());

                return [];
            }
        }

        return [];
    }
}
