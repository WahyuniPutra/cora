<?php

namespace App\Console\Commands;

use App\Models\RagPersona;
use App\Services\RagService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ReauditRagPersonas extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'persona:re-audit-pps
                            {--id=* : ID rag_persona tertentu yang ingin diaudit}
                            {--source= : Filter source_type (seeder atau learned)}
                            {--limit=0 : Batasi jumlah data yang diproses}
                            {--chunk=20 : Ukuran chunk pemrosesan}
                            {--sleep=500 : Jeda antar item dalam milidetik}
                            {--only-missing : Hanya audit persona yang belum punya hasil PPS otomatis}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Re-audit massal rag_personas lama menggunakan PPS otomatis berbasis LLM';

    /**
     * Execute the console command.
     */
    public function handle(RagService $ragService): int
    {
        $query = RagPersona::query()->orderBy('id');

        $ids = array_filter(array_map('intval', (array) $this->option('id')));
        if (!empty($ids)) {
            $query->whereIn('id', $ids);
        }

        $source = $this->option('source');
        if (!empty($source)) {
            $query->where('source_type', $source);
        }

        if ($this->option('only-missing')) {
            $query->whereDoesntHave('ppsEvaluations', function ($q) {
                $q->where('evaluation_mode', 'llm_auto');
            });
        }

        $limit = max(0, (int) $this->option('limit'));
        if ($limit > 0) {
            $query->limit($limit);
        }

        $sleepMs = max(0, (int) $this->option('sleep'));
        $chunkSize = max(1, (int) $this->option('chunk'));
        $personas = $query->get();

        if ($personas->isEmpty()) {
            $this->warn('Tidak ada rag_persona yang cocok untuk diproses.');
            return self::SUCCESS;
        }

        $this->info("Memulai re-audit PPS untuk {$personas->count()} rag_persona...");

        $bar = $this->output->createProgressBar($personas->count());
        $bar->start();

        $success = 0;
        $failed = 0;

        foreach ($personas->chunk($chunkSize) as $chunk) {
            foreach ($chunk as $ragPersona) {
                try {
                    $evaluation = $ragService->auditExistingRagPersona($ragPersona);
                    $success++;

                    $this->newLine();
                    $this->line(sprintf(
                        '[OK] ID %d | rating=%d/10 | pps=%s/7',
                        $ragPersona->id,
                        $ragPersona->fresh()->rating,
                        number_format((float) $evaluation->overall_score, 2)
                    ));
                } catch (\Throwable $e) {
                    $failed++;

                    Log::error('Bulk PPS re-audit failed', [
                        'rag_persona_id' => $ragPersona->id,
                        'error' => $e->getMessage(),
                    ]);

                    $this->newLine();
                    $this->error("[FAIL] ID {$ragPersona->id} | {$e->getMessage()}");
                }

                $bar->advance();

                if ($sleepMs > 0) {
                    usleep($sleepMs * 1000);
                }
            }
        }

        $bar->finish();
        $this->newLine(2);
        $this->info("Selesai. Berhasil: {$success}, Gagal: {$failed}");

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }
}
