<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Antipola;
use App\Models\RagKnowledge;
use App\Models\RagPersona;
use App\Services\GeminiClient;
use Illuminate\Support\Facades\Log;

class EmbedAllData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rag:embed-all {--force : Force re-embed all data}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate embeddings for Antipola, RagKnowledge, and RagPersona data';

    /**
     * Execute the console command.
     */
    public function handle(GeminiClient $gemini)
    {
        $this->info('Starting embedding process...');

        $force = $this->option('force');

        // 1. Process Antipola
        $this->info('Processing Antipola...');
        $antipolaQuery = Antipola::query();
        if (!$force) {
            $antipolaQuery->whereNull('embedding');
        }
        
        $antipolaItems = $antipolaQuery->get();
        $bar = $this->output->createProgressBar($antipolaItems->count());
        $bar->start();

        foreach ($antipolaItems as $item) {
            try {
                // Combine relevant fields for embedding
                // "Code: Description. Bad Example: ... Good Example: ..."
                $text = "Code {$item->code}: {$item->description}. Bad Example: {$item->bad_example}. Good Example: {$item->good_example}";
                
                $embedding = $gemini->embed($text);
                
                if (!empty($embedding)) {
                    $item->embedding = $embedding;
                    $item->save();
                } else {
                    $this->error("\nFailed to embed Antipola ID: {$item->id}");
                }
            } catch (\Exception $e) {
                Log::error("Failed to embed Antipola ID {$item->id}: " . $e->getMessage());
                $this->error("\nError embedding Antipola ID: {$item->id}");
            }
            $bar->advance();
            // Avoid rate limits
            usleep(500000); // 0.5s delay
        }
        $bar->finish();
        $this->newLine();

        // 2. Process RagKnowledge
        $this->info('Processing RagKnowledge...');
        $ragQuery = RagKnowledge::query();
        if (!$force) {
            $ragQuery->whereNull('embedding');
        }

        $ragItems = $ragQuery->get();
        $barRag = $this->output->createProgressBar($ragItems->count());
        $barRag->start();

        foreach ($ragItems as $item) {
            try {
                $text = $item->question;
                if ($item->validated_answer) {
                    $text .= "\nAnswer: " . $item->validated_answer;
                }

                $embedding = $gemini->embed($text);

                if (!empty($embedding)) {
                    $item->embedding = $embedding;
                    $item->save();
                } else {
                    $this->error("\nFailed to embed RagKnowledge ID: {$item->id}");
                }
            } catch (\Exception $e) {
                Log::error("Failed to embed RagKnowledge ID {$item->id}: " . $e->getMessage());
                $this->error("\nError embedding RagKnowledge ID: {$item->id}");
            }
            $barRag->advance();
            usleep(500000);
        }
        $barRag->finish();
        $this->newLine();

        // 3. Process RagPersona
        $this->info('Processing RagPersona...');
        $ragPersonaQuery = RagPersona::query();
        if (!$force) {
            $ragPersonaQuery->whereNull('embedding');
        }

        $ragPersonaItems = $ragPersonaQuery->get();
        $barPersona = $this->output->createProgressBar($ragPersonaItems->count());
        $barPersona->start();

        foreach ($ragPersonaItems as $item) {
            try {
                // Combine relevant fields for embedding
                // Use the same logic as in RagService::findBestRagPersona
                // $concat = trim(($item->domain ?? '') . ' ' . ($item->role ?? '') . ' ' . ($item->tags ?? ''));
                $text = trim(($item->domain ?? '') . ' ' . ($item->role ?? '') . ' ' . ($item->tags ?? ''));
                
                // If content is text, append it
                if (is_string($item->content)) {
                    $text .= "\n" . mb_substr($item->content, 0, 500);
                } elseif (is_array($item->content)) {
                    // Try to extract some narrative
                    $narrative = $item->content['json_schema']['result']['narative'] ?? '';
                    if ($narrative) {
                        $text .= "\n" . mb_substr($narrative, 0, 500);
                    }
                }

                $embedding = $gemini->embed($text);

                if (!empty($embedding)) {
                    $item->embedding = $embedding;
                    $item->save();
                } else {
                    $this->error("\nFailed to embed RagPersona ID: {$item->id}");
                }
            } catch (\Exception $e) {
                Log::error("Failed to embed RagPersona ID {$item->id}: " . $e->getMessage());
                $this->error("\nError embedding RagPersona ID: {$item->id}");
            }
            $barPersona->advance();
            usleep(500000);
        }
        $barPersona->finish();
        $this->newLine();

        $this->info('Embedding process completed!');
    }
}
