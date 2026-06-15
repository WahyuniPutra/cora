<?php

namespace App\Services;

use App\Models\Antipola;
use App\Models\InterviewSession;
use App\Models\Message;
use App\Models\Persona;
use App\Models\PersonaPerceptionEvaluation;
use App\Models\RagKnowledge;
use App\Models\RagPersona;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class RagService
{
    public function __construct(
        protected GeminiClient $llm,
        protected PersonaPerceptionScaleService $ppsService
    ) {}

    public function findBestRagPersona(string $text): ?RagPersona
    {
        // 1. Generate Query Embedding
        $queryVec = $this->llm->embed($text);
        if (empty($queryVec)) {
            // Fallback to old logic if embedding fails? Or just return null?
            // Let's fallback to semantic score if embedding is empty, but for now assuming it works.
            return null;
        }

        // 2. Fetch Candidates with embeddings
        $candidates = RagPersona::where('rating', '>=', 7)
            ->whereNotNull('embedding')
            ->get();

        if ($candidates->isEmpty()) {
            return null;
        }

        // 3. Calculate Similarity
        $scored = $candidates->map(function ($item) use ($queryVec) {
            $docVec = $item->embedding;
            if (empty($docVec)) {
                $item->similarity = 0;
            } else {
                $item->similarity = $this->calculateCosineSimilarity($queryVec, $docVec);
            }

            return $item;
        });

        // 4. Sort & Get Best
        return $scored->sortByDesc('similarity')->first();
    }

    /**
     * Ambil antipola yang paling relevan secara semantik dengan konteks percakapan.
     * Tujuannya memberikan "Warning" spesifik agar agen tidak melakukan kesalahan tersebut.
     */
    public function getSemanticAntipolaExamples(string $query, int $limit = 3): Collection
    {
        // 1. Generate Query Embedding
        $queryVec = $this->llm->embed($query);
        if (empty($queryVec)) {
            return collect([]);
        }

        // 2. Fetch All Candidates (yang punya embedding)
        // Dataset Antipola kecil (< 50 items), jadi fetch all is fine.
        $candidates = Antipola::whereNotNull('embedding')->get();

        if ($candidates->isEmpty()) {
            return collect([]);
        }

        // 3. Calculate Similarity
        $scored = $candidates->map(function ($item) use ($queryVec) {
            $docVec = $item->embedding; // Casted to array by Model
            if (empty($docVec)) {
                $item->similarity = 0;
            } else {
                $item->similarity = $this->calculateCosineSimilarity($queryVec, $docVec);
            }

            return $item;
        });

        // 4. Sort & Take Top N
        // Threshold opsional: misal > 0.4
        return $scored
            ->sortByDesc('similarity')
            ->take($limit)
            ->values();
    }

    /**
     * Hitung Cosine Similarity antara dua vektor.
     */
    protected function calculateCosineSimilarity(array $vecA, array $vecB): float
    {
        $dotProduct = 0;
        $normA = 0;
        $normB = 0;

        $count = min(count($vecA), count($vecB));

        for ($i = 0; $i < $count; $i++) {
            $dotProduct += $vecA[$i] * $vecB[$i];
            $normA += $vecA[$i] * $vecA[$i];
            $normB += $vecB[$i] * $vecB[$i];
        }

        if ($normA == 0 || $normB == 0) {
            return 0;
        }

        return $dotProduct / (sqrt($normA) * sqrt($normB));
    }

    /**
     * Ambil contoh pertanyaan BAGUS (Good Examples) yang relevan secara semantik.
     * Menggunakan Vector Search.
     */
    public function getSemanticGoodExamples(string $query, int $projectId, int $limit = 5): Collection
    {
        // 1. Generate Query Embedding
        $queryVec = $this->llm->embed($query);
        if (empty($queryVec)) {
            return RagKnowledge::whereNull('project_id')
                ->where('source_type', 'admin_seed')
                ->inRandomOrder()
                ->limit($limit)
                ->get();
        }

        // 2. Fetch Candidates
        // a. RagKnowledge (Self Learned)
        $selfLearned = RagKnowledge::where('project_id', $projectId)
            ->where('source_type', 'self_learned')
            ->whereNotNull('embedding')
            ->latest()
            ->limit(100) // Ambil cukup banyak untuk di-scan
            ->get();

        $adminSeed = RagKnowledge::whereNull('project_id')
            ->where('source_type', 'admin_seed')
            ->latest()
            ->limit(200)
            ->get();

        // b. Antipola Good Examples
        // Kita gunakan embedding Antipola yang sudah ada
        $antipola = Antipola::whereNotNull('good_example')
            ->whereNotNull('embedding')
            ->get();

        // 3. Calculate Similarity & Merge
        $candidates = collect();

        // Process Self Learned
        foreach ($selfLearned as $item) {
            $sim = $this->calculateCosineSimilarity($queryVec, $item->embedding);
            $item->similarity = $sim;
            $candidates->push($item);
        }

        foreach ($adminSeed as $item) {
            $sim = 0;
            if (! empty($item->embedding)) {
                $sim = $this->calculateCosineSimilarity($queryVec, $item->embedding);
            }
            $item->similarity = $sim;
            $candidates->push($item);
        }

        // Process Antipola
        foreach ($antipola as $a) {
            $sim = $this->calculateCosineSimilarity($queryVec, $a->embedding);

            // Konversi ke struktur seragam
            $wrapper = new RagKnowledge([
                'question' => $a->good_example,
                'source_type' => 'antipola_good_'.$a->code,
            ]);
            $wrapper->similarity = $sim;
            // Hack: set ID negatif biar gak conflict kalau butuh ID
            $wrapper->id = -1 * $a->id;

            $candidates->push($wrapper);
        }

        // 4. Sort & Take Top N
        $top = $candidates
            ->sortByDesc('similarity')
            ->take($limit)
            ->values();

        if ($top->isEmpty()) {
            return RagKnowledge::whereNull('project_id')
                ->where('source_type', 'admin_seed')
                ->inRandomOrder()
                ->limit($limit)
                ->get();
        }

        return $top;
    }

    /**
     * Retrieve + rerank rag_knowledge berdasarkan query yang sudah di-rewrite
     * dan MENYERTAKAN persona stakeholder sebagai konteks tambahan.
     */
    public function retrieveContextForSession(
        InterviewSession $session,
        string $query,
        int $limit = 10,
        bool $includePersona = true
    ): Collection {
        $projectId = $session->project_id;

        // ========== 1. Ambil persona untuk stakeholder + project ini ==========
        $persona = null;
        $stakeholder = $session->stakeholder;

        if ($includePersona && method_exists($stakeholder, 'personas')) {
            $persona = $stakeholder->personas()
                ->where('project_id', $projectId)
                ->latest()
                ->first();
        }

        // ========== 2. Generate Query Embedding ==========
        $queryVec = $this->llm->embed($query);

        // ========== 3. Ambil kandidat pengetahuan dari rag_knowledge (Vector Search) ==========
        $baseQuery = RagKnowledge::whereNotNull('embedding')
            ->where(function ($q) use ($projectId) {
                $q->whereNull('project_id')
                    ->orWhere('project_id', $projectId);
            });

        $candidates = $baseQuery->get();

        // Calculate Similarity
        if (! empty($queryVec)) {
            $candidates = $candidates->map(function ($item) use ($queryVec, $projectId) {
                $sim = $this->calculateCosineSimilarity($queryVec, $item->embedding);

                // Boost sedikit untuk project yang sama agar lebih prioritas daripada global jika mirip
                if ($item->project_id === $projectId) {
                    $sim += 0.05;
                }

                $item->similarity = $sim;

                return $item;
            });
        } else {
            // Fallback if embedding fails (shouldn't happen often)
            $candidates = $candidates->map(function ($item) {
                $item->similarity = 0;

                return $item;
            });
        }

        // ========== 4. Kalau ada persona, jadikan “virtual knowledge chunk” ==========
        if ($includePersona && $persona && $persona->content) {
            // Konten persona bisa berupa array (dari JSON) atau string
            $contentData = $persona->content;

            // Jika string JSON, coba decode dulu
            if (is_string($contentData)) {
                $trimmed = trim($contentData);
                if (str_starts_with($trimmed, '{') || str_starts_with($trimmed, '[')) {
                    $decoded = json_decode($trimmed, true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $contentData = $decoded;
                    }
                }
            }

            $textContext = '';

            if (is_array($contentData)) {
                // Ambil bagian penting saja untuk konteks RAG
                $result = $contentData['json_schema']['result'] ?? [];

                // Format teks ringkas untuk LLM
                $narrative = $result['narative'] ?? '';
                $internal = $result['internal_layer'] ?? [];
                $external = $result['external_layer'] ?? [];

                if (empty($internal) && (isset($result['full_name']) || isset($result['demographics']))) {
                    $internal = [
                        'full_name' => $result['full_name'] ?? null,
                        'demographics' => $result['demographics'] ?? [],
                    ];
                }

                $fullName = $internal['full_name'] ?? '';
                $occupation = $internal['demographics']['occupation'] ?? '';
                $goals = $external['goals'] ?? [];
                $painPoints = $external['pain_points'] ?? [];
                $motivation = $external['motivation'] ?? '';
                $techInteraction = $external['tech_interaction'] ?? '';
                $collaborationStyle = $external['collaboration_style'] ?? '';

                $lines = [];
                if ($fullName !== '' || $occupation !== '') {
                    $lines[] = trim("Nama: {$fullName} | Peran: {$occupation}");
                }
                if (! empty($goals) && is_array($goals)) {
                    $lines[] = "Goals:\n- ".implode("\n- ", array_slice($goals, 0, 5));
                }
                if (! empty($painPoints) && is_array($painPoints)) {
                    $lines[] = "Pain Points:\n- ".implode("\n- ", array_slice($painPoints, 0, 5));
                }
                if (is_string($motivation) && trim($motivation) !== '') {
                    $lines[] = "Motivation:\n{$motivation}";
                }
                if (is_string($techInteraction) && trim($techInteraction) !== '') {
                    $lines[] = "Tech Interaction:\n{$techInteraction}";
                }
                if (is_string($collaborationStyle) && trim($collaborationStyle) !== '') {
                    $lines[] = "Collaboration Style:\n{$collaborationStyle}";
                }
                if (is_string($narrative) && trim($narrative) !== '') {
                    $lines[] = "Narrative:\n{$narrative}";
                }

                if (! empty($lines)) {
                    $textContext = implode("\n\n", $lines);
                } else {
                    $mixed = $result['mixed'] ?? '';
                    $bullets = isset($result['bullets']) && is_array($result['bullets'])
                        ? implode("\n- ", $result['bullets'])
                        : ($result['bullets'] ?? '');
                    $textContext = "Ringkasan:\n{$mixed}\n\nDetail:\n{$narrative}\n\nPoin Penting:\n- {$bullets}";
                }
            } else {
                $textContext = (string) $contentData;
            }

            $personaChunk = new RagKnowledge([
                'project_id' => $projectId,
                'question' => "PERSONA STAKEHOLDER (HIPOTESIS/SIMULASI - TIDAK SEPENUHNYA BENAR):\n".$textContext,
                'validated_answer' => null,
                'source_type' => 'persona',
            ]);

            // supaya bisa di-sort bareng collection biasa
            $personaChunk->exists = false;
            $personaChunk->id = null;

            // Persona selalu paling relevan
            $personaChunk->similarity = 2.0; // Max score > 1.0

            // masukkan di depan kumpulan kandidat
            $candidates->prepend($personaChunk);
        }

        // ========== 5. Sort & Take Top N ==========
        return $candidates
            ->sortByDesc('similarity')
            ->take($limit)
            ->values();
    }

    /**
     * Simpan pertanyaan yang sudah lolos validasi ke RAG.
     */
    public function storeQuestionFromMessage(
        Message $message,
        string $sourceType = 'self_learned'
    ): RagKnowledge {
        // 1. Generate Embedding
        $embedding = $this->llm->embed($message->content);

        // 2. Simpan dengan embedding
        return RagKnowledge::create([
            'project_id' => $message->session->project_id ?? null,
            'question' => $message->content,
            'source_type' => $sourceType,
            'is_valid' => true,
            'embedding' => $embedding,
        ]);
    }

    public function evaluatePersonaQuality(array $content, string $originalInput = ''): int
    {
        $evaluation = $this->ppsService->evaluateWithLlm($content, $originalInput);

        return (int) ($evaluation['rating_1_to_10'] ?? 5);
    }

    public function ensurePpsEligiblePersonaContent(array $content, string $originalInput = '', int $maxRepairAttempts = 3): array
    {
        $currentContent = $content;
        $evaluation = $this->ppsService->evaluateWithLlm($currentContent, $originalInput);
        $attempts = 0;

        while (! $this->passesPpsThreshold($evaluation) && $attempts < $maxRepairAttempts) {
            $attempts++;

            $repairedContent = $this->repairPersonaContentWithLlm(
                $currentContent,
                $originalInput,
                $evaluation,
                $attempts,
                $maxRepairAttempts
            );

            if (! is_array($repairedContent)) {
                break;
            }

            $currentContent = $repairedContent;
            $evaluation = $this->ppsService->evaluateWithLlm($currentContent, $originalInput);
        }

        $evaluation['repair_attempts'] = $attempts;
        $evaluation['passed_threshold'] = $this->passesPpsThreshold($evaluation);
        $evaluation['passing_threshold'] = $this->ppsService->getPassingOverallScore();

        return [
            'content' => $currentContent,
            'evaluation' => $evaluation,
        ];
    }

    protected function passesPpsThreshold(array $evaluation): bool
    {
        return (float) ($evaluation['overall_score'] ?? 0) >= $this->ppsService->getPassingOverallScore();
    }

    protected function repairPersonaContentWithLlm(
        array $content,
        string $originalInput,
        array $evaluation,
        int $attempt,
        int $maxRepairAttempts
    ): ?array {
        $model = (string) config('gemini.fast_model', config('gemini.model', 'gemini-2.5-flash'));
        $contentJson = json_encode($content, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        $evaluationJson = json_encode([
            'overall_score' => $evaluation['overall_score'] ?? null,
            'construct_scores' => $evaluation['construct_scores'] ?? [],
            'reasoning' => $evaluation['reasoning'] ?? null,
            'adaptation_note' => $evaluation['adaptation_note'] ?? null,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        $prompt = <<<PROMPT
Anda adalah Persona Self-Repair Engine.

TUGAS:
- Revisi persona JSON berikut agar skor PPS meningkat hingga minimal {$this->ppsService->getPassingOverallScore()}/7.
- Ini adalah percobaan perbaikan ke-{$attempt} dari maksimum {$maxRepairAttempts}.
- Fokuskan perbaikan pada konstruk PPS yang masih lemah menurut hasil audit.

BATASAN WAJIB:
- Pertahankan format JSON dan struktur schema yang sama.
- JANGAN tambahkan gambar, foto, avatar, atau URL gambar.
- Persona ini text-only. Item PPS berbasis gambar akan diperlakukan N/A, jadi jangan "mengakali" dengan menambahkan visual palsu.
- JANGAN mengubah fakta inti yang bertentangan dengan input asli.
- Boleh memperjelas narasi, goals, pain points, quote, motivation, mental model, dan konsistensi antar bagian agar persona lebih jelas, lengkap, kredibel, dan layak digunakan.
- Jika ada bagian terlalu generik, buat lebih spesifik tetapi tetap setia pada input asli.
- Output JSON saja tanpa markdown.

INPUT ASLI:
{$originalInput}

HASIL AUDIT PPS TERAKHIR:
{$evaluationJson}

PERSONA JSON SAAT INI:
{$contentJson}
PROMPT;

        try {
            $response = $this->llm->chat([
                ['role' => 'user', 'content' => $prompt],
            ], [
                'model' => $model,
                'temperature' => 0.2,
                'top_p' => 0.9,
                'timeout_seconds' => 60,
                'max_retries' => 2,
                'base_delay_ms' => 750,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Persona self-repair failed', [
                'attempt' => $attempt,
                'error' => $e->getMessage(),
            ]);

            return null;
        }

        return $this->decodePersonaJson($response);
    }

    protected function decodePersonaJson(string $response): ?array
    {
        $clean = str_replace(['```json', '```'], '', $response);
        $clean = trim($clean);

        $decoded = json_decode($clean, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return $decoded;
        }

        $start = strpos($clean, '{');
        $end = strrpos($clean, '}');
        if ($start === false || $end === false || $end <= $start) {
            return null;
        }

        $candidate = substr($clean, $start, $end - $start + 1);
        $decoded = json_decode($candidate, true);

        return json_last_error() === JSON_ERROR_NONE && is_array($decoded)
            ? $decoded
            : null;
    }

    public function auditExistingRagPersona(RagPersona $ragPersona): PersonaPerceptionEvaluation
    {
        $content = $ragPersona->content;
        if (is_string($content)) {
            $content = json_decode($content, true);
        }

        if (! is_array($content)) {
            throw new \InvalidArgumentException("RagPersona {$ragPersona->id} tidak memiliki konten persona yang valid.");
        }

        $originalInput = '';
        $linkedPersona = $ragPersona->personas()->latest()->first();
        if ($linkedPersona) {
            $originalInput = $linkedPersona->background_snapshot ?? '';
        }

        $repairResult = $this->ensurePpsEligiblePersonaContent($content, $originalInput);
        $content = $repairResult['content'];
        $ppsEvaluation = $repairResult['evaluation'];
        $rating = (int) ($ppsEvaluation['rating_1_to_10'] ?? $ragPersona->rating ?? 5);

        $ragPersona->forceFill([
            'content' => $content,
            'rating' => $rating,
        ])->save();

        return PersonaPerceptionEvaluation::updateOrCreate(
            [
                'rag_persona_id' => $ragPersona->id,
                'evaluation_mode' => 'llm_auto',
            ],
            [
                'evaluator_id' => null,
                'task_context' => $ppsEvaluation['task_context'] ?? $this->ppsService->getDefaultTaskContext(),
                'evaluation_mode' => 'llm_auto',
                'evaluator_label' => 'LLM PPS Auditor',
                'llm_model' => $ppsEvaluation['llm_model'] ?? 'gemini-2.5-flash',
                'responses' => $ppsEvaluation['responses'] ?? [],
                'construct_scores' => $ppsEvaluation['construct_scores'] ?? [],
                'overall_score' => $ppsEvaluation['overall_score'] ?? 4.0,
                'notes' => $ppsEvaluation['reasoning'] ?? null,
                'raw_result' => array_merge(
                    $ppsEvaluation['raw_result'] ?? [],
                    [
                        'adaptation_note' => $ppsEvaluation['adaptation_note'] ?? null,
                        'has_visual' => $ppsEvaluation['has_visual'] ?? null,
                        'repair_attempts' => $ppsEvaluation['repair_attempts'] ?? 0,
                        'passed_threshold' => $ppsEvaluation['passed_threshold'] ?? false,
                        'passing_threshold' => $ppsEvaluation['passing_threshold'] ?? $this->ppsService->getPassingOverallScore(),
                    ]
                ),
            ]
        );
    }

    /**
     * Menyimpan persona yang sudah digenerate sebagai knowledge base RAG (self-learning).
     * Pastikan persona ini sudah dianggap bagus/valid.
     */
    public function storePersonaAsRagEntry(Persona $persona, string $sourceType = 'learned'): ?RagPersona
    {
        $content = $persona->content;

        // Ensure content is array
        if (is_string($content)) {
            $content = json_decode($content, true);
        }

        if (! is_array($content)) {
            return null; // Invalid content
        }

        $taxonomy = $content['json_schema']['taxonomy'] ?? [];
        $domainLabel = $taxonomy['domain']['label'] ?? 'General';
        $domainKey = $taxonomy['domain']['key'] ?? 'general';

        // Prioritize User Position, then Stakeholder Role Label
        $roleLabel = $persona->stakeholder->user->position ?? $persona->stakeholder->role_label ?? 'Stakeholder';

        // Generate tags from narrative or taxonomy
        $tags = [];
        $tags[] = $domainKey;
        $tags[] = strtolower($roleLabel);

        // Extract keywords from Scientific Structure (Cognitive/Affective)
        $result = $content['json_schema']['result'] ?? [];
        $scientific = $result['scientific_struct'] ?? [];

        if (! empty($scientific)) {
            // Ambil keywords dari pain points, fears, motivations
            $affective = $scientific['affective_empathy'] ?? [];
            $sources = array_merge(
                $affective['pain_points'] ?? [],
                $affective['fears'] ?? [],
                $affective['motivations'] ?? []
            );

            foreach ($sources as $text) {
                // Jika pendek, jadikan tag langsung. Jika panjang, ambil kata kunci?
                // Kita ambil phrase jika < 5 kata
                if (str_word_count($text) <= 5) {
                    $tags[] = strtolower($text);
                }
            }

            // Ambil goals dari cognitive
            $goals = $scientific['cognitive_empathy']['goals'] ?? [];
            foreach ($goals as $g) {
                if (str_word_count($g) <= 5) {
                    $tags[] = strtolower($g);
                }
            }
        } else {
            // Fallback ke bullets (legacy structure)
            $bullets = $result['bullets'] ?? [];
            if (is_array($bullets)) {
                foreach ($bullets as $bullet) {
                    if (str_word_count($bullet) <= 5) {
                        $tags[] = strtolower($bullet);
                    }
                }
            }
        }

        // Add some keywords from detail
        if (isset($taxonomy['detail'])) {
            // Simple tokenization
            $words = preg_split('/\s+/', strtolower($taxonomy['detail']));
            $tags = array_merge($tags, $words);
        }

        // Cleanup tags: remove duplicates, remove very short words, limit total count
        $uniqueTags = array_unique(array_filter($tags, fn ($t) => strlen($t) > 3));
        $tagsString = implode(', ', array_slice($uniqueTags, 0, 15)); // Limit to 15 tags

        $originalInput = $persona->background_snapshot ?? '';
        $repairResult = $this->ensurePpsEligiblePersonaContent($content, $originalInput);
        $content = $repairResult['content'];
        $ppsEvaluation = $repairResult['evaluation'];
        $rating = (int) ($ppsEvaluation['rating_1_to_10'] ?? 5);

        if ($sourceType === 'learned' && ! ($ppsEvaluation['passed_threshold'] ?? false)) {
            return null;
        }

        $ragPersona = RagPersona::create([
            'domain' => $domainLabel,
            'role' => $roleLabel,
            'tags' => $tagsString,
            'content' => $content, // Eloquent casts to JSON automatically
            'source_type' => $sourceType,
            'rating' => $rating,
        ]);

        PersonaPerceptionEvaluation::updateOrCreate(
            [
                'rag_persona_id' => $ragPersona->id,
                'evaluation_mode' => 'llm_auto',
            ],
            [
                'evaluator_id' => null,
                'task_context' => $ppsEvaluation['task_context'] ?? $this->ppsService->getDefaultTaskContext(),
                'evaluation_mode' => 'llm_auto',
                'evaluator_label' => 'LLM PPS Auditor',
                'llm_model' => $ppsEvaluation['llm_model'] ?? 'gemini-2.5-flash',
                'responses' => $ppsEvaluation['responses'] ?? [],
                'construct_scores' => $ppsEvaluation['construct_scores'] ?? [],
                'overall_score' => $ppsEvaluation['overall_score'] ?? 4.0,
                'notes' => $ppsEvaluation['reasoning'] ?? null,
                'raw_result' => array_merge(
                    $ppsEvaluation['raw_result'] ?? [],
                    [
                        'adaptation_note' => $ppsEvaluation['adaptation_note'] ?? null,
                        'has_visual' => $ppsEvaluation['has_visual'] ?? null,
                        'repair_attempts' => $ppsEvaluation['repair_attempts'] ?? 0,
                        'passed_threshold' => $ppsEvaluation['passed_threshold'] ?? false,
                        'passing_threshold' => $ppsEvaluation['passing_threshold'] ?? $this->ppsService->getPassingOverallScore(),
                    ]
                ),
            ]
        );

        return $ragPersona;
    }
}
