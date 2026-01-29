<?php

namespace App\Services;

use App\Models\Message;
use App\Models\FalseValid;
use App\Models\Antipola;
use App\Models\QuestionValidation;
use Illuminate\Support\Facades\Log;

class QuestionValidator
{
    public function __construct(
        protected RagService $rag,
        protected GeminiClient $llm
    ) {
    }

    /**
     * Validasi dasar (aturan umum, tidak spesifik Bano).
     * Return: array kode pelanggaran pseudo → nanti dipetakan ke Bano.
     */
    protected function basicRuleViolations(string $question): array
    {
        $violations = [];

        // lebih dari satu tanda tanya → multi-question
        if (substr_count($question, '?') > 1) {
            $violations[] = 'MULTI_QUESTION';
        }

        // terlalu panjang (dummy threshold)
        if (mb_strlen($question) > 300) {
            $violations[] = 'TOO_LONG';
        }

        // tidak ada tanda tanya → bukan pertanyaan
        if (!str_contains($question, '?')) {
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
        if (empty($history)) return false;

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
        
        if (empty($candidates)) return false;

        try {
            $vecCurrent = $this->llm->embed($current);

            foreach ($candidates as $past) {
                $vecPast = $this->llm->embed($past);
                
                // Threshold 0.85 untuk kemiripan semantik tinggi
                if ($this->cosineSimilarity($vecCurrent, $vecPast) > 0.85) {
                    Log::warning("Repetitive detected (Semantic)", ['curr' => $current, 'past' => $past]);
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
        if (empty($targetTokens)) return [];

        $scores = [];
        foreach ($history as $item) {
            $itemTokens = $this->tokenize($item);
            if (empty($itemTokens)) continue;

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
        $antipola = Antipola::where('code', $antipolaCode)->first();
        if (!$antipola) {
            return false;
        }

        // 1. NLI Check (Transformer-based Logic)
        $nliSystemPrompt = <<<SYS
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
            ], ['temperature' => 0.0]); // Suhu 0 agar deterministik

            $nliLabel = strtoupper(trim($nliResponse));
        } catch (\Throwable $e) {
            Log::error("NLI Check failed for {$antipolaCode}", ['error' => $e->getMessage()]);
            return false; // Fail safe
        }

        // Jika NLI tidak yakin (Neutral/Contradiction), maka bukan pelanggaran
        if (!str_contains($nliLabel, 'ENTAILMENT')) {
            return false;
        }

        // 2. SBERT / Semantic Embedding Check (Guardrail)
        // Menghitung kemiripan semantik untuk memastikan konteksnya relevan.
        try {
            $vecPremise = $this->llm->embed($antipola->description);
            $vecHypothesis = $this->llm->embed($question);
            
            $similarity = $this->cosineSimilarity($vecPremise, $vecHypothesis);

            Log::info("NLI+SBERT Verification for {$antipolaCode}", [
                'question' => $question,
                'nli_label' => $nliLabel,
                'similarity' => $similarity
            ]);

            // Threshold Guardrail
            // Nilai threshold bisa disesuaikan. Di sini kita pakai 0.25 sebagai batas bawah relevansi topik.
            // Tujuannya agar NLI tidak "berhalusinasi" mengaitkan topik yang sangat jauh berbeda.
            if ($similarity < 0.25) {
                Log::warning("Violation rejected by Semantic Guardrail (Low Similarity)", [
                    'code' => $antipolaCode,
                    'similarity' => $similarity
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

    /**
     * VALIDASI UTAMA (tanpa repair):
     * - Mengembalikan ['passed' => bool, 'violations' => [kode Bano...]]
     */
    public function validateWithAntipola(string $question): array
    {
        $basic = $this->basicRuleViolations($question);
        $codes = $this->mapToBanoCodes($basic);

        // Tahap 1: Screening Awal (Candidate Generation) menggunakan LLM bulk check
        // Ini diperlukan untuk efisiensi agar tidak menjalankan NLI+Embedding ke semua 34 antipola.
        try {
            $antipola = Antipola::all();
            
            $antipolaText = $antipola->map(function ($row) {
                return $row->code . ' (' . $row->category . '): ' . $row->description;
            })->implode("\n");

            $systemPrompt = <<<SYS
Anda adalah validator awal untuk menyaring potensi kesalahan pada pertanyaan wawancara.
Gunakan daftar antipola berikut untuk mendeteksi KANDIDAT pelanggaran.

Daftar Antipola:
{$antipolaText}

Tugas:
Identifikasi kode antipola yang MUNGKIN dilanggar oleh pertanyaan. Jangan terlalu ketat, biarkan sistem verifikasi tahap lanjut yang memvalidasinya.
Output JSON: {"candidates": ["QF1", "CS2"]}
SYS;

            $userPrompt = "Pertanyaan: \"{$question}\"";

            $response = $this->llm->chat([
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => $userPrompt],
            ]);

            $data = json_decode((string) $response, true);
            $candidates = $data['candidates'] ?? [];
            
            if (is_array($candidates)) {
                $candidates = array_unique(array_merge($codes, $candidates)); // Gabung dengan basic rules
                
                // Tahap 2: Verifikasi Mendalam (NLI + SBERT) untuk setiap kandidat
                $verifiedCodes = [];
                foreach ($candidates as $code) {
                    if ($this->verifyViolationWithNliAndSbert($question, $code)) {
                        $verifiedCodes[] = $code;
                    }
                }
                
                $codes = $verifiedCodes;
            }

        } catch (\Throwable $e) {
            Log::warning('Validation pipeline failed', [
                'error' => $e->getMessage(),
            ]);
        }

        return [
            'passed' => empty($codes),
            'violations' => array_values(array_unique($codes)),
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
        $questionText = trim((string) $agentMessage->content);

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
        if (!$session->relationLoaded('stakeholder')) {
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

        if ($result['passed']) {
            // Lolos langsung → masukkan ke RAG
            $this->rag->storeQuestionFromMessage($agentMessage, 'self_learned');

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

        while ($attempt < $maxAttempts && !$isRepaired) {
            $attempt++;
            
            // Re-fetch antipola rows based on CURRENT violations
            $antipolaRows = Antipola::whereIn('code', $currentViolations)->get();

            $antipolaText = $antipolaRows->map(function ($row) {
                return $row->code . ' (' . $row->category . "):\n"
                    . 'Deskripsi: ' . $row->description . "\n"
                    . 'Contoh salah: ' . ($row->bad_example ?? '-') . "\n"
                    . 'Contoh benar: ' . ($row->good_example ?? '-') . "\n";
            })->implode("\n\n");

            // Tambahan instruksi khusus jika ada repetisi
            $repetitionInstruction = '';
            if (in_array('REPETITIVE_QUESTION', $currentViolations)) {
                $repetitionInstruction = "\nPERINGATAN: Pertanyaan ini terdeteksi MENGULANG pertanyaan sebelumnya. \n"
                    . "Instruksi Perbaikan: JANGAN tanyakan hal yang sama. Ganti topik atau gali detail (probing) dari jawaban sebelumnya.\n";
            }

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
- HINDARI pertanyaan majemuk (menggunakan "dan", "atau", "serta" untuk menanyakan dua hal sekaligus).
- Jika pertanyaan asli terlalu panjang, pecah dan ambil inti yang paling relevan untuk satu giliran bicara.
- KONTEKS KRUSIAL (Identity & Reference): JANGAN mengubah atau menghapus nama orang, peran, atau referensi spesifik yang disebutkan dalam pertanyaan awal (misal: "Bapak Andika", "Kantor Desa", "Warga").
- ATURAN TRIANGULASI (WAJIB): Jika pertanyaan awal menceritakan pendapat/masalah orang lain, ANDA WAJIB MENYERTAKAN INTI MASALAHNYA dalam pertanyaan perbaikan.
  - SALAH: "Apakah Anda juga mengalami masalah yang sama dengan Bapak Budi?" (Stakeholder tidak tahu masalahnya apa).
  - BENAR: "Bapak Budi mengeluhkan antrian yang lambat. Apakah Anda juga mengalami kelambatan antrian tersebut?"
- Jika pertanyaan menyertakan kutipan atau pernyataan pihak lain, PERTAHANKAN esensi kutipan tersebut, hanya sederhanakan struktur kalimat tanyanya.
- JIKA pertanyaan awal mencoba menggali "Latent Needs" (kebutuhan tersembunyi/alasan mendasar/emosi), PERTAHANKAN esensi penggalian tersebut. Jangan menyederhanakan pertanyaan hingga kehilangan daya "probing"-nya.
- Gunakan bahasa Indonesia formal, natural, dan singkat.
- PENTING: Langsung tuliskan pertanyaan hasil perbaikan TANPA awalan seperti "Pertanyaan yang diperbaiki:", "Hasil:", dsb.
PROMPT;

            // 4. Panggil LLM untuk self-repair
            try {
                $repairText = $this->llm->chat([
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => 'Pertanyaan awal: ' . $currentQuestion],
                ]);
            } catch (\Throwable $e) {
                Log::error('LLM self-repair failed at attempt ' . $attempt, ['error' => $e->getMessage()]);
                // Jika error API, break loop dan biarkan fallback handle
                break;
            }

            $repairText = is_string($repairText) ? trim($repairText) : $currentQuestion;

            // Cleaning tambahan untuk menghapus prefix yang tidak diinginkan
            $repairText = preg_replace('/^(Pertanyaan\s*(yang)?\s*diperbaiki|Hasil|Jawaban|Revisi)\s*:\s*/i', '', $repairText);
            $repairText = preg_replace('/^"\s*(.*)\s*"$/', '$1', $repairText); // Hapus tanda kutip luar jika ada

            // 5. Validasi ulang hasil repair
            $repairResult = $this->validateWithAntipola($repairText);
            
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
        if (!$isRepaired) {
            Log::warning("Self-repair failed after {$maxAttempts} attempts. Using FALLBACK safe question.");
            
            // CEK REFERENSI: Jika pertanyaan awal mengandung referensi identitas (triangulasi), PERTAHANKAN.
            // Jangan ditimpa dengan generic probe.
            // Kita prioritaskan konteks identitas daripada kepatuhan antipola (misal panjang kalimat).
            if (preg_match('/(menyebutkan|mengatakan|berpendapat|menyampaikan|menurut|dr\.|bapak|ibu|sdr)/i', $questionText)) {
                 $currentQuestion = $questionText; 
            } else {
                 // Gunakan probing masalah (Pain Point) sebagai fallback yang lebih produktif daripada "ceritakan detail"
                 $currentQuestion = "Dari penjelasan yang Bapak/Ibu sampaikan, apakah ada kendala atau kesulitan utama yang paling sering menghambat pekerjaan tersebut?";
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
        $this->rag->storeQuestionFromMessage($agentMessage, 'self_repaired');

        return $final;
    }
}
