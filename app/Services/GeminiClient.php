<?php

namespace App\Services;

use App\Models\LlmUsageLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiClient
{
    public function activeProvider(): string
    {
        return strtolower(trim((string) config('gemini.provider', 'gemini')));
    }

    public function activeModel(?string $requestedModel = null): string
    {
        if ($this->activeProvider() === 'openai') {
            $defaultModel = (string) config('openai.model', 'gpt-4o-mini');
            if (! is_string($requestedModel) || trim($requestedModel) === '' || str_starts_with(strtolower($requestedModel), 'gemini')) {
                return $defaultModel;
            }

            return trim($requestedModel);
        }

        $model = $requestedModel ?: (string) config('gemini.model', 'gemini-2.5-flash');
        if ($model === 'gemini-2.0-flash' || $model === 'gemini-1.5-flash') {
            $model = 'gemini-2.5-flash';
        }

        return $model;
    }

    public function chat(array $messages, array $options = []): string
    {
        if ($this->activeProvider() === 'openai') {
            return $this->chatOpenAi($messages, $options);
        }

        return $this->chatGemini($messages, $options);
    }

    protected function chatOpenAi(array $messages, array $options = []): string
    {
        $apiKey = (string) config('openai.api_key');
        $model = $this->activeModel($options['model'] ?? null);
        $baseUrl = rtrim((string) config('openai.base_url', 'https://api.openai.com/v1'), '/');
        $endpoint = "{$baseUrl}/chat/completions";

        if (trim($apiKey) === '') {
            Log::error('OpenAI API Key is missing in configuration.');
            LlmUsageLog::safeRecord([
                'provider' => 'openai',
                'model' => $model,
                'request_type' => LlmUsageLog::TYPE_CHAT,
                'status' => LlmUsageLog::STATUS_ERROR,
                'error_message' => 'OpenAI API Key is missing.',
            ]);
            throw new \Exception('OpenAI API Key is missing.');
        }

        $formattedMessages = [];
        foreach ($messages as $msg) {
            $role = $msg['role'] ?? 'user';
            if (! in_array($role, ['system', 'user', 'assistant'], true)) {
                $role = $role === 'model' ? 'assistant' : 'user';
            }

            $formattedMessages[] = [
                'role' => $role,
                'content' => (string) ($msg['content'] ?? ''),
            ];
        }

        $payload = [
            'model' => $model,
            'messages' => $formattedMessages,
            'temperature' => (float) ($options['temperature'] ?? 0.4),
        ];

        Log::info('OpenAI API Request:', [
            'endpoint' => $endpoint,
            'model' => $model,
        ]);

        $timeoutSeconds = max(5, (int) ($options['timeout_seconds'] ?? 30));
        $maxRetries = max(1, (int) ($options['max_retries'] ?? 3));
        $attempt = 0;
        $baseDelay = max(250, (int) ($options['base_delay_ms'] ?? 1000));
        $lastError = null;
        $lastHttpStatus = null;

        while ($attempt < $maxRetries) {
            $attempt++;
            $startedAt = microtime(true);

            try {
                $response = Http::timeout($timeoutSeconds)
                    ->withOptions(['verify' => false])
                    ->withToken($apiKey)
                    ->acceptJson()
                    ->post($endpoint, $payload);

                $latencyMs = (int) round((microtime(true) - $startedAt) * 1000);
                $lastHttpStatus = $response->status();

                if ($response->successful()) {
                    $data = $response->json();
                    $usage = $data['usage'] ?? [];

                    LlmUsageLog::safeRecord([
                        'provider' => 'openai',
                        'model' => (string) ($data['model'] ?? $model),
                        'request_type' => LlmUsageLog::TYPE_CHAT,
                        'status' => LlmUsageLog::STATUS_SUCCESS,
                        'http_status' => $lastHttpStatus,
                        'prompt_tokens' => (int) ($usage['prompt_tokens'] ?? 0),
                        'completion_tokens' => (int) ($usage['completion_tokens'] ?? 0),
                        'total_tokens' => (int) ($usage['total_tokens'] ?? 0),
                        'latency_ms' => $latencyMs,
                    ]);

                    $text = $data['choices'][0]['message']['content'] ?? '';

                    return trim((string) $text) !== '' ? (string) $text : '[Error: No response content from OpenAI]';
                }

                $status = $response->status();
                $lastError = "HTTP {$status}: ".mb_substr((string) $response->body(), 0, 500);

                $retryableStatuses = [408, 429, 500, 502, 503, 504];
                if (in_array($status, $retryableStatuses, true) && $attempt < $maxRetries) {
                    $retryAfterHeader = $response->header('Retry-After');
                    $retryAfterSeconds = is_string($retryAfterHeader) && ctype_digit($retryAfterHeader) ? (int) $retryAfterHeader : null;

                    $delay = $retryAfterSeconds !== null
                        ? max(250, $retryAfterSeconds * 1000)
                        : (int) ($baseDelay * pow(2, $attempt - 1));

                    $delay = max(250, $delay) + random_int(0, 250);
                    Log::warning("OpenAI API transient HTTP {$status}. Retrying in {$delay}ms (Attempt {$attempt}/{$maxRetries})...");
                    usleep($delay * 1000);

                    continue;
                }

                LlmUsageLog::safeRecord([
                    'provider' => 'openai',
                    'model' => $model,
                    'request_type' => LlmUsageLog::TYPE_CHAT,
                    'status' => LlmUsageLog::STATUS_ERROR,
                    'http_status' => $status,
                    'latency_ms' => $latencyMs,
                    'error_message' => $lastError,
                ]);

                Log::error('OpenAI API Error', [
                    'status' => $status,
                    'body' => $response->body(),
                ]);
                $response->throw();
            } catch (\Illuminate\Http\Client\ConnectionException $e) {
                $latencyMs = (int) round((microtime(true) - $startedAt) * 1000);
                $lastError = 'ConnectionException: '.$e->getMessage();
                if ($attempt >= $maxRetries) {
                    LlmUsageLog::safeRecord([
                        'provider' => 'openai',
                        'model' => $model,
                        'request_type' => LlmUsageLog::TYPE_CHAT,
                        'status' => LlmUsageLog::STATUS_ERROR,
                        'latency_ms' => $latencyMs,
                        'error_message' => $lastError,
                    ]);
                    throw $e;
                }
                $delay = max(250, (int) ($baseDelay * pow(2, $attempt - 1))) + random_int(0, 250);
                Log::warning("OpenAI API Connection Error: {$e->getMessage()}. Retrying in {$delay}ms...");
                usleep($delay * 1000);
            } catch (\Illuminate\Http\Client\RequestException $e) {
                throw $e;
            } catch (\Throwable $e) {
                $latencyMs = (int) round((microtime(true) - $startedAt) * 1000);
                $lastError = get_class($e).': '.$e->getMessage();
                if ($attempt >= $maxRetries) {
                    LlmUsageLog::safeRecord([
                        'provider' => 'openai',
                        'model' => $model,
                        'request_type' => LlmUsageLog::TYPE_CHAT,
                        'status' => LlmUsageLog::STATUS_ERROR,
                        'http_status' => $lastHttpStatus,
                        'latency_ms' => $latencyMs,
                        'error_message' => $lastError,
                    ]);
                    throw $e;
                }
                $delay = max(250, (int) ($baseDelay * pow(2, $attempt - 1))) + random_int(0, 250);
                Log::warning("OpenAI API Error: {$e->getMessage()}. Retrying in {$delay}ms...");
                usleep($delay * 1000);
            }
        }

        $suffix = is_string($lastError) && trim($lastError) !== '' ? " ({$lastError})" : '';
        throw new \Exception("OpenAI API failed after {$maxRetries} attempts{$suffix}.");
    }

    protected function chatGemini(array $messages, array $options = []): string
    {
        $apiKey = config('gemini.api_key');
        $model = $this->activeModel($options['model'] ?? null);
        $baseUrl = rtrim((string) config('gemini.base_url', 'https://generativelanguage.googleapis.com'), '/');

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
        ]);

        if (empty($apiKey)) {
            Log::error('Gemini API Key is missing in configuration.');
            LlmUsageLog::safeRecord([
                'provider' => 'gemini',
                'model' => $model,
                'request_type' => LlmUsageLog::TYPE_CHAT,
                'status' => LlmUsageLog::STATUS_ERROR,
                'error_message' => 'Gemini API Key is missing.',
            ]);
            throw new \Exception('Gemini API Key is missing.');
        }

        $timeoutSeconds = max(5, (int) ($options['timeout_seconds'] ?? 30));
        $maxRetries = max(1, (int) ($options['max_retries'] ?? 3));
        $attempt = 0;
        $baseDelay = max(250, (int) ($options['base_delay_ms'] ?? 1000));
        $lastError = null;
        $lastHttpStatus = null;

        while ($attempt < $maxRetries) {
            $attempt++;
            $startedAt = microtime(true);

            try {
                $response = Http::timeout($timeoutSeconds)
                    ->withOptions(['verify' => false])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                        'X-Goog-Api-Key' => $apiKey,
                    ])
                    ->post($endpoint, $payload);

                $latencyMs = (int) round((microtime(true) - $startedAt) * 1000);
                $lastHttpStatus = $response->status();

                if ($response->successful()) {
                    $data = $response->json();
                    $usage = $data['usageMetadata'] ?? [];

                    LlmUsageLog::safeRecord([
                        'provider' => 'gemini',
                        'model' => $model,
                        'request_type' => LlmUsageLog::TYPE_CHAT,
                        'status' => LlmUsageLog::STATUS_SUCCESS,
                        'http_status' => $lastHttpStatus,
                        'prompt_tokens' => (int) ($usage['promptTokenCount'] ?? 0),
                        'completion_tokens' => (int) ($usage['candidatesTokenCount'] ?? 0),
                        'total_tokens' => (int) ($usage['totalTokenCount'] ?? 0),
                        'latency_ms' => $latencyMs,
                    ]);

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
                $lastError = "HTTP {$status}: ".mb_substr((string) $response->body(), 0, 500);

                $retryableStatuses = [408, 429, 500, 502, 503, 504];
                if (in_array($status, $retryableStatuses, true) && $attempt < $maxRetries) {
                    $retryAfterHeader = $response->header('Retry-After');
                    $retryAfterSeconds = is_string($retryAfterHeader) && ctype_digit($retryAfterHeader) ? (int) $retryAfterHeader : null;

                    $delay = $retryAfterSeconds !== null
                        ? max(250, $retryAfterSeconds * 1000)
                        : (int) ($baseDelay * pow(2, $attempt - 1));

                    $delay = max(250, $delay) + random_int(0, 250);
                    Log::warning("Gemini API transient HTTP {$status}. Retrying in {$delay}ms (Attempt {$attempt}/{$maxRetries})...");
                    usleep($delay * 1000);

                    continue;
                }

                LlmUsageLog::safeRecord([
                    'provider' => 'gemini',
                    'model' => $model,
                    'request_type' => LlmUsageLog::TYPE_CHAT,
                    'status' => LlmUsageLog::STATUS_ERROR,
                    'http_status' => $status,
                    'latency_ms' => $latencyMs,
                    'error_message' => $lastError,
                ]);

                Log::error('Gemini API Error', [
                    'status' => $status,
                    'body' => $response->body(),
                ]);
                $response->throw();

            } catch (\Illuminate\Http\Client\ConnectionException $e) {
                $latencyMs = (int) round((microtime(true) - $startedAt) * 1000);
                $lastError = 'ConnectionException: '.$e->getMessage();

                if ($attempt >= $maxRetries) {
                    LlmUsageLog::safeRecord([
                        'provider' => 'gemini',
                        'model' => $model,
                        'request_type' => LlmUsageLog::TYPE_CHAT,
                        'status' => LlmUsageLog::STATUS_ERROR,
                        'latency_ms' => $latencyMs,
                        'error_message' => $lastError,
                    ]);
                    throw $e;
                }

                $delay = max(250, (int) ($baseDelay * pow(2, $attempt - 1))) + random_int(0, 250);
                Log::warning("Gemini API Connection Error: {$e->getMessage()}. Retrying in {$delay}ms...");
                usleep($delay * 1000);

                continue;
            } catch (\Illuminate\Http\Client\RequestException $e) {
                throw $e;
            } catch (\Throwable $e) {
                $latencyMs = (int) round((microtime(true) - $startedAt) * 1000);
                $lastError = get_class($e).': '.$e->getMessage();

                if ($attempt >= $maxRetries) {
                    LlmUsageLog::safeRecord([
                        'provider' => 'gemini',
                        'model' => $model,
                        'request_type' => LlmUsageLog::TYPE_CHAT,
                        'status' => LlmUsageLog::STATUS_ERROR,
                        'http_status' => $lastHttpStatus,
                        'latency_ms' => $latencyMs,
                        'error_message' => $lastError,
                    ]);
                    throw $e;
                }

                $delay = max(250, (int) ($baseDelay * pow(2, $attempt - 1))) + random_int(0, 250);
                Log::warning("Gemini API Error: {$e->getMessage()}. Retrying in {$delay}ms...");
                usleep($delay * 1000);

                continue;
            }
        }

        $suffix = is_string($lastError) && trim($lastError) !== '' ? " ({$lastError})" : '';
        throw new \Exception("Gemini API failed after {$maxRetries} attempts{$suffix}.");
    }

    /**
     * Mendapatkan embedding vector dari teks (mendukung OpenAI maupun Gemini).
     */
    public function embed(string $text): array
    {
        if ($this->activeProvider() === 'openai') {
            return $this->embedOpenAi($text);
        }

        return $this->embedGemini($text);
    }

    protected function embedOpenAi(string $text): array
    {
        $apiKey = (string) config('openai.api_key');
        $model = (string) config('openai.embedding_model', 'text-embedding-3-small');
        $baseUrl = rtrim((string) config('openai.base_url', 'https://api.openai.com/v1'), '/');
        $endpoint = "{$baseUrl}/embeddings";

        if (trim($apiKey) === '') {
            return [];
        }

        $startedAt = microtime(true);

        try {
            $response = Http::timeout(20)
                ->withOptions(['verify' => false])
                ->withToken($apiKey)
                ->acceptJson()
                ->post($endpoint, [
                    'model' => $model,
                    'input' => $text,
                ]);

            $latencyMs = (int) round((microtime(true) - $startedAt) * 1000);

            if ($response->successful()) {
                $data = $response->json();
                $usage = $data['usage'] ?? [];

                LlmUsageLog::safeRecord([
                    'provider' => 'openai',
                    'model' => (string) ($data['model'] ?? $model),
                    'request_type' => LlmUsageLog::TYPE_EMBEDDING,
                    'status' => LlmUsageLog::STATUS_SUCCESS,
                    'http_status' => $response->status(),
                    'prompt_tokens' => (int) ($usage['prompt_tokens'] ?? 0),
                    'completion_tokens' => 0,
                    'total_tokens' => (int) ($usage['total_tokens'] ?? ($usage['prompt_tokens'] ?? 0)),
                    'latency_ms' => $latencyMs,
                ]);

                return $data['data'][0]['embedding'] ?? [];
            }

            LlmUsageLog::safeRecord([
                'provider' => 'openai',
                'model' => $model,
                'request_type' => LlmUsageLog::TYPE_EMBEDDING,
                'status' => LlmUsageLog::STATUS_ERROR,
                'http_status' => $response->status(),
                'latency_ms' => $latencyMs,
                'error_message' => "HTTP {$response->status()}: ".mb_substr((string) $response->body(), 0, 500),
            ]);

            Log::error('OpenAI Embedding API Error', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
        } catch (\Throwable $e) {
            $latencyMs = (int) round((microtime(true) - $startedAt) * 1000);
            LlmUsageLog::safeRecord([
                'provider' => 'openai',
                'model' => $model,
                'request_type' => LlmUsageLog::TYPE_EMBEDDING,
                'status' => LlmUsageLog::STATUS_ERROR,
                'latency_ms' => $latencyMs,
                'error_message' => $e->getMessage(),
            ]);
            Log::error('OpenAI Embedding Exception: '.$e->getMessage());
        }

        return [];
    }

    protected function embedGemini(string $text): array
    {
        $apiKey = config('gemini.api_key');
        $model = 'gemini-embedding-001';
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
            $startedAt = microtime(true);

            try {
                $response = Http::timeout($timeoutSeconds)
                    ->withOptions(['verify' => false])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                        'X-Goog-Api-Key' => $apiKey,
                    ])->post($endpoint, $payload);

                $latencyMs = (int) round((microtime(true) - $startedAt) * 1000);

                if ($response->successful()) {
                    $data = $response->json();

                    LlmUsageLog::safeRecord([
                        'provider' => 'gemini',
                        'model' => $model,
                        'request_type' => LlmUsageLog::TYPE_EMBEDDING,
                        'status' => LlmUsageLog::STATUS_SUCCESS,
                        'http_status' => $response->status(),
                        'prompt_tokens' => (int) ceil(mb_strlen($text) / 4),
                        'completion_tokens' => 0,
                        'total_tokens' => (int) ceil(mb_strlen($text) / 4),
                        'latency_ms' => $latencyMs,
                    ]);

                    return $data['embedding']['values'] ?? [];
                }

                $status = $response->status();
                $lastError = "HTTP {$status}: ".mb_substr((string) $response->body(), 0, 500);

                $retryableStatuses = [408, 429, 500, 502, 503, 504];
                if (in_array($status, $retryableStatuses, true) && $attempt < $maxRetries) {
                    $retryAfterHeader = $response->header('Retry-After');
                    $retryAfterSeconds = is_string($retryAfterHeader) && ctype_digit($retryAfterHeader) ? (int) $retryAfterHeader : null;

                    $delay = $retryAfterSeconds !== null
                        ? max(250, $retryAfterSeconds * 1000)
                        : (int) ($baseDelay * pow(2, $attempt - 1));

                    $delay = max(250, $delay) + random_int(0, 250);
                    Log::warning("Gemini Embedding API transient HTTP {$status}. Retrying in {$delay}ms...");
                    usleep($delay * 1000);

                    continue;
                }

                LlmUsageLog::safeRecord([
                    'provider' => 'gemini',
                    'model' => $model,
                    'request_type' => LlmUsageLog::TYPE_EMBEDDING,
                    'status' => LlmUsageLog::STATUS_ERROR,
                    'http_status' => $status,
                    'latency_ms' => $latencyMs,
                    'error_message' => $lastError,
                ]);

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

                $delay = max(250, (int) ($baseDelay * pow(2, $attempt - 1))) + random_int(0, 250);
                usleep($delay * 1000);

                continue;
            } catch (\Throwable $e) {
                $lastError = get_class($e).': '.$e->getMessage();

                if ($attempt >= $maxRetries) {
                    Log::error('Gemini Embedding Exception: '.$e->getMessage());

                    return [];
                }

                $delay = max(250, (int) ($baseDelay * pow(2, $attempt - 1))) + random_int(0, 250);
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
