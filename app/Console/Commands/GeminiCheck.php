<?php

namespace App\Console\Commands;

use App\Services\GeminiClient;
use Illuminate\Console\Command;
use Illuminate\Http\Client\RequestException;

class GeminiCheck extends Command
{
    protected $signature = 'gemini:check {--model= : Override model name (default: GEMINI_MODEL / config)}';

    protected $description = 'Check whether the configured Gemini API key can call the configured model.';

    public function handle(GeminiClient $gemini): int
    {
        $model = (string) ($this->option('model') ?: config('gemini.fast_model'));

        if ($model === '') {
            $this->error('Model is empty. Set GEMINI_MODEL in .env or pass --model=...');

            return self::FAILURE;
        }

        $this->info("Model: {$model}");

        try {
            $text = $gemini->chat(
                [
                    [
                        'role' => 'user',
                        'content' => 'Balas dengan satu kata: OK',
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
