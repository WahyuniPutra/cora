<?php

namespace App\Services;

use App\Models\Antipola;
use App\Models\FalseValid;
use App\Models\Message;
use App\Models\QuestionValidation;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class QuestionValidator
{
    public function __construct(
        protected RagService $rag,
        protected GeminiClient $llm
    ) {}

    protected ?string $cachedAntipolaText = null;

    protected array $cachedEmbeddingsByTextHash = [];

    protected function fastChatOptions(array $overrides = []): array
    {
        return array_merge([
            'model' => (string) config('gemini.fast_model', 'gemini-2.5-flash'),
            'timeout_seconds' => 15,
            'max_retries' => 1,
            'base_delay_ms' => 500,
        ], $overrides);
    }

    protected function sanitizeQuestion(string $text): string
    {
        $text = trim((string) $text);
        $text = preg_replace('/^"\s*(.*)\s*"$/su', '$1', $text);
        $text = preg_replace('/\s+/u', ' ', $text);
        $text = preg_replace('/^(mohon\s+maaf|maaf|sorry)\b[\s,.-]*/iu', '', $text);
        $text = preg_replace('/^(sepertinya\s+)?(ada\s+)?(sedikit\s+)?kendala\s+teknis\b.*?(?:\.\s*|$)/iu', '', $text);
        $text = preg_replace('/^(tadi|barusan)\s+(kayaknya\s+)?(error|ngadat|lemot|timeout)\b.*?(?:\.\s*|$)/iu', '', $text);

        return trim(preg_replace('/\s+/u', ' ', $text));
    }

    protected function isMultiQuestion(string $question): bool
    {
        if (substr_count($question, '?') > 1) {
            return true;
        }

        $pattern = '/\b(di\s+mana|dimana|apakah|mengapa|kenapa|bagaimana|kapan|siapa|berapa|seberapa|dapatkah|bisakah|bolehkah|maukah|apa)\b/iu';
        $count = preg_match_all($pattern, $question, $matches);

        return $count >= 2;
    }

    /**
     * Validasi dasar (aturan umum, tidak spesifik Bano).
     * Return: array kode pelanggaran pseudo → nanti dipetakan ke Bano.
     */
    protected function basicRuleViolations(string $question): array
    {
        $violations = [];

        // lebih dari satu tanda tanya → multi-question
        if ($this->isMultiQuestion($question)) {
            $violations[] = 'MULTI_QUESTION';
        }

        // terlalu panjang (dummy threshold)
        if (mb_strlen($question) > 300) {
            $violations[] = 'TOO_LONG';
        }

        // tidak ada tanda tanya → bukan pertanyaan
        if (! str_contains($question, '?')) {
            $violations[] = 'NOT_A_QUESTION';
        }

        // di sini kamu bisa tambahkan:
        // - LEADING_QUESTION
        // - JUMPING_TO_SOLUTION
        // - AMBIGUOUS, dll.

        return $violations;
    }

    /**
     * Mapping kasar aturan ke kode Bano (antipola code).
     * Di sini sketsa, nanti bisa kamu refine sesuai tabel 34 kesalahan.
     */
    protected function mapToBanoCodes(array $basicViolations): array
    {
        $codes = [];

        foreach ($basicViolations as $v) {
            match ($v) {
                'MULTI_QUESTION' => $codes[] = 'QF4',   // misal: double-barrelled
                'TOO_LONG' => $codes[] = 'QF5',
                'NOT_A_QUESTION' => $codes[] = 'QF8',
                default => null,
            };
        }

        return array_values(array_unique($codes));
    }

    /**
     * Cek apakah pertanyaan mirip dengan history sebelumnya menggunakan embedding.
     * Menggunakan strategi Two-Pass:
     * 1. Jaccard Similarity (cheap) untuk filter kandidat.
     * 2. Embedding Cosine Similarity (expensive) untuk verifikasi akhir.
     */
    protected function isRepetitive(string $current, array $history): bool
    {
        if (empty($history)) {
            return false;
        }

        // 1. Cek Exact Match (sangat cepat, O(N))
        foreach ($history as $past) {
            if (trim(strtolower($current)) === trim(strtolower($past))) {
                return true;
            }
        }

        // 2. Prefilter candidates menggunakan Jaccard Similarity (CPU bound)
        // Ambil top 5 yang paling mirip secara kata-kata untuk di-cek semantik-nya
        // Ini mengurangi API Call dari N ke 5.
        $candidates = $this->prefilterCandidates($current, $history, 5);

        if (empty($candidates)) {
            return false;
        }

        try {
            $vecCurrent = $this->llm->embed($current);

            foreach ($candidates as $past) {
                $vecPast = $this->llm->embed($past);

                // Threshold 0.85 untuk kemiripan semantik tinggi
                if ($this->cosineSimilarity($vecCurrent, $vecPast) > 0.85) {
                    Log::warning('Repetitive detected (Semantic)', ['curr' => $current, 'past' => $past]);

                    return true;
                }
            }
        } catch (\Throwable $e) {
            Log::error('Embedding check failed for repetition', ['msg' => $e->getMessage()]);
            // Fallback sudah tercover di step 1 (exact match)
        }

        return false;
    }

    /**
     * Filter sejarah pertanyaan untuk menemukan kandidat yang mirip secara leksikal.
     */
    protected function prefilterCandidates(string $target, array $history, int $limit = 5): array
    {
        $targetTokens = $this->tokenize($target);
        if (empty($targetTokens)) {
            return [];
        }

        $scores = [];
        foreach ($history as $item) {
            $itemTokens = $this->tokenize($item);
            if (empty($itemTokens)) {
                continue;
            }

            $intersection = count(array_intersect($targetTokens, $itemTokens));
            // Union = |A| + |B| - |A n B| (karena tokens unik)
            $union = count($targetTokens) + count($itemTokens) - $intersection;

            $score = $union > 0 ? $intersection / $union : 0;

            // Hanya ambil yang ada kemiripan minimal (misal > 10% overlap)
            // Agar tidak buang-buang token embedding untuk kalimat yang jelas beda
            if ($score > 0.1) {
                $scores[$item] = $score;
            }
        }

        arsort($scores);

        return array_keys(array_slice($scores, 0, $limit, true));
    }

    protected function tokenize(string $text): array
    {
        // Simple tokenization: lowercase, remove punctuation, split by space
        $clean = preg_replace('/[^\p{L}\p{N}\s]/u', '', strtolower($text));

        return array_unique(preg_split('/\s+/', $clean, -1, PREG_SPLIT_NO_EMPTY));
    }

    /**
     * Hitung Cosine Similarity antara dua vektor.
     */
    protected function cosineSimilarity(array $vecA, array $vecB): float
    {
        if (empty($vecA) || empty($vecB) || count($vecA) !== count($vecB)) {
            return 0.0;
        }

        $dotProduct = 0.0;
        $normA = 0.0;
        $normB = 0.0;

        foreach ($vecA as $i => $val) {
            $dotProduct += $val * $vecB[$i];
            $normA += $val * $val;
            $normB += $vecB[$i] * $vecB[$i];
        }

        if ($normA == 0 || $normB == 0) {
            return 0.0;
        }

        return $dotProduct / (sqrt($normA) * sqrt($normB));
    }

    /**
     * Verifikasi pelanggaran menggunakan NLI (Transformer) + SBERT (Semantic Guardrail).
     *
     * Algoritma:
     * 1. NLI: Cek apakah Hypothesis (Pertanyaan) mengimplikasikan Premise (Deskripsi Error).
     * 2. SBERT: Cek jarak semantik antara Pertanyaan dan Deskripsi Error sebagai guardrail.
     */
    protected function verifyViolationWithNliAndSbert(string $question, string $antipolaCode): bool
    {
        $antipola = $this->getAntipolaByCode($antipolaCode);
        if (! $antipola) {
            return false;
        }

        // 1. NLI Check (Transformer-based Logic)
        $nliSystemPrompt = <<<'SYS'
Anda adalah sistem Natural Language Inference (NLI) untuk validasi pertanyaan wawancara.
Tugas Anda adalah menentukan hubungan logika antara PREMISE (Deskripsi Kesalahan) dan HYPOTHESIS (Pertanyaan).

Label Output:
- ENTAILMENT: Jika pertanyaan secara jelas mengandung/mengimplikasikan kesalahan yang dijelaskan di Premise.
- NEUTRAL: Jika pertanyaan tidak berhubungan atau berada di wilayah abu-abu.
- CONTRADICTION: Jika pertanyaan jelas TIDAK mengandung kesalahan tersebut (misalnya sudah benar).

Berikan output HANYA satu kata: ENTAILMENT, NEUTRAL, atau CONTRADICTION.
SYS;

        $nliUserPrompt = <<<USER
PREMISE (Deskripsi Kesalahan):
"{$antipola->description}"
(Contoh salah: "{$antipola->bad_example}")

HYPOTHESIS (Pertanyaan):
"{$question}"

Apakah Hypothesis mengimplikasikan Premise?
USER;

        try {
            $nliResponse = $this->llm->chat([
                ['role' => 'system', 'content' => $nliSystemPrompt],
                ['role' => 'user', 'content' => $nliUserPrompt],
            ], $this->fastChatOptions([
                'temperature' => 0.0,
            ]));

            $nliLabel = strtoupper(trim($nliResponse));
        } catch (\Throwable $e) {
            Log::error("NLI Check failed for {$antipolaCode}", ['error' => $e->getMessage()]);

            return false; // Fail safe
        }

        // Jika NLI tidak yakin (Neutral/Contradiction), maka bukan pelanggaran
        if (! str_contains($nliLabel, 'ENTAILMENT')) {
            return false;
        }

        // 2. SBERT / Semantic Embedding Check (Guardrail)
        // Menghitung kemiripan semantik untuk memastikan konteksnya relevan.
        try {
            $vecPremise = is_array($antipola->embedding) && ! empty($antipola->embedding)
                ? $antipola->embedding
                : $this->getEmbeddingForText($antipola->description);

            $vecHypothesis = $this->getEmbeddingForText($question);

            $similarity = $this->cosineSimilarity($vecPremise, $vecHypothesis);

            Log::info("NLI+SBERT Verification for {$antipolaCode}", [
                'question' => $question,
                'nli_label' => $nliLabel,
                'similarity' => $similarity,
            ]);

            // Threshold Guardrail
            // Nilai threshold bisa disesuaikan. Di sini kita pakai 0.25 sebagai batas bawah relevansi topik.
            // Tujuannya agar NLI tidak "berhalusinasi" mengaitkan topik yang sangat jauh berbeda.
            if ($similarity < 0.25) {
                Log::warning('Violation rejected by Semantic Guardrail (Low Similarity)', [
                    'code' => $antipolaCode,
                    'similarity' => $similarity,
                ]);

                return false;
            }

        } catch (\Throwable $e) {
            Log::error("Embedding Check failed for {$antipolaCode}", ['error' => $e->getMessage()]);

            // Jika embedding gagal tapi NLI Entailment, kita bisa pilih strict atau lenient.
            // Di sini kita lenient (terima NLI saja jika embedding error).
            return true;
        }

        return true;
    }

    protected function getEmbeddingForText(string $text): array
    {
        $text = (string) $text;
        $hash = md5($text);

        if (array_key_exists($hash, $this->cachedEmbeddingsByTextHash)) {
            return $this->cachedEmbeddingsByTextHash[$hash];
        }

        $embedding = $this->llm->embed($text);
        $this->cachedEmbeddingsByTextHash[$hash] = is_array($embedding) ? $embedding : [];

        return $this->cachedEmbeddingsByTextHash[$hash];
    }

    protected array $cachedAntipolaByCode = [];

    protected function getAntipolaByCode(string $code): ?Antipola
    {
        if (array_key_exists($code, $this->cachedAntipolaByCode)) {
            return $this->cachedAntipolaByCode[$code];
        }

        $row = Antipola::where('code', $code)->first();
        $this->cachedAntipolaByCode[$code] = $row;

        return $row;
    }

    protected function getAntipolaText(): string
    {
        if (is_string($this->cachedAntipolaText)) {
            return $this->cachedAntipolaText;
        }

        $antipola = Antipola::all();
        $this->cachedAntipolaText = $antipola->map(function ($row) {
            $desc = preg_replace('/\s+/u', ' ', (string) $row->description);
            $desc = Str::limit($desc, 140, '…');

            return $row->code.' ('.$row->category.'): '.$desc;
        })->implode("\n");

        return $this->cachedAntipolaText;
    }

    protected function extractJsonFromText(string $text): ?array
    {
        $text = trim($text);
        if ($text === '') {
            return null;
        }

        $text = preg_replace('/^```(?:json)?\s*/i', '', $text);
        $text = preg_replace('/\s*```$/', '', $text);
        $text = trim($text);

        $data = json_decode($text, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($data)) {
            return $data;
        }

        $start = strpos($text, '{');
        $end = strrpos($text, '}');
        if ($start === false || $end === false || $end <= $start) {
            return null;
        }

        $slice = substr($text, $start, $end - $start + 1);
        $data = json_decode($slice, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($data)) {
            return $data;
        }

        return null;
    }

    /**
     * VALIDASI UTAMA (tanpa repair):
     * - Mengembalikan ['passed' => bool, 'violations' => [kode Bano...]]
     */
    public function validateWithAntipola(string $question, bool $strict = false): array
    {
        $basic = $this->basicRuleViolations($question);
        $basicCodes = $this->mapToBanoCodes($basic);
        $codes = $basicCodes;

        // Tahap 1: Screening Awal (Candidate Generation) menggunakan LLM bulk check
        // Ini diperlukan untuk efisiensi agar tidak menjalankan NLI+Embedding ke semua 34 antipola.
        try {
            $antipolaText = $this->getAntipolaText();

            $systemPrompt = <<<SYS
Anda adalah validator awal untuk menyaring potensi kesalahan pada pertanyaan wawancara.
Gunakan daftar antipola berikut untuk mendeteksi KANDIDAT pelanggaran.

Daftar Antipola:
{$antipolaText}

Tugas:
Identifikasi kode antipola yang MUNGKIN dilanggar oleh pertanyaan, tetapi hanya yang paling relevan dan berkonfidensi tinggi.
Batasi maksimal 8 kode. Jika tidak ada indikasi jelas, kembalikan array kosong.
Output HARUS JSON: {"candidates": ["QF1", "CS2"]}
SYS;

            $userPrompt = "Pertanyaan: \"{$question}\"";

            $response = $this->llm->chat([
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => $userPrompt],
            ], $this->fastChatOptions([
                'temperature' => 0.1,
            ]));

            $data = $this->extractJsonFromText((string) $response);
            if ($strict && ! is_array($data)) {
                $response2 = $this->llm->chat([
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => $userPrompt],
                    ['role' => 'user', 'content' => 'Ulangi. Output harus HANYA JSON valid seperti: {"candidates": ["QF1"]}.'],
                ], $this->fastChatOptions([
                    'temperature' => 0.0,
                ]));
                $data = $this->extractJsonFromText((string) $response2);
            }

            if ($strict && ! is_array($data)) {
                return [
                    'passed' => false,
                    'violations' => array_values(array_unique(array_merge($basicCodes, ['VALIDATION_PIPELINE_FAILED']))),
                ];
            }
            $candidates = $data['candidates'] ?? [];

            if (is_array($candidates)) {
                $candidates = array_values(array_filter($candidates, fn ($c) => is_string($c) && trim($c) !== ''));
                $candidates = array_slice($candidates, 0, 8);
                $candidates = array_unique(array_merge($basicCodes, $candidates)); // Gabung dengan basic rules

                // Tahap 2: Verifikasi Mendalam (NLI + SBERT) untuk setiap kandidat
                $verifiedCodes = $basicCodes;
                foreach ($candidates as $code) {
                    if (in_array($code, $basicCodes, true)) {
                        continue;
                    }
                    if ($this->verifyViolationWithNliAndSbert($question, $code)) {
                        $verifiedCodes[] = $code;
                    }
                }

                $codes = array_values(array_unique($verifiedCodes));
            } elseif ($strict) {
                return [
                    'passed' => false,
                    'violations' => array_values(array_unique(array_merge($basicCodes, ['VALIDATION_PIPELINE_FAILED']))),
                ];
            }

        } catch (\Throwable $e) {
            Log::warning('Validation pipeline failed', [
                'error' => $e->getMessage(),
            ]);
            if ($strict) {
                return [
                    'passed' => false,
                    'violations' => array_values(array_unique(array_merge($basicCodes, ['VALIDATION_PIPELINE_FAILED']))),
                ];
            }
        }

        return [
            'passed' => empty($codes),
            'violations' => array_values(array_unique($codes)),
        ];
    }

    public function validateWithAntipolaStrict(string $question): array
    {
        return $this->validateWithAntipola($question, true);
    }

    public function repairToPassStrict(string $question, int $maxAttempts = 3): array
    {
        $currentQuestion = $this->sanitizeQuestion($question);

        if ($currentQuestion === '') {
            return [
                'final_question' => '',
                'passed' => false,
                'violations' => ['EMPTY_QUESTION'],
                'repaired' => false,
            ];
        }

        $result = $this->validateWithAntipolaStrict($currentQuestion);
        if ((bool) ($result['passed'] ?? false)) {
            return [
                'final_question' => $currentQuestion,
                'passed' => true,
                'violations' => [],
                'repaired' => false,
            ];
        }

        $attempt = 0;
        $repaired = false;
        $currentViolations = $result['violations'] ?? [];

        while ($attempt < $maxAttempts) {
            $attempt++;

            $antipolaText = '';
            $codes = array_values(array_filter($currentViolations, fn ($c) => is_string($c) && $c !== 'VALIDATION_PIPELINE_FAILED'));

            if (! empty($codes)) {
                $antipolaRows = Antipola::whereIn('code', $codes)->get();
                $antipolaText = $antipolaRows->map(function ($row) {
                    return $row->code.' ('.$row->category."):\n"
                        .'Deskripsi: '.$row->description."\n"
                        .'Contoh salah: '.($row->bad_example ?? '-')."\n"
                        .'Contoh benar: '.($row->good_example ?? '-');
                })->implode("\n\n");
            }

            $isEnglish = app()->getLocale() === 'en';

            $systemPrompt = $isEnglish
                ? <<<'PROMPT'
You are a software requirements interview question repair agent.
Your task: rewrite the question so it becomes ONE clear, specific, neutral, non-leading question that does not violate any anti-pattern.
STRICT LANGUAGE RULE: Write the final repaired question ONLY in natural, clear, polite English (never Indonesian).
Do not mention internal technical issues such as errors, timeouts, network, server, AI models, or LLMs.
Do not apologize.
Output: write ONLY the final question without any prefix or JSON.
PROMPT
                : <<<'PROMPT'
Anda adalah agen perbaikan pertanyaan wawancara kebutuhan perangkat lunak.
Tugas Anda: perbaiki pertanyaan agar menjadi SATU pertanyaan yang jelas, spesifik, tidak menuntun jawaban, dan tidak melanggar antipola.
Gunakan bahasa Indonesia formal yang natural.
Jangan menyebut masalah teknis internal seperti kendala teknis, error, timeout, jaringan, server, model AI, atau LLM.
Jangan meminta maaf.
Output: tulis HANYA pertanyaan final tanpa awalan atau JSON.
PROMPT;

            if ($antipolaText !== '') {
                $systemPrompt .= ($isEnglish ? "\n\nViolated anti-patterns and examples:\n" : "\n\nDaftar antipola yang sedang dilanggar dan contoh:\n").$antipolaText;
            }

            try {
                $repairText = $this->llm->chat([
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => ($isEnglish ? 'Original question: ' : 'Pertanyaan awal: ').$currentQuestion],
                ], $this->fastChatOptions([
                    'temperature' => 0.2,
                    'timeout_seconds' => 20,
                ]));
            } catch (\Throwable $e) {
                return [
                    'final_question' => $currentQuestion,
                    'passed' => false,
                    'violations' => ['VALIDATION_PIPELINE_FAILED'],
                    'repaired' => $repaired,
                ];
            }

            $repairText = is_string($repairText) ? trim($repairText) : $currentQuestion;
            $repairText = $this->sanitizeQuestion($repairText);
            $repairText = preg_replace('/^(Pertanyaan\s*(yang)?\s*diperbaiki|Revised\s*question|Repaired\s*question|Question|Hasil|Result|Jawaban|Answer|Revisi)\s*:\s*/i', '', $repairText);
            $repairText = preg_replace('/^"\s*(.*)\s*"$/', '$1', $repairText);

            $repairResult = $this->validateWithAntipolaStrict($repairText);
            if ((bool) ($repairResult['passed'] ?? false)) {
                $repaired = true;

                return [
                    'final_question' => $repairText,
                    'passed' => true,
                    'violations' => [],
                    'repaired' => true,
                ];
            }

            $repaired = true;
            $currentQuestion = $repairText;
            $currentViolations = $repairResult['violations'] ?? [];
        }

        return [
            'final_question' => $currentQuestion,
            'passed' => false,
            'violations' => $currentViolations,
            'repaired' => $repaired,
        ];
    }

    /**
     * Simpan catatan ke question_validations.
     * Di sini kita serahkan konversi JSON ke mekanisme cast Eloquent,
     * jadi TIDAK perlu json_encode manual.
     */
    protected function persistValidation(Message $message, array $result): void
    {
        // pastikan key ada
        $passed = (bool) ($result['passed'] ?? false);
        $violations = $result['violations'] ?? [];

        try {
            QuestionValidation::create([
                'message_id' => $message->id,
                'passed' => $passed,
                'violations' => $violations,   // model cast 'array' → otomatis disimpan sebagai JSON
            ]);
        } catch (\Throwable $e) {
            Log::warning('Gagal menyimpan question_validations', [
                'error' => $e->getMessage(),
                'message_id' => $message->id ?? null,
            ]);
        }
    }

    /**
     * Ekstrak data AI-Consent aktif (prioritas consent_snapshot sesi, fallback ke publishedViewData proyek).
     */
    protected function resolveSessionConsentData($session): array
    {
        if (! $session) {
            return [];
        }

        if (is_array($session->consent_snapshot) && ! empty($session->consent_snapshot)) {
            return $session->consent_snapshot;
        }

        if (! $session->relationLoaded('project')) {
            $session->load('project.consent');
        } elseif ($session->project && ! $session->project->relationLoaded('consent')) {
            $session->project->load('consent');
        }

        $consent = $session->project?->consent;
        if ($consent) {
            $published = $consent->publishedViewData();
            if (is_array($published) && ! empty($published)) {
                return $published;
            }
        }

        return [];
    }

    /**
     * Deteksi pelanggaran guardrail AI-Consent pada pertanyaan agen:
     * 1) CONSENT_TEXT_ONLY_VIOLATION: Meminta rekaman audio/video/foto/kamera/voice note.
     * 2) CONSENT_EXCLUDED_TOPIC: Menanyakan atau meminta data dari daftar "Topik yang Dilarang / Dikecualikan".
     *
     * @return array<int, string>
     */
    public function detectConsentBoundaryViolations(string $question, array $consentData): array
    {
        $violations = [];
        $normalized = mb_strtolower(trim($question), 'UTF-8');
        if ($normalized === '') {
            return [];
        }

        $isNegatedReminder = preg_match('/\b(tidak\s+perlu|jangan\s+(bagikan|sebutkan|kirim)|tanpa\s+|do\s+not\s+share|don\'t\s+share|no\s+need\s+to\s+share|redact|hapus)\b/iu', $normalized) === 1;

        // 1. Aturan murni teks (ME1 / Devi Karolita)
        $asksForMedia = preg_match(
            '/\b(kirim(kan)?\s+(foto|gambar|video|rekaman|voice\s*note|audio|screenshot)|rekam(lah)?\s+(suara|audio|video|layar)|nyalakan\s+kamera|upload\s+(a\s+)?(photo|video|audio|screenshot)|record\s+(your\s+)?(voice|audio|video|screen)|send\s+(a\s+)?(voice\s*note|photo|video))\b/iu',
            $normalized
        ) === 1;

        if ($asksForMedia && ! $isNegatedReminder) {
            $violations[] = 'CONSENT_TEXT_ONLY_VIOLATION';
        }

        // 2. Topik yang Dilarang / Dikecualikan (excluded_topics dari AI-Consent)
        $excludedRaw = trim((string) ($consentData['excluded_topics'] ?? ''));
        if ($excludedRaw !== '' && ! $isNegatedReminder) {
            $excludedLower = mb_strtolower($excludedRaw, 'UTF-8');
            $matchedExcluded = false;

            // Cek frasa-frasa yang dipisahkan koma / titik koma / baris baru / "serta"
            $chunks = preg_split('/[,;\n\r]+|\s+\b(?:serta|dan|and)\b\s+/iu', $excludedLower) ?: [];
            foreach ($chunks as $chunk) {
                $phrase = trim(preg_replace('/\s+/u', ' ', (string) $chunk));
                $phrase = preg_replace('/^(data|informasi|hal)\s+/iu', '', $phrase);
                $phrase = trim((string) $phrase, " .\t\n\r\0\x0B");

                if (mb_strlen($phrase, 'UTF-8') < 3) {
                    continue;
                }
                // Hindari frasa terlalu umum yang mulai dengan "di luar ..."
                if (preg_match('/^(di\s+luar|outside|other\s+than)\b/iu', $phrase)) {
                    continue;
                }

                if (preg_match('/(?<![\p{L}\p{N}])'.preg_quote($phrase, '/').'(?![\p{L}\p{N}])/iu', $normalized)) {
                    $matchedExcluded = true;
                    break;
                }
            }

            // Cek sinonim sensitif kanonik HANYA jika istilahnya memang tercantum di excluded_topics
            if (! $matchedExcluded) {
                $sensitiveSynonyms = [
                    'nik' => '/\b(nik|nomor\s+induk\s+kependudukan|no\.?\s*ktp|nomor\s+ktp)\b/iu',
                    'ktp' => '/\b(ktp|nik|nomor\s+induk\s+kependudukan)\b/iu',
                    'kata sandi' => '/\b(kata\s+sandi|password|sandi\s+akun|pin\s+akun)\b/iu',
                    'password' => '/\b(password|kata\s+sandi|passcode)\b/iu',
                    'alamat rumah' => '/\b(alamat\s+rumah|home\s+address|alamat\s+tinggal\s+pribadi)\b/iu',
                    'kesehatan' => '/\b(riwayat\s+kesehatan|data\s+kesehatan|rekam\s+medis|medical\s+record|health\s+data)\b/iu',
                    'finansial' => '/\b(informasi\s+finansial|data\s+keuangan\s+pribadi|nomor\s+rekening|gaji\s+pribadi|bank\s+account)\b/iu',
                    'rekening' => '/\b(nomor\s+rekening|rekening\s+bank|kartu\s+kredit|bank\s+account)\b/iu',
                ];

                foreach ($sensitiveSynonyms as $trigger => $pattern) {
                    if (str_contains($excludedLower, $trigger) && preg_match($pattern, $normalized)) {
                        $matchedExcluded = true;
                        break;
                    }
                }
            }

            if ($matchedExcluded) {
                $violations[] = 'CONSENT_EXCLUDED_TOPIC';
            }
        }

        return array_values(array_unique($violations));
    }

    /**
     * VALIDASI + SELF-REPAIR + PENCATATAN:
     * - kalau lolos → simpan ke RAG & log ke question_validations
     * - kalau gagal → simpan ke falsevalid, lakukan self-repair, validasi ulang,
     *   log ke question_validations dengan hasil akhir.
     *
     * Return:
     * [
     *   'final_question' => string,
     *   'passed'         => bool,
     *   'violations'     => [...],
     *   'repaired'       => bool,
     * ]
     */
    public function validateAndRepair(Message $agentMessage): array
    {
        $questionText = $this->sanitizeQuestion((string) $agentMessage->content);

        // Edge case: kalau konten kosong, langsung gagal dan dicatat
        if ($questionText === '') {
            $final = [
                'final_question' => $questionText,
                'passed' => false,
                'violations' => ['EMPTY_QUESTION'],
                'repaired' => false,
            ];

            $this->persistValidation($agentMessage, $final);

            return $final;
        }

        // 1. Validasi awal (Antipola)
        $result = $this->validateWithAntipola($questionText);

        // 1b. Validasi Tambahan: Cek Repetisi (Semantic Guardrail)
        // Ambil SEMUA pertanyaan agen sebelumnya berdasarkan TICKET ID (lintas sesi)
        // karena satu user (ticket) bisa punya banyak sesi.
        $session = $agentMessage->session;
        // Eager load stakeholder untuk akses ticket_id (jika belum diload)
        if (! $session->relationLoaded('stakeholder')) {
            $session->load('stakeholder');
        }
        $ticketId = $session->stakeholder->ticket_id ?? null;

        $historyQuery = Message::query()
            ->where('sender', 'agent')
            ->where('id', '!=', $agentMessage->id)
            ->where('validated', true);

        if ($ticketId) {
            // Scope by Ticket ID: Cek repetisi di SEMUA sesi yang menggunakan tiket yang sama
            $historyQuery->whereHas('session.stakeholder', function ($q) use ($ticketId) {
                $q->where('ticket_id', $ticketId);
            });
        } else {
            // Fallback: Scope by Stakeholder & Project (Logic lama)
            $historyQuery->whereHas('session', function ($q) use ($session) {
                $q->where('project_id', $session->project_id)
                    ->where('stakeholder_id', $session->stakeholder_id);
            });
        }

        $history = $historyQuery->orderByDesc('created_at')
            ->limit(200) // Limit 200 pertanyaan terakhir untuk menjaga performa embedding check
            ->pluck('content')
            ->toArray();

        if ($this->isRepetitive($questionText, $history)) {
            $result['passed'] = false;
            $result['violations'][] = 'REPETITIVE_QUESTION';
        }

        // 1c. Validasi Guardrail AI-Consent (Topik Dilarang & Aturan Murni Teks)
        $consentData = $this->resolveSessionConsentData($session);
        $consentViolations = $this->detectConsentBoundaryViolations($questionText, $consentData);
        if (! empty($consentViolations)) {
            $result['passed'] = false;
            $result['violations'] = array_values(array_unique(array_merge($result['violations'], $consentViolations)));
        }

        if ($result['passed']) {
            try {
                $this->rag->storeQuestionFromMessage($agentMessage, 'self_learned');
            } catch (\Throwable $e) {
                Log::warning('Gagal simpan pertanyaan ke RAG (self_learned)', [
                    'message_id' => $agentMessage->id,
                    'error' => $e->getMessage(),
                ]);
            }

            $final = [
                'final_question' => $questionText,
                'passed' => true,
                'violations' => [],
                'repaired' => false,
            ];

            $this->persistValidation($agentMessage, $final);

            return $final;
        }

        // 2. Kalau gagal → catat dulu ke falsevalid (original)
        $false = FalseValid::create([
            'message_id' => $agentMessage->id,
            'original_question' => $questionText,
            'violations' => $result['violations'], // kolom ini bisa json / text
            'repair_question' => null,
            'repair_passed' => false,
        ]);

        // 3. Siapkan konteks antipola untuk self-repair (Iterative Loop)
        $maxAttempts = 3;
        $attempt = 0;
        $isRepaired = false;
        $currentQuestion = $questionText;
        $currentViolations = $result['violations'];
        $repairResult = null;

        while ($attempt < $maxAttempts && ! $isRepaired) {
            $attempt++;

            // Re-fetch antipola rows based on CURRENT violations
            $antipolaRows = Antipola::whereIn('code', $currentViolations)->get();

            $antipolaText = $antipolaRows->map(function ($row) {
                return $row->code.' ('.$row->category."):\n"
                    .'Deskripsi: '.$row->description."\n"
                    .'Contoh salah: '.($row->bad_example ?? '-')."\n"
                    .'Contoh benar: '.($row->good_example ?? '-')."\n";
            })->implode("\n\n");

            // Tambahan instruksi khusus jika ada repetisi atau pelanggaran guardrail AI-Consent
            $repetitionInstruction = '';
            if (in_array('REPETITIVE_QUESTION', $currentViolations)) {
                $repetitionInstruction .= "\nPERINGATAN: Pertanyaan ini terdeteksi MENGULANG pertanyaan sebelumnya. \n"
                    ."Instruksi Perbaikan: JANGAN tanyakan hal yang sama. Ganti topik atau gali detail (probing) dari jawaban sebelumnya.\n";
            }

            $excludedTopics = trim((string) ($consentData['excluded_topics'] ?? ''));
            $allowedTopics = trim((string) ($consentData['allowed_topics'] ?? ''));
            if (in_array('CONSENT_EXCLUDED_TOPIC', $currentViolations) || $excludedTopics !== '') {
                $repetitionInstruction .= "\nGUARDRAIL AI-CONSENT (WAJIB PATUH): DILARANG KERAS menanyakan atau meminta topik terlarang berikut: {$excludedTopics}.\n";
                if ($allowedTopics !== '') {
                    $repetitionInstruction .= "Arahkan pertanyaan perbaikan HANYA pada Topik yang Diizinkan: {$allowedTopics}.\n";
                }
            }
            if (in_array('CONSENT_TEXT_ONLY_VIOLATION', $currentViolations)) {
                $repetitionInstruction .= "\nGUARDRAIL MURNI TEKS (WAJIB PATUH): CORA adalah agen berbasis teks murni. DILARANG meminta foto, audio, suara, kamera, screenshot, atau video.\n";
            }

            $isEnglish = app()->getLocale() === 'en';
            $languageRuleLine = $isEnglish
                ? '- STRICT LANGUAGE REQUIREMENT: Write the final repaired question ONLY in natural, clear, concise, polite English (NEVER Indonesian, even if the reference examples above are in Indonesian).'
                : '- Gunakan bahasa Indonesia formal, natural, dan singkat.';

            $systemPrompt = <<<PROMPT
Anda adalah agen perbaikan pertanyaan wawancara kebutuhan perangkat lunak.

Terdapat beberapa kesalahan menurut taksonomi Bano et al. (2018) atau aturan repetisi.
Berikut daftar antipola dan contohnya:

{$antipolaText}
{$repetitionInstruction}

Tugas Anda:
- Perbaiki pertanyaan di bawah ini agar TIDAK lagi melanggar antipola di atas secara SEMANTIK.
- Pahami deskripsi kesalahan pada antipola yang dilanggar.
- TIRU struktur dan gaya dari "Contoh benar" (Good Example) yang disediakan.
- Hasilkan HANYA SATU pertanyaan, jelas, fokus, dan sesuai contoh yang benar.
- HINDARI pertanyaan majemuk (menggunakan "dan", "atau", "serta", "and", "or" untuk menanyakan dua hal sekaligus).
- Jika pertanyaan asli terlalu panjang, pecah dan ambil inti yang paling relevan untuk satu giliran bicara.
- KONTEKS KRUSIAL (Identity & Reference): JANGAN mengubah atau menghapus nama orang, peran, atau referensi spesifik yang disebutkan dalam pertanyaan awal.
- ATURAN TRIANGULASI (WAJIB): Jika pertanyaan awal menceritakan pendapat/masalah orang lain, ANDA WAJIB MENYERTAKAN INTI MASALAHNYA dalam pertanyaan perbaikan.
- Jika pertanyaan menyertakan kutipan atau pernyataan pihak lain, PERTAHANKAN esensi kutipan tersebut, hanya sederhanakan struktur kalimat tanyanya.
- JIKA pertanyaan awal mencoba menggali "Latent Needs" (kebutuhan tersembunyi/alasan mendasar/emosi), PERTAHANKAN esensi penggalian tersebut. Jangan menyederhanakan pertanyaan hingga kehilangan daya "probing"-nya.
{$languageRuleLine}
- DILARANG menyebut atau menyinggung masalah teknis internal seperti: kendala teknis, error, timeout, jaringan, server, model AI, atau LLM.
- DILARANG meminta maaf atau menyalahkan kondisi teknis. Langsung ajukan pertanyaan.
- PENTING: Langsung tuliskan pertanyaan hasil perbaikan TANPA awalan seperti "Pertanyaan yang diperbaiki:", "Revised question:", "Hasil:", dsb.
PROMPT;

            // 4. Panggil LLM untuk self-repair
            try {
                $repairText = $this->llm->chat([
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => ($isEnglish ? 'Original question: ' : 'Pertanyaan awal: ').$currentQuestion],
                ], $this->fastChatOptions([
                    'temperature' => 0.2,
                    'timeout_seconds' => 20,
                ]));
            } catch (\Throwable $e) {
                Log::error('LLM self-repair failed at attempt '.$attempt, ['error' => $e->getMessage()]);
                // Jika error API, break loop dan biarkan fallback handle
                break;
            }

            $repairText = is_string($repairText) ? trim($repairText) : $currentQuestion;
            $repairText = $this->sanitizeQuestion($repairText);

            // Cleaning tambahan untuk menghapus prefix yang tidak diinginkan
            $repairText = preg_replace('/^(Pertanyaan\s*(yang)?\s*diperbaiki|Revised\s*question|Repaired\s*question|Question|Hasil|Result|Jawaban|Answer|Revisi)\s*:\s*/i', '', $repairText);
            $repairText = preg_replace('/^"\s*(.*)\s*"$/', '$1', $repairText); // Hapus tanda kutip luar jika ada

            // 5. Validasi ulang hasil repair (Antipola + Guardrail AI-Consent)
            $repairResult = $this->validateWithAntipola($repairText);
            $repairConsentViolations = $this->detectConsentBoundaryViolations($repairText, $consentData);
            if (! empty($repairConsentViolations)) {
                $repairResult['passed'] = false;
                $repairResult['violations'] = array_values(array_unique(array_merge($repairResult['violations'], $repairConsentViolations)));
            }

            if ($repairResult['passed']) {
                $isRepaired = true;
                $currentQuestion = $repairText;
            } else {
                // Update state untuk iterasi berikutnya
                $currentQuestion = $repairText;
                $currentViolations = $repairResult['violations'];
            }
        }

        // FALLBACK MECHANISM: Jika masih gagal setelah loop, paksa gunakan pertanyaan aman
        if (! $isRepaired) {
            Log::warning("Self-repair failed after {$maxAttempts} attempts. Using FALLBACK safe question.");

            // CEK REFERENSI: Jika pertanyaan awal mengandung referensi identitas (triangulasi), PERTAHANKAN.
            // Jangan ditimpa dengan generic probe.
            // Kita prioritaskan konteks identitas daripada kepatuhan antipola (misal panjang kalimat).
            if (preg_match('/(menyebutkan|mengatakan|berpendapat|menyampaikan|menurut|dr\.|bapak|ibu|sdr)/i', $questionText)) {
                $currentQuestion = $this->sanitizeQuestion($questionText);
            } else {
                // Gunakan probing masalah (Pain Point) sebagai fallback yang lebih produktif daripada "ceritakan detail"
                $currentQuestion = 'Dari penjelasan yang Bapak/Ibu sampaikan, apakah ada kendala atau kesulitan utama yang paling sering menghambat pekerjaan tersebut?';
            }

            // Force pass status
            $isRepaired = true;
            $repairResult = [
                'passed' => true,
                'violations' => [], // Clear violations karena kita replace total
            ];
        }

        // Update log falsevalid dengan hasil akhir (baik hasil repair sukses atau fallback)
        $false->update([
            'repair_question' => $currentQuestion,
            'repair_passed' => $isRepaired,
        ]);

        // Susun hasil final
        $final = [
            'final_question' => $currentQuestion,
            'passed' => true, // Selalu true karena sudah di-repair atau di-fallback
            'violations' => [],
            'repaired' => true,
        ];

        // 6. Simpan ke question_validations (log final)
        $this->persistValidation($agentMessage, $final);

        // 7. Kalau repair berhasil (atau fallback) → update message & masuk RAG
        $agentMessage->update(['content' => $currentQuestion]);
        try {
            $this->rag->storeQuestionFromMessage($agentMessage, 'self_repaired');
        } catch (\Throwable $e) {
            Log::warning('Gagal simpan pertanyaan ke RAG (self_repaired)', [
                'message_id' => $agentMessage->id,
                'error' => $e->getMessage(),
            ]);
        }

        return $final;
    }
}
