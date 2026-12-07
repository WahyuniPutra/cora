<?php

namespace App\Console\Commands;

use App\Services\GeminiClient;
use Illuminate\Console\Command;
use Illuminate\Http\Client\RequestException;

class GeminiCheck extends Command
{
    protected $signature = 'gemini:check {--model= : Override model name}';

    protected $description = 'Check whether the configured LLM provider (OpenAI / Gemini) API key is responding.';

    public function handle(GeminiClient $llm): int
    {
        $provider = $llm->activeProvider();
        $model = $llm->activeModel($this->option('model') ?: null);

        if ($model === '') {
            $this->error('Model is empty. Check OPENAI_MODEL or GEMINI_MODEL in .env.');

            return self::FAILURE;
        }

        $this->info("Provider: {$provider}");
        $this->info("Model: {$model}");

        try {
            $text = $llm->chat(
                [
                    [
                        'role' => 'user',
                        'content' => 'Reply with one word: OK',
                    ],
                ],
                [
                    'model' => $model,
                    'temperature' => 0,
                ]
            );

            $preview = mb_substr(trim((string) $text), 0, 120);
            $this->info('Status: OK');
            $this->line('Response: '.$preview);

            return self::SUCCESS;
        } catch (RequestException $e) {
            $status = $e->response?->status();
            $body = $e->response?->body();

            $this->error('Status: FAILED');
            if ($status) {
                $this->line("HTTP: {$status}");
            }
            if (is_string($body) && $body !== '') {
                $this->line('Body: '.mb_substr($body, 0, 400));
            }

            return self::FAILURE;
        } catch (\Throwable $e) {
            $this->error('Status: FAILED');
            $this->line('Error: '.$e->getMessage());

            return self::FAILURE;
        }
    }
}
