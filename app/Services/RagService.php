<?php

namespace App\Services;

use App\Models\InterviewSession;
use App\Models\Message;
use App\Models\RagKnowledge;
use App\Models\RagPersona;
use App\Models\Persona;
use App\Models\Antipola;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class RagService
{
    public function __construct(
        protected GeminiClient $llm
    ) {
    }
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
            return collect([]);
        }

        // 2. Fetch Candidates
        // a. RagKnowledge (Self Learned)
        $selfLearned = RagKnowledge::where('project_id', $projectId)
            ->where('source_type', 'self_learned')
            ->whereNotNull('embedding')
            ->latest()
            ->limit(100) // Ambil cukup banyak untuk di-scan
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

        // Process Antipola
        foreach ($antipola as $a) {
            $sim = $this->calculateCosineSimilarity($queryVec, $a->embedding);
            
            // Konversi ke struktur seragam
            $wrapper = new RagKnowledge([
                'question' => $a->good_example,
                'source_type' => 'antipola_good_' . $a->code,
            ]);
            $wrapper->similarity = $sim;
            // Hack: set ID negatif biar gak conflict kalau butuh ID
            $wrapper->id = -1 * $a->id; 
            
            $candidates->push($wrapper);
        }

        // 4. Sort & Take Top N
        return $candidates
            ->sortByDesc('similarity')
            ->take($limit)
            ->values();
    }

    /**
     * Retrieve + rerank rag_knowledge berdasarkan query yang sudah di-rewrite
     * dan MENYERTAKAN persona stakeholder sebagai konteks tambahan.
     */
    public function retrieveContextForSession(
        InterviewSession $session,
        string $query,
        int $limit = 10
    ): Collection {
        $projectId = $session->project_id;

        // ========== 1. Ambil persona untuk stakeholder + project ini ==========
        $persona = null;
        $stakeholder = $session->stakeholder;

        if (method_exists($stakeholder, 'personas')) {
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
        if (!empty($queryVec)) {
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
        if ($persona && $persona->content) {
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
                if (!empty($goals) && is_array($goals)) {
                    $lines[] = "Goals:\n- " . implode("\n- ", array_slice($goals, 0, 5));
                }
                if (!empty($painPoints) && is_array($painPoints)) {
                    $lines[] = "Pain Points:\n- " . implode("\n- ", array_slice($painPoints, 0, 5));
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

                if (!empty($lines)) {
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
                'question' => "PERSONA STAKEHOLDER (HIPOTESIS/SIMULASI - TIDAK SEPENUHNYA BENAR):\n" . $textContext,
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

    /**
     * Menilai kualitas persona menggunakan Scientific Metrics (arXiv:2507.08594 & ResearchGate:339059807).
     * 
     * Metrics:
     * 1. Cognitive Empathy (Pemahaman Pikir): Seberapa baik menjelaskan logika/mental model user?
     * 2. Affective Empathy (Pemahaman Rasa): Seberapa baik menjelaskan emosi/frustrasi user?
     * 3. Non-Technical Clarity (ResearchGate): Apakah bahasa mudah dipahami stakeholder awam?
     * 4. Specificity (Bukan Generik): Apakah detailnya unik dan tidak klise?
     * 5. Consistency (Konsistensi Data): Apakah sesuai dengan data input asli (tidak halusinasi fakta dasar)?
     * 
     * Output: Rating 1-10 (Weighted Average).
     */
    public function evaluatePersonaQuality(array $content, string $originalInput = ''): int
    {
        $jsonContent = json_encode($content, JSON_PRETTY_PRINT);
        
        $prompt = <<<PROMPT
Anda adalah "Persona Quality Auditor" yang menggunakan standar ilmiah dari referensi WAJIB berikut:
1. "On the contributions of non-technical stakeholders..." (Fokus: Bahasa Awam)
2. "LessonsLearnedfromPersonaUsage..." (Fokus: Anti-Stereotip & Negative Scenarios)
3. "Generating Proto-Personas..." (Fokus: Struktur & Logika)
4. "Empathy models..." (Fokus: Cognitive vs Affective Separation)

Tugas: Audit kualitas Proto-Persona berikut dan berikan skor detail berdasarkan metodologi dokumen tersebut.

INPUT DATA ASLI (FACTUAL BASIS):
"{$originalInput}"

KRITERIA PENILAIAN (0-10) BERDASARKAN JURNAL:
1.  **Cognitive Empathy (CE)** [Ref: Empathy Models]:
    Apakah persona menjelaskan *Mental Model* & *Logika Keputusan* user? (Bukan sekedar biodata).
    (0=Dangkal, 10=Sangat Mendalam).
    
2.  **Affective Empathy (AE)** [Ref: Empathy Models]:
    Apakah persona menggali *Emosi, Ketakutan, & Frustrasi*?
    (0=Datar, 10=Sangat Emosional/Manusiawi).
    
3.  **Non-Technical Clarity (NC)** [Ref: Non-Technical Stakeholders]:
    Apakah bahasa mudah dipahami stakeholder BISNIS/AWAM? Bebas dari jargon dev (API, JSON, Backend)?
    (0=Penuh Jargon, 10=Bahasa Domain User).
    
4.  **Specificity & Anti-Stereotype (SP)** [Ref: Lessons Learned]:
    Apakah persona unik dan menghindari stereotip klise? Apakah memuat "Negative Scenarios" (kendala nyata)?
    (0=Generik/Karikatur, 10=Spesifik/Realistis).
    
5.  **Consistency (CS)**: 
    Apakah sesuai dengan data input asli?
    (0=Halusinasi, 10=Akurat).

FORMULA SKOR AKHIR:
Score = (CE * 0.25) + (AE * 0.25) + (NC * 0.20) + (SP * 0.20) + (CS * 0.10)
Hasil akhir dibulatkan ke integer terdekat.

Persona Content (JSON):
{$jsonContent}

OUTPUT FORMAT (JSON Only):
{
  "scores": { "CE": 0, "AE": 0, "NC": 0, "SP": 0, "CS": 0 },
  "reasoning": "Penjelasan singkat...",
  "final_rating_1_to_10": 0 (Scale 1-10, e.g. 8)
}
PROMPT;

        try {
            $response = $this->llm->chat([
                ['role' => 'user', 'content' => $prompt]
            ]);
            
            // Clean markdown
            $clean = str_replace(['```json', '```'], '', $response);
            $clean = trim($clean);

            // 0. If simple number
            if (is_numeric($clean)) {
                 return max(1, min(10, (int) $clean));
            }

            $data = json_decode($clean, true);

            if (json_last_error() === JSON_ERROR_NONE && isset($data['final_rating_1_to_10'])) {
                 return max(1, min(10, (int) $data['final_rating_1_to_10']));
            }
            
            // Fallback parsing if JSON fails
            if (preg_match('/final_rating_1_to_10"?:?\s*(\d+)/', $clean, $matches)) {
                 return max(1, min(10, (int) $matches[1]));
            }

            // Fallback loose regex for just "Rating: 8" or similar
            if (preg_match('/Rating\s*:\s*(\d+)/i', $clean, $matches)) {
                return max(1, min(10, (int) $matches[1]));
            }
            
            return 5; // Default middle score on 1-10 scale
        } catch (\Throwable $e) {
            Log::warning('Failed to rate persona quality', [
                'error' => $e->getMessage()
            ]);
            return 5;
        }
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

        if (!is_array($content)) {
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
        
        if (!empty($scientific)) {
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
        $uniqueTags = array_unique(array_filter($tags, fn($t) => strlen($t) > 3));
        $tagsString = implode(', ', array_slice($uniqueTags, 0, 15)); // Limit to 15 tags

        // Calculate rating automatically
        $rating = 0;
        if ($sourceType === 'learned') {
             // Pass original input context if available? 
             // Currently storePersonaAsRagEntry doesn't accept originalInput. 
             // We'll pass empty string or need to refactor. 
             // For now, let's keep it simple as we can't easily access original input here without changing method signature.
             // But wait, Persona object has 'background_snapshot'.
             $originalInput = $persona->background_snapshot ?? '';
             $rating = $this->evaluatePersonaQuality($content, $originalInput);

             // Filter: Hanya simpan ke RAG jika kualitasnya bagus (>= 7)
             // Sesuai instruksi: RagPersona hanya untuk High Quality Knowledge Base.
             if ($rating < 7) {
                 return null;
             }
        } elseif ($sourceType === 'seeder') {
             $rating = 10; // Trusted source
        }

        return RagPersona::create([
            'domain' => $domainLabel,
            'role' => $roleLabel,
            'tags' => $tagsString,
            'content' => $content, // Eloquent casts to JSON automatically
            'source_type' => $sourceType,
            'rating' => $rating,
        ]);
    }
}
