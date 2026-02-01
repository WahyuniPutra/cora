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
        // Filter hanya ambil yang kualitasnya tinggi (>= 7)
        $all = RagPersona::where('rating', '>=', 7)->get();
        if ($all->isEmpty()) {
            return null;
        }
        $candidates = $all->values()->map(function ($item, $idx) {
            $item->rag_tmp_index = $idx;
            $concat = trim(($item->domain ?? '') . ' ' . ($item->role ?? '') . ' ' . ($item->tags ?? ''));
            $item->question = $concat;
            return $item;
        });
        $scores = $this->semanticScoreCandidates($candidates, $text);
        $best = $candidates->map(function ($item) use ($scores) {
            $idx = $item->rag_tmp_index;
            $item->rag_score = $scores[$idx] ?? 0;
            return $item;
        })->sortByDesc('rag_score')->first();
        return $best ?: null;
    }
    /**
     * Ambil antipola yang paling relevan secara semantik dengan konteks percakapan.
     * Tujuannya memberikan "Warning" spesifik agar agen tidak melakukan kesalahan tersebut.
     */
    public function getSemanticAntipolaExamples(string $query, int $limit = 3): Collection
    {
        $all = Antipola::all();

        // Siapkan kandidat untuk scoring
        $candidates = $all->map(function ($item, $idx) {
            // Clone atau set properti sementara
            $item->rag_tmp_index = $idx;
            // Teks yang akan dinilai relevansinya oleh LLM
            // Kita ingin mencari antipola yang deskripsi/contoh salahnya "mirip" dengan situasi saat ini
            // atau "mirip" dengan apa yang mungkin ditanyakan.
            $item->question = "Kesalahan {$item->code}: {$item->description}. Contoh salah: {$item->bad_example}";
            return $item;
        });

        // Gunakan method scoring yang sudah ada
        $scores = $this->semanticScoreCandidates($candidates, $query);

        // Map skor kembali ke item
        $scored = $candidates->map(function ($item) use ($scores) {
            $idx = $item->rag_tmp_index;
            $item->rag_score = $scores[$idx] ?? 0;
            return $item;
        });

        return $scored
            ->sortByDesc('rag_score')
            ->take($limit)
            ->values();
    }

    /**
     * Ambil contoh pertanyaan BAGUS (Good Examples) yang relevan secara semantik.
     * Sumber: RagKnowledge (self_learned) + Antipola (good_example).
     */
    public function getSemanticGoodExamples(string $query, int $projectId, int $limit = 5): Collection
    {
        // 1. Ambil dari Self Learned (History pertanyaan valid project ini)
        $selfLearned = RagKnowledge::query()
            ->where('project_id', $projectId)
            ->where('source_type', 'self_learned')
            ->latest()
            ->limit(30) // Ambil pool kandidat
            ->get();

        // 2. Ambil dari Antipola Good Examples (Generic best practices)
        $antipolaGood = Antipola::query()
            ->whereNotNull('good_example')
            ->get()
            ->map(function ($a) {
                // Konversi ke struktur mirip RagKnowledge
                return new RagKnowledge([
                    'question' => $a->good_example,
                    'source_type' => 'antipola_good_' . $a->code,
                ]);
            });

        // Gabung kandidat
        $candidates = $selfLearned->concat($antipolaGood);

        // Beri index
        $candidates = $candidates->values()->map(function ($item, $idx) {
            $item->rag_tmp_index = $idx;
            return $item;
        });

        // Scoring
        $scores = $this->semanticScoreCandidates($candidates, $query);

        // Assign score
        $scored = $candidates->map(function ($item) use ($scores) {
            $idx = $item->rag_tmp_index;
            $item->rag_score = $scores[$idx] ?? 0;
            return $item;
        });

        return $scored
            ->sortByDesc('rag_score')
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

        // ========== 2. Pecah query jadi keyword sederhana ==========
        $keywords = collect(preg_split('/\s+/u', mb_strtolower($query, 'UTF-8')))
            ->filter(fn($w) => mb_strlen($w) > 3)
            ->take(10)
            ->values();

        // ========== 3. Ambil kandidat pengetahuan dari rag_knowledge ==========
        $baseQuery = RagKnowledge::query()
            ->where(function ($q) use ($projectId) {
                $q->whereNull('project_id')
                    ->orWhere('project_id', $projectId);
            });

        if ($keywords->isNotEmpty()) {
            $baseQuery->where(function ($q) use ($keywords) {
                foreach ($keywords as $word) {
                    $q->orWhere('question', 'LIKE', '%' . $word . '%');
                }
            });
        }

        $candidates = $baseQuery
            ->latest()
            ->limit(50)
            ->get();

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
                $mixed = $result['mixed'] ?? '';
                $bullets = isset($result['bullets']) && is_array($result['bullets']) 
                    ? implode("\n- ", $result['bullets']) 
                    : ($result['bullets'] ?? '');
                
                $textContext = "Ringkasan:\n{$mixed}\n\nDetail:\n{$narrative}\n\nPoin Penting:\n- {$bullets}";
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

            // masukkan di depan kumpulan kandidat
            $candidates->prepend($personaChunk);
        }

        // beri index sementara untuk keperluan semantic scoring
        $candidates = $candidates->values()->each(function ($item, $idx) {
            $item->rag_tmp_index = $idx;
        });

        // ========== 5. Reranking heuristik + semantic ==========
        $semanticScores = $this->semanticScoreCandidates($candidates, $query);

        $scored = $candidates->map(function ($item) use ($projectId, $keywords, $semanticScores) {
            $score = 0;

            // Persona → score tinggi supaya selalu ikut
            if ($item->source_type === 'persona') {
                $score += 100;
            }

            // project spesifik dapat skor lebih tinggi
            if ($item->project_id === $projectId) {
                $score += 10;
            } elseif (is_null($item->project_id)) {
                $score += 5; // pengetahuan global
            }

            // Source type lain
            if ($item->source_type === 'self_learned' || $item->source_type === 'admin_seed') {
                $score += 5;
            }

            // Kecocokan keyword
            $text = mb_strtolower($item->question ?? '', 'UTF-8');
            foreach ($keywords as $word) {
                if (str_contains($text, $word)) {
                    $score += 2;
                }
            }

            // Recency bonus kecil
            if ($item->created_at) {
                $ageInDays = now()->diffInDays($item->created_at);
                $score += max(0, 5 - (int) ($ageInDays / 30));
            }

            // Semantic similarity score (0–100) dari LLM
            $idx = $item->rag_tmp_index ?? null;
            if ($idx !== null && isset($semanticScores[$idx])) {
                $score += (int) $semanticScores[$idx];
            }

            $item->rag_score = $score;

            return $item;
        });

        return $scored
            ->sortByDesc('rag_score')
            ->take($limit)
            ->values();
    }

    /**
     * Beri skor semantic (0–100) untuk kandidat RAG terhadap query menggunakan LLM.
     * Menggunakan daftar kandidat yang sudah dibatasi dan diberi rag_tmp_index.
     */
    protected function semanticScoreCandidates(Collection $candidates, string $query): array
    {
        if ($candidates->isEmpty()) {
            return [];
        }

        // Batasi jumlah yang dinilai LLM untuk efisiensi
        $limited = $candidates->take(15)->values();

        $itemsText = $limited->map(function ($item) {
            $idx = $item->rag_tmp_index ?? null;
            if ($idx === null) {
                return null;
            }

            $text = $item->question ?? '';
            $preview = mb_substr($text, 0, 200);

            return "#{$idx}: {$preview}";
        })->filter()->implode("\n");

        if ($itemsText === '') {
            return [];
        }

        $systemPrompt = <<<SYS
Anda adalah model yang menilai kesesuaian konteks terhadap sebuah query wawancara kebutuhan perangkat lunak.
Berikan skor 0 sampai 100 untuk setiap item, di mana 0 = tidak relevan, 100 = sangat relevan.
Kembalikan hasil dalam format JSON valid tanpa teks lain, dengan struktur:
{"scores": {"0": 80, "3": 65, "...": 50}}
SYS;

        $userPrompt = <<<USER
Query:
{$query}

Daftar kandidat konteks:
{$itemsText}

Untuk setiap nomor (#index), berikan skor relevansi semantic terhadap query.
USER;

        try {
            $response = $this->llm->chat([
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => $userPrompt],
            ]);

            // Bersihkan markdown formatting ```json ... ``` jika ada
            $cleaned = preg_replace('/^```json\s*|\s*```$/', '', trim((string) $response));
            $cleaned = trim($cleaned);

            $data = json_decode($cleaned, true, 512, JSON_THROW_ON_ERROR);
            $scores = $data['scores'] ?? [];

            // Normalisasi: pastikan hanya integer 0–100
            $clean = [];
            foreach ($scores as $key => $val) {
                $i = (int) $val;
                if ($i < 0) {
                    $i = 0;
                } elseif ($i > 100) {
                    $i = 100;
                }
                $clean[(int) $key] = $i;
            }

            return $clean;
        } catch (\Throwable $e) {
            Log::warning('Semantic RAG scoring failed', [
                'error' => $e->getMessage(),
            ]);

            return [];
        }
    }

    /**
     * Simpan pertanyaan yang sudah lolos validasi ke RAG.
     */
    public function storeQuestionFromMessage(
        Message $message,
        string $sourceType = 'self_learned'
    ): RagKnowledge {
        return RagKnowledge::create([
            'project_id' => $message->session->project_id ?? null,
            'question' => $message->content,
            'source_type' => $sourceType,
            'is_valid' => true,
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
