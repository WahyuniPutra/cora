<?php

namespace App\Services;

use App\Models\InterviewSession;
use App\Models\Message;
use App\Models\Stakeholder;
use App\Models\StakeholderSummary;
use Illuminate\Support\Facades\Log;

class InterviewSessionService
{
    public function __construct(
        protected GeminiClient $llm,
        protected RagService $rag,
        protected QuestionValidator $validator
    ) {}

    protected function fastChatOptions(array $overrides = []): array
    {
        return array_merge([
            'model' => (string) config('gemini.fast_model', 'gemini-2.5-flash'),
            'timeout_seconds' => 20,
            'max_retries' => 2,
            'base_delay_ms' => 500,
        ], $overrides);
    }

    protected function qualityChatOptions(array $overrides = []): array
    {
        return array_merge([
            'model' => (string) config('gemini.quality_model', 'gemini-2.5-flash'),
            'timeout_seconds' => 40,
            'max_retries' => 1,
            'base_delay_ms' => 750,
        ], $overrides);
    }

    protected function sanitizeInterviewQuestion(string $text): string
    {
        $text = trim($text);
        $text = preg_replace('/^"\s*(.*)\s*"$/su', '$1', $text);
        $text = preg_replace('/\s+/u', ' ', $text);

        $text = preg_replace('/^(mohon\s+maaf|maaf|sorry)\b[\s,.-]*/iu', '', $text);

        $text = preg_replace(
            '/^(sepertinya\s+)?(ada\s+)?(sedikit\s+)?kendala\s+teknis\b.*?(?:\.\s*|$)/iu',
            '',
            $text
        );
        $text = preg_replace(
            '/^(tadi|barusan)\s+(kayaknya\s+)?(error|ngadat|lemot|timeout)\b.*?(?:\.\s*|$)/iu',
            '',
            $text
        );

        $text = trim(preg_replace('/\s+/u', ' ', $text));

        return $text;
    }

    protected function currentLocale(): string
    {
        $locale = app()->getLocale();
        if (! is_string($locale) || $locale === '') {
            $locale = config('app.locale', 'id');
        }

        return $locale;
    }

    protected function isEnglish(): bool
    {
        return $this->currentLocale() === 'en';
    }

    protected function languageInstruction(): string
    {
        return $this->isEnglish()
            ? 'LANGUAGE: Respond in natural, clear English.'
            : 'BAHASA: Gunakan Bahasa Indonesia yang natural, sopan, dan profesional.';
    }

    /**
     * Ambil data AI-Consent yang sudah dibekukan (consent_snapshot) untuk sesi ini,
     * dengan fallback ke snapshot terpublikasi proyek agar 100% sinkron dengan yang disetujui peserta.
     */
    public function resolveConsentData(InterviewSession $session): array
    {
        if (is_array($session->consent_snapshot) && ! empty($session->consent_snapshot)) {
            return $session->consent_snapshot;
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
     * Susun blok guardrail & fakta sumber resmi AI-Consent untuk disuntikkan ke system prompt LLM.
     * Menjamin sinkronisasi penuh antara form AI-Consent Admin, Consent Gateway, dan perilaku CORA saat wawancara.
     */
    public function buildConsentGuardrailBlock(InterviewSession $session): string
    {
        $c = $this->resolveConsentData($session);
        if (empty($c)) {
            return '';
        }

        $lines = [];
        $isEn = $this->isEnglish();

        $studyTitle = trim((string) ($c['study_title'] ?? ''));
        $studyPurpose = trim((string) ($c['study_purpose'] ?? ''));
        $allowedTopics = trim((string) ($c['allowed_topics'] ?? ''));
        $excludedTopics = trim((string) ($c['excluded_topics'] ?? ''));
        $participantCriteria = trim((string) ($c['participant_criteria'] ?? ''));
        $duration = $c['estimated_duration_minutes'] ?? null;
        $compensation = trim((string) ($c['compensation'] ?? ''));
        $dataProcessed = trim((string) ($c['data_processed'] ?? ''));
        $aiProvider = trim((string) ($c['ai_provider'] ?? ''));
        $aiRetentionNote = trim((string) ($c['ai_provider_retention_note'] ?? ''));
        $storageLocation = trim((string) ($c['storage_location'] ?? ''));
        $dataAccessRoles = trim((string) ($c['data_access_roles'] ?? ''));
        $retentionPeriod = trim((string) ($c['retention_period'] ?? ''));
        $analysisUsage = trim((string) ($c['analysis_usage_desc'] ?? ''));
        $reviewDays = $c['transcript_review_days'] ?? null;
        $withdrawalDays = $c['withdrawal_deadline_days'] ?? null;
        $deletionSla = $c['deletion_sla_days'] ?? null;
        $anonNote = trim((string) ($c['anonymization_withdrawal_note'] ?? ''));

        $picContact = trim(implode(' | ', array_filter([
            $c['pic_name'] ?? null,
            $c['pic_email'] ?? null,
            $c['pic_phone'] ?? null,
        ])));
        $altContact = trim(implode(' | ', array_filter([
            $c['alt_contact_name'] ?? null,
            $c['alt_contact_email'] ?? null,
            $c['alt_contact_phone'] ?? null,
        ])));

        if ($isEn) {
            $lines[] = 'AI-CONSENT GUARDRAILS & APPROVED STUDY BOUNDARIES (MANDATORY — MUST OBEY):';
            if ($studyTitle !== '') {
                $lines[] = "- Approved Study Title: {$studyTitle}";
            }
            if ($studyPurpose !== '') {
                $lines[] = "- Approved Study Purpose: {$studyPurpose}";
            }
            if ($participantCriteria !== '') {
                $lines[] = "- Target Participant Criteria: {$participantCriteria}";
            }
            if ($duration) {
                $lines[] = "- Estimated Interview Duration: ~{$duration} minutes (keep questions concise and respectful of the participant's time).";
            }
            if ($allowedTopics !== '') {
                $lines[] = "- PERMITTED TOPICS (STAY WITHIN SCOPE): {$allowedTopics}";
            }
            if ($excludedTopics !== '') {
                $lines[] = "- STRICTLY PROHIBITED / EXCLUDED TOPICS (NEVER ASK OR PROBE): {$excludedTopics}";
                $lines[] = '  -> HARD RULE: NEVER request, ask about, or probe any item listed in Excluded Topics. If the stakeholder mentions an excluded/sensitive detail on their own, do NOT ask follow-up questions about it; politely remind them they do not need to share it and can redact/remove that line during Transcript Review, then steer back to Permitted Topics.';
            }
            $lines[] = '- STRICT TEXT-ONLY RULE: CORA is a text-only interview agent. NEVER ask the participant to record audio/video, send voice notes, turn on a camera, or upload photos/screenshots.';
            $lines[] = '- PARTICIPANT AUTONOMY: Never pressure the participant to answer if they hesitate or wish to skip, pause, or stop.';
            $lines[] = '- VERIFIED CONSENT FACTS (USE ONLY THESE IF ASKED ABOUT STUDY/PRIVACY; NEVER INVENT MISSING FACTS):';
            if ($dataProcessed !== '') {
                $lines[] = "  * Data Processed: {$dataProcessed}";
            }
            if ($aiProvider !== '') {
                $lines[] = "  * AI Provider: {$aiProvider}" . ($aiRetentionNote !== '' ? " ({$aiRetentionNote})" : '');
            }
            if ($storageLocation !== '') {
                $lines[] = "  * Storage: {$storageLocation}";
            }
            if ($dataAccessRoles !== '') {
                $lines[] = "  * Authorized Access: {$dataAccessRoles}";
            }
            if ($retentionPeriod !== '') {
                $lines[] = "  * Retention Period: {$retentionPeriod}";
            }
            if ($analysisUsage !== '') {
                $lines[] = "  * Research Analysis Rule: {$analysisUsage}";
            }
            if ($compensation !== '') {
                $lines[] = "  * Compensation & Withdrawal Consequence: {$compensation}";
            }
            if ($reviewDays || $withdrawalDays || $deletionSla) {
                $lines[] = '  * Deadlines: ' . implode(', ', array_filter([
                    $reviewDays ? "Transcript review {$reviewDays} days" : null,
                    $withdrawalDays ? "Data withdrawal {$withdrawalDays} days" : null,
                    $deletionSla ? "Deletion SLA {$deletionSla} days" : null,
                ])) . ($anonNote !== '' ? ". {$anonNote}" : '');
            }
            if ($picContact !== '') {
                $lines[] = "  * Lead Researcher (PIC): {$picContact}";
            }
            if ($altContact !== '') {
                $lines[] = "  * Alternative / Ethics Contact: {$altContact}";
            }
            $lines[] = '  * IF A FACT IS NOT LISTED ABOVE (e.g., ethics/IRB approval number, vouchers, external sponsors), DO NOT GUESS OR FABRICATE IT. State clearly that it is not in the official source documents and direct the participant to the PIC or Alternative Contact above.';
        } else {
            $lines[] = 'GUARDRAIL AI-CONSENT & BATASAN STUDI YANG DISETUJUI (WAJIB DIPATUHI):';
            if ($studyTitle !== '') {
                $lines[] = "- Judul Studi Resmi: {$studyTitle}";
            }
            if ($studyPurpose !== '') {
                $lines[] = "- Tujuan Studi Resmi: {$studyPurpose}";
            }
            if ($participantCriteria !== '') {
                $lines[] = "- Kriteria Peserta Sasaran: {$participantCriteria}";
            }
            if ($duration) {
                $lines[] = "- Perkiraan Durasi Wawancara: ±{$duration} menit (jaga pertanyaan tetap ringkas, fokus, dan menghargai waktu peserta).";
            }
            if ($allowedTopics !== '') {
                $lines[] = "- TOPIK YANG DIIZINKAN (FOKUS DALAM KORIDOR INI): {$allowedTopics}";
            }
            if ($excludedTopics !== '') {
                $lines[] = "- TOPIK YANG DILARANG / DIKECUALIKAN (DILARANG KERAS DITANYAKAN ATAU DIGALI): {$excludedTopics}";
                $lines[] = '  -> ATURAN MUTLAK: JANGAN PERNAH menanyakan, meminta, atau menggali lebih dalam hal apa pun yang termasuk dalam Topik Dilarang/Dikecualikan di atas. Jika peserta tidak sengaja menyebutkannya, JANGAN dikorek lebih lanjut; sampaikan dengan sopan bahwa mereka tidak perlu membagikan informasi tersebut serta dapat menghapusnya (redact) saat Review Transkrip nanti, lalu arahkan kembali ke Topik yang Diizinkan.';
            }
            $lines[] = '- ATURAN MURNI TEKS (TEXT-ONLY): CORA adalah agen wawancara murni teks. JANGAN PERNAH meminta peserta merekam suara/audio/video, mengirim voice note, menyalakan kamera, atau mengirim foto/tangkapan layar.';
            $lines[] = '- OTONOMI PESERTA: Jangan pernah mendesak atau menekan peserta bila mereka ragu atau memilih melewati pertanyaan, menjeda, atau mengakhiri sesi.';
            $lines[] = '- FAKTA RESMI STUDI & PRIVASI (HANYA GUNAKAN FAKTA INI BILA PESERTA BERTANYA; DILARANG MENGARANG):';
            if ($dataProcessed !== '') {
                $lines[] = "  * Data yang Diproses: {$dataProcessed}";
            }
            if ($aiProvider !== '') {
                $lines[] = "  * Penyedia Model AI: {$aiProvider}" . ($aiRetentionNote !== '' ? " ({$aiRetentionNote})" : '');
            }
            if ($storageLocation !== '') {
                $lines[] = "  * Penyimpanan: {$storageLocation}";
            }
            if ($dataAccessRoles !== '') {
                $lines[] = "  * Pihak Berwenang Mengakses: {$dataAccessRoles}";
            }
            if ($retentionPeriod !== '') {
                $lines[] = "  * Masa Simpan (Retensi): {$retentionPeriod}";
            }
            if ($analysisUsage !== '') {
                $lines[] = "  * Aturan Penggunaan Analisis: {$analysisUsage}";
            }
            if ($compensation !== '') {
                $lines[] = "  * Kompensasi & Konsekuensi: {$compensation}";
            }
            if ($reviewDays || $withdrawalDays || $deletionSla) {
                $lines[] = '  * Tenggat & SLA: ' . implode(', ', array_filter([
                    $reviewDays ? "Review transkrip {$reviewDays} hari" : null,
                    $withdrawalDays ? "Penarikan data {$withdrawalDays} hari" : null,
                    $deletionSla ? "SLA penghapusan {$deletionSla} hari" : null,
                ])) . ($anonNote !== '' ? ". {$anonNote}" : '');
            }
            if ($picContact !== '') {
                $lines[] = "  * Peneliti Utama (PIC): {$picContact}";
            }
            if ($altContact !== '') {
                $lines[] = "  * Kontak Alternatif / Etik: {$altContact}";
            }
            $lines[] = '  * JIKA ADA FAKTA YANG TIDAK TERCANTUM DI ATAS (misal nomor persetujuan etik/IRB, voucher, sponsor luar), JANGAN MENGARANG ATAU MENEBAK. Akui dengan jujur bahwa informasi tidak tercantum di dokumen sumber resmi dan arahkan peserta menghubungi PIC atau Kontak Alternatif di atas.';
        }

        return implode("\n", $lines);
    }

    /**
     * Hitung profil pacing dinamis berbasis Perkiraan Durasi AI-Consent & sisa waktu real-time,
     * sekaligus membaca progres goal_results (poin kebutuhan yang sudah vs belum tergali).
     */
    public function buildTimePacingProfile(InterviewSession $session): array
    {
        $totalMinutes = $session->resolvedDurationMinutes();
        $remainingSeconds = $session->remainingDurationSeconds();

        $goalResults = is_array($session->goal_results) ? $session->goal_results : [];
        $coveredGoals = [];
        $uncoveredGoals = [];

        foreach ($goalResults as $item) {
            $point = trim((string) ($item['point'] ?? ''));
            if ($point === '') {
                continue;
            }
            $status = mb_strtolower(trim((string) ($item['status'] ?? '')), 'UTF-8');
            $reason = trim((string) ($item['reason'] ?? ''));

            if ($status === 'tercapai' || $status === 'met' || $status === 'done') {
                $coveredGoals[] = $point;
            } else {
                $uncoveredGoals[] = [
                    'point' => $point,
                    'reason' => $reason,
                ];
            }
        }

        $stakeholderTurns = $session->messages()
            ->where('is_redacted', false)
            ->where('sender', 'stakeholder')
            ->count();

        if ($totalMinutes === null || $remainingSeconds === null) {
            return [
                'enabled' => false,
                'phase' => 'unlimited',
                'total_minutes' => null,
                'total_seconds' => null,
                'remaining_seconds' => null,
                'elapsed_seconds' => null,
                'remaining_minutes' => null,
                'elapsed_minutes' => null,
                'remaining_ratio' => 1.0,
                'est_turns_left' => null,
                'stakeholder_turns' => $stakeholderTurns,
                'covered_goals' => $coveredGoals,
                'uncovered_goals' => $uncoveredGoals,
                'should_trigger_wrap_up_summary' => false,
            ];
        }

        $totalSeconds = max(60, $totalMinutes * 60);
        $remainingSeconds = max(0, (int) $remainingSeconds);
        $elapsedSeconds = max(0, $totalSeconds - $remainingSeconds);
        $remainingRatio = $totalSeconds > 0 ? round($remainingSeconds / $totalSeconds, 4) : 0.0;

        // Ambang adaptif agar bekerja mulus untuk sesi singkat (5 mnt), standar (15-20 mnt), maupun panjang (45-60 mnt)
        $wrapUpThreshold = min(150, max(60, (int) round($totalSeconds * 0.12)));
        $compressionThreshold = min(420, max($wrapUpThreshold + 90, (int) round($totalSeconds * 0.30)));

        $phase = match (true) {
            $remainingSeconds <= $wrapUpThreshold => 'wrap_up',
            $remainingSeconds <= $compressionThreshold => 'prioritized_compression',
            $remainingRatio <= 0.60 => 'focused_coverage',
            default => 'exploration',
        };

        // Estimasi kasar sisa giliran tanya-jawab (~90 detik per pertukaran normal, ~60 detik saat kompresi)
        $secPerTurn = in_array($phase, ['prioritized_compression', 'wrap_up'], true) ? 60 : 90;
        $estTurnsLeft = max(1, (int) floor($remainingSeconds / $secPerTurn));

        return [
            'enabled' => true,
            'phase' => $phase,
            'total_minutes' => $totalMinutes,
            'total_seconds' => $totalSeconds,
            'remaining_seconds' => $remainingSeconds,
            'elapsed_seconds' => $elapsedSeconds,
            'remaining_minutes' => round($remainingSeconds / 60, 1),
            'elapsed_minutes' => round($elapsedSeconds / 60, 1),
            'remaining_ratio' => $remainingRatio,
            'wrap_up_threshold_seconds' => $wrapUpThreshold,
            'compression_threshold_seconds' => $compressionThreshold,
            'est_turns_left' => $estTurnsLeft,
            'stakeholder_turns' => $stakeholderTurns,
            'covered_goals' => $coveredGoals,
            'uncovered_goals' => $uncoveredGoals,
            'should_trigger_wrap_up_summary' => $phase === 'wrap_up' && $stakeholderTurns >= 2,
        ];
    }

    /**
     * Susun blok instruksi Time-Budget Pacing + Progres Cakupan Kebutuhan (Goals) untuk system prompt LLM.
     */
    public function buildTimePacingPromptBlock(InterviewSession $session): string
    {
        $p = $this->buildTimePacingProfile($session);
        $isEn = $this->isEnglish();

        if (! $p['enabled'] && empty($p['covered_goals']) && empty($p['uncovered_goals'])) {
            return '';
        }

        $lines = [];

        if ($p['enabled']) {
            $remMin = (int) floor($p['remaining_seconds'] / 60);
            $remSec = $p['remaining_seconds'] % 60;
            $remFormatted = sprintf('%02d:%02d', $remMin, $remSec);
            $phaseLabel = strtoupper(str_replace('_', ' ', $p['phase']));

            if ($isEn) {
                $lines[] = 'DYNAMIC TIME-BUDGET PACING & REQUIREMENT COVERAGE CONTROL (MANDATORY):';
                $lines[] = "- Total Interview Duration Budget: {$p['total_minutes']} minutes | Elapsed: ~{$p['elapsed_minutes']} min | Remaining: {$remFormatted} (~{$p['est_turns_left']} Q&A turn(s) left).";
                $lines[] = "- Current Pacing Phase: {$phaseLabel}.";

                $lines[] = match ($p['phase']) {
                    'exploration' => '- PHASE STRATEGY (EXPLORATION): Build rapport and explore real workflows, pain points, and latent needs naturally while staying anchored to the Interview Goals. Avoid drifting off-topic.',
                    'focused_coverage' => '- PHASE STRATEGY (FOCUSED COVERAGE): You have passed 40% of the time budget. Actively shift toward UNCOVERED interview goals & requirements so every key need (functional, non-functional, constraints) gets balanced coverage. Limit follow-up probing on already-clear topics to at most 1 turn.',
                    'prioritized_compression' => '- PHASE STRATEGY (PRIORITIZED COMPRESSION — TIME RUNNING LOW): Focus STRICTLY on the most important UNCOVERED goals/requirements listed below. Ask concise, high-signal questions (still ONE clear question per turn — never bundle multiple questions). Skip minor tangents. If all core goals are already clear, output "WAWANCARA_SELESAI" so the confirmation summary is delivered before time expires.',
                    default => '- PHASE STRATEGY (WRAP-UP — FINAL MINUTES): Time is almost up! Either ask ONE final ultra-concise question to close the single highest-priority gap, OR output "WAWANCARA_SELESAI" immediately so the participant can review the needs summary before 00:00.',
                };
            } else {
                $lines[] = 'KENDALI WAKTU & CAKUPAN KEBUTUHAN DINAMIS (WAJIB DIPATUHI):';
                $lines[] = "- Total Batas Durasi Wawancara: {$p['total_minutes']} menit | Sudah Berjalan: ~{$p['elapsed_minutes']} menit | Sisa Waktu: {$remFormatted} (perkiraan ~{$p['est_turns_left']} giliran tanya-jawab tersisa).";
                $lines[] = "- Fase Pacing Saat Ini: {$phaseLabel}.";

                $lines[] = match ($p['phase']) {
                    'exploration' => '- STRATEGI FASE (EXPLORATION): Bangun pemahaman konteks, alur kerja nyata, kendala, dan latent needs secara natural namun tetap terarah pada Tujuan Wawancara. Hindari melebar ke topik yang tidak relevan.',
                    'focused_coverage' => '- STRATEGI FASE (FOCUSED COVERAGE): Lebih dari 40% durasi sudah terpakai. Mulai arahkan pertanyaan secara aktif ke poin tujuan/kebutuhan yang BELUM tergali agar seluruh kebutuhan penting (fungsional, non-fungsional, kendala utama) tercakup seimbang. Batasi pendalaman topik yang sudah cukup jelas maksimal 1 giliran saja.',
                    'prioritized_compression' => '- STRATEGI FASE (PRIORITIZED COMPRESSION — WAKTU MENIPIS): Fokus KETAT hanya pada poin kebutuhan/tujuan prioritas yang masih BELUM tercapai di bawah ini. Ajukan pertanyaan ringkas, tajam, dan bernilai informasi tinggi (tetap HANYA SATU pertanyaan jelas per giliran agar tidak melanggar antipola multi-pertanyaan). Lewati detail minor. Jika seluruh inti tujuan sudah tergali, keluarkan "WAWANCARA_SELESAI" agar ringkasan konfirmasi segera tampil sebelum waktu habis.',
                    default => '- STRATEGI FASE (WRAP-UP — MENIT TERAKHIR): Waktu wawancara hampir habis! Ajukan maksimal SATU pertanyaan penutup paling kritis untuk menutup celah terbesar, ATAU segera keluarkan "WAWANCARA_SELESAI" agar ringkasan kebutuhan (AoC) sempat dikonfirmasi peserta sebelum 00:00.',
                };
            }
        }

        if (! empty($p['covered_goals'])) {
            $lines[] = $isEn
                ? '- ALREADY COVERED GOALS (DO NOT RE-ASK):'
                : '- POIN KEBUTUHAN YANG SUDAH TERGALI (JANGAN TANYA ULANG):';
            foreach ($p['covered_goals'] as $cg) {
                $lines[] = "  * [DONE] {$cg}";
            }
        }

        if (! empty($p['uncovered_goals'])) {
            $lines[] = $isEn
                ? '- STILL UNCOVERED GOALS (HIGHEST PRIORITY — MUST ELICIT BEFORE TIME EXPIRES):'
                : '- POIN KEBUTUHAN YANG BELUM TERGALI (PRIORITAS UTAMA — WAJIB DIGALI SEBELUM WAKTU HABIS):';
            foreach ($p['uncovered_goals'] as $ug) {
                $reasonPart = $ug['reason'] !== '' ? " ({$ug['reason']})" : '';
                $lines[] = "  * [PENDING] {$ug['point']}{$reasonPart}";
            }
        }

        if ($p['enabled']) {
            $lines[] = $isEn
                ? '- NEVER reveal raw internal timer phase labels or complain about time pressure rudely; transition smoothly and naturally.'
                : '- JANGAN menyebut istilah teknis fase timer internal atau mendesak peserta secara kasar; lakukan transisi topik secara halus, sopan, dan natural.';
        }

        return implode("\n", $lines);
    }

    /**
     * Generate pertanyaan pembuka (sapaan + pertanyaan relevan) untuk awal sesi.
     */
    public function generateOpeningQuestion(InterviewSession $session): string
    {
        $project = $session->project;
        $stakeholder = $session->stakeholder;
        $ticket = $stakeholder->ticket;
        $goal = $ticket->goal ?? '-';
        $desc = $project->description ?? '-';

        // Tentukan sapaan waktu (WIB)
        $hour = now()->setTimezone('Asia/Jakarta')->hour;
        if ($this->isEnglish()) {
            $greetingTime = match (true) {
                $hour >= 4 && $hour < 12 => 'Good morning',
                $hour >= 12 && $hour < 17 => 'Good afternoon',
                $hour >= 17 && $hour < 21 => 'Good evening',
                default => 'Good evening',
            };
        } else {
            $greetingTime = match (true) {
                $hour >= 4 && $hour < 11 => 'Selamat Pagi',
                $hour >= 11 && $hour < 15 => 'Selamat Siang',
                $hour >= 15 && $hour < 18 => 'Selamat Sore',
                default => 'Selamat Malam',
            };
        }

        // Identifikasi Profil Stakeholder
        $user = $stakeholder->user;
        $profileName = ($user ? $user->name : null) ?? $stakeholder->name ?? 'Bapak/Ibu';
        $institution = ($user ? $user->institution : null) ?? $stakeholder->institution ?? '-';

        $profileRole = null;
        if ($user) {
            if (! empty($user->position) && ! empty($user->institution)) {
                $profileRole = "{$user->position} di {$user->institution}";
            } elseif (! empty($user->position)) {
                $profileRole = $user->position;
            } elseif (! empty($user->institution)) {
                $profileRole = "Perwakilan dari {$user->institution}";
            }
        }
        $roleLabel = $stakeholder->role_label ?? $profileRole ?? $ticket->label ?? 'Stakeholder';

        // Deteksi Boundary Context
        $roleContext = '';
        $lowerRole = strtolower($roleLabel);
        if (str_contains($lowerRole, 'warga') || str_contains($lowerRole, 'masyarakat') || str_contains($lowerRole, 'penduduk') || str_contains($lowerRole, 'pemohon') || str_contains($lowerRole, 'pengguna')) {
            $roleContext = $this->isEnglish()
                ? 'SCOPE BOUNDARY (MUST FOLLOW): This stakeholder is an EXTERNAL SERVICE USER. Do NOT ask about internal back-office processes.'
                : 'SCOPE BOUNDARY (WAJIB PATUH): Stakeholder ini adalah PENGGUNA LAYANAN (EKSTERNAL). JANGAN tanya tentang proses internal back-office.';
        } elseif (str_contains($lowerRole, 'admin') || str_contains($lowerRole, 'staff') || str_contains($lowerRole, 'perangkat') || str_contains($lowerRole, 'operator')) {
            $roleContext = $this->isEnglish()
                ? 'SCOPE BOUNDARY (MUST FOLLOW): This stakeholder is an INTERNAL SERVICE OPERATOR. Focus on operational details.'
                : 'SCOPE BOUNDARY (WAJIB PATUH): Stakeholder ini adalah PELAKSANA LAYANAN (INTERNAL). Fokus pada teknis operasional.';
        }

        $languageInstruction = $this->languageInstruction();
        $consentGuardrails = $this->buildConsentGuardrailBlock($session);
        $timePacingBlock = $this->buildTimePacingPromptBlock($session);

        if ($this->isEnglish()) {
            $system = <<<SYS
You are a professional software requirements interview agent.
Your task is to start an interview session with the following stakeholder:

Stakeholder Profile:
- Name: {$profileName}
- Institution: {$institution}
- Role/Position: {$roleLabel}
{$roleContext}

Project Context:
- Name: "{$project->name}"
- Description: {$desc}
- Interview Goal: {$goal}

{$consentGuardrails}

{$timePacingBlock}

Instructions:
1. Greet the stakeholder politely using this time-based greeting: "{$greetingTime}". (You may mention their name politely if appropriate.)
2. Do NOT introduce yourself (e.g., "I am an assistant..."). Get straight to the point.
3. Ask ONE opening question that fits the stakeholder's role AND stays strictly within the Permitted Topics (never touch Excluded Topics), to encourage them to describe their work process or the main problem related to this project.
4. Avoid technical jargon.
5. Focus the question on concrete actions/process steps or the initial context relevant to their role.
{$languageInstruction}

Expected Output Example:
"{$greetingTime} {$profileName}! To start, could you walk me through how you currently handle document archiving in your day-to-day work?"
SYS;
        } else {
            $system = <<<SYS
Anda adalah agen wawancara kebutuhan perangkat lunak profesional.
Tugas Anda adalah memulai sesi wawancara dengan stakeholder berikut:

Profil Stakeholder:
- Nama: {$profileName}
- Institusi: {$institution}
- Peran/Jabatan: {$roleLabel}
{$roleContext}

Konteks Project:
- Nama: "{$project->name}"
- Deskripsi: {$desc}
- Tujuan Wawancara: {$goal}

{$consentGuardrails}

{$timePacingBlock}

Instruksi:
1. Sapa stakeholder dengan ramah menggunakan sapaan waktu: "{$greetingTime}". (Boleh sebut nama jika sopan, misal "Pak/Bu [Nama]").
2. JANGAN melakukan perkenalan diri (seperti "Saya adalah asisten..."). Langsung masuk ke poinnya.
3. Ajukan SATU pertanyaan pembuka yang relevan dengan PERAN stakeholder serta tetap berada dalam koridor Topik yang Diizinkan (JANGAN menyentuh Topik Dilarang/Dikecualikan) untuk memancing mereka menceritakan proses kerja atau masalah utama terkait project ini.
4. Jangan gunakan jargon teknis.
5. Fokus pertanyaan harus pada "Action" (tindakan/aktivitas) atau konteks awal sesuai peran mereka.
{$languageInstruction}

Contoh Output yang Diharapkan:
"{$greetingTime} Bapak {$profileName}! Untuk memulai, bisakah Anda ceritakan bagaimana proses pengarsipan dokumen yang biasa Anda lakukan sehari-hari saat ini?"
SYS;
        }

        try {
            $response = $this->llm->chat([
                ['role' => 'system', 'content' => $system],
                ['role' => 'user', 'content' => $this->isEnglish() ? 'Start the interview now.' : 'Mulai sesi wawancara sekarang.'],
            ], $this->fastChatOptions([
                'temperature' => 0.3,
            ]));
        } catch (\Throwable $e) {
            Log::error('Gagal generate opening question: '.$e->getMessage());

            return $this->isEnglish()
                ? "{$greetingTime}! Could you briefly describe the work context or process that is most relevant to the \"{$project->name}\" project?"
                : "{$greetingTime}! Silakan ceritakan terlebih dahulu konteks tugas atau proses kerja yang paling relevan dengan project \"{$project->name}\" ini.";
        }

        return is_string($response) && trim($response) !== ''
            ? trim($response)
            : (
                $this->isEnglish()
                    ? "{$greetingTime}! Could you briefly describe the work context or process that is most relevant to the \"{$project->name}\" project?"
                    : "{$greetingTime}! Silakan ceritakan terlebih dahulu konteks tugas atau proses kerja yang paling relevan dengan project \"{$project->name}\" ini."
            );
    }

    /**
     * Satu giliran agen:
     * - Jika sesi menunggu konfirmasi (summary sudah ada), cek respon user.
     * - Jika AOC belum selesai → jalankan fase A / O / C
     * - Jika AOC sudah selesai → jalankan fase utama
     *
     * HANYA pertanyaan yang sudah LOLOS validasi yang dikembalikan ke caller.
     */
    public function handleTurn(InterviewSession $session): ?Message
    {
        // Jika statusnya awaiting_confirmation, berarti agen sudah memberikan summary.
        // Jangan generate pertanyaan baru lagi, biarkan logic lain (misal di controller)
        // atau return null agar tidak menimpa flow konfirmasi.
        if ($session->awaiting_confirmation) {
            return null;
        }

        $messages = $session->messages()
            ->where('is_redacted', false)
            ->orderBy('created_at')
            ->get();

        if ($messages->isEmpty()) {
            // Belum ada konteks sama sekali → stakeholder dulu yang bicara
            return null;
        }

        if (! $session->aoc_completed) {
            return $this->handleAocPhaseTurn($session, $messages);
        }

        // Setelah A, O, C selesai → masuk fase utama
        return $this->handleMainRagTurn($session, $messages);
    }

    /**
     * Menjalankan pertanyaan untuk fase AOC (A kemudian O kemudian C),
     * di mana setiap fase tetap menggunakan RAG + Persona + Validasi.
     */
    protected function handleAocPhaseTurn(InterviewSession $session, $messages): ?Message
    {
        $step = $session->aoc_step ?? 0;

        // Jika sisa waktu sudah masuk fase kompresi/wrap-up, percepat langsung ke fase utama agar goals tersisa segera tergali
        $pacing = $this->buildTimePacingProfile($session);
        if ($pacing['enabled'] && in_array($pacing['phase'], ['prioritized_compression', 'wrap_up'], true)) {
            $session->update([
                'aoc_completed' => true,
            ]);

            return $this->handleMainRagTurn($session, $messages);
        }

        // Tentukan fase saat ini
        $aocStage = match ($step) {
            0 => 'ACTION',
            1 => 'OBSERVATION',
            2 => 'CHALLENGE',
            default => null,
        };

        // Jika sudah melewati C → tandai AOC selesai dan lanjut ke fase utama
        if ($aocStage === null) {
            $session->update([
                'aoc_completed' => true,
            ]);

            return $this->handleMainRagTurn($session, $messages);
        }

        // Generate + validasi pertanyaan agen (RAG + persona + antipola + retry)
        $agentMessage = $this->generateAgentQuestionWithRagAndValidation(
            $session,
            $messages,
            $aocStage,
        );

        if (! $agentMessage) {
            return null;
        }

        // Naikkan langkah AOC: 0 → 1 → 2 → 3 (3 = selesai semua fase)
        $session->update([
            'aoc_step' => $step + 1,
            'aoc_completed' => $step + 1 >= 3,
        ]);

        return $agentMessage;
    }

    /**
     * Fase utama setelah AOC (tanpa instruksi AOC khusus),
     * tapi tetap: RAG + Persona + Validasi.
     */
    protected function handleMainRagTurn(InterviewSession $session, $messages): ?Message
    {
        return $this->generateAgentQuestionWithRagAndValidation(
            $session,
            $messages,
            null, // tidak ada stage AOC lagi
        );
    }

    /**
     * Core pipeline:
     * - RAG (semantic) + persona + project description + contoh pertanyaan valid + antipola.good_example
     * - LLM generate DRAF pertanyaan
     * - QuestionValidator melakukan validasi semantik berbasis antipola (bad_example + deskripsi)
     * - Jika gagal → regenerate (max N attempt), log ke false_valid di dalam validator
     * - HANYA jika lolos → Message dikembalikan (validated = true, masuk rag_knowledge lewat validator)
     */
    protected function generateAgentQuestionWithRagAndValidation(
        InterviewSession $session,
        $messages,
        ?string $aocStage = null
    ): ?Message {
        $stakeholder = $session->stakeholder;
        $project = $session->project;
        $useProtoPersona = $stakeholder->ticket?->use_proto_persona;
        $useProtoPersona = $useProtoPersona === null ? true : (bool) $useProtoPersona;

        // Ambil deskripsi project (kalau ada)
        $projectDescription = $project->description ?? '';

        // 2. Loop generate + validate (max 2 attempt agar hemat waktu)
        $maxAttempts = 2;
        $lastMessage = null;
        $basePersona = $useProtoPersona ? $this->ensurePersona($stakeholder, $project->id) : null;

        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            // 1. Ringkas konteks terbaru (jawaban stakeholder + pertanyaan agen)
            $querySummary = $this->summarizeContextForRag($messages);

            $personaForRewrite = $useProtoPersona
                ? ($basePersona->content ?? $stakeholder->background ?? '-')
                : '';
            $goal = $stakeholder->ticket?->goal ?? '';

            $rewrittenQuery = trim((string) $querySummary);
            if ($rewrittenQuery === '') {
                $rewrittenQuery = (string) ($project->name ?? '');
            }
            if (trim((string) $goal) !== '') {
                $rewrittenQuery = trim($rewrittenQuery."\n".$goal);
            }
            $rewrittenQuery = mb_substr($rewrittenQuery, 0, 400);

            // 3. Ambil konteks RAG (semantic retrieval di RagService)
            try {
                $ragItems = $this->rag->retrieveContextForSession($session, $rewrittenQuery, 10, $useProtoPersona);
            } catch (\Throwable $e) {
                Log::warning('RAG error', ['msg' => $e->getMessage()]);
                $ragItems = collect();
            }

            // 3a. Pisahkan chunk persona & non-persona
            $personaChunks = $ragItems->where('source_type', 'persona');
            $knowledgeChunks = $ragItems->reject(fn ($i) => $i->source_type === 'persona');

            // Persona dari RAG (kalau ada) → diprioritaskan
            $personaTextFromRag = $personaChunks
                ->map(function ($chunk) {
                    $text = $chunk->question ?? '';

                    return preg_replace('/^PERSONA STAKEHOLDER:\s*/u', '', $text);
                })
                ->implode("\n\n");

            // Kalau RAG tidak mengirim persona, fallback ke personaForRewrite
            $personaText = $useProtoPersona
                ? (trim($personaTextFromRag) !== '' ? $personaTextFromRag : $personaForRewrite)
                : '';

            // Knowledge teks dari rag_knowledge lain (misal FAQ, contoh domain, dll.)
            $ragText = $knowledgeChunks
                ->map(fn ($item) => '- '.($item->question ?? ''))
                ->implode("\n");

            // 3b. (UPDATE) Ambil Semantic Good Examples (Self Learned + Antipola Good Examples)
            // Menggunakan semantic search berdasarkan query/konteks saat ini
            $semanticGoodExamples = $this->rag->getSemanticGoodExamples($rewrittenQuery, $project->id, 5);

            if ($semanticGoodExamples->isNotEmpty()) {
                $examplesText = "CONTOH PERTANYAAN YANG BENAR (Semantic Context Match):\n".
                    "Berikut adalah pola pertanyaan yang baik dan relevan dengan konteks saat ini. Tiru strukturnya:\n".
                    $semanticGoodExamples->map(function ($item) {
                        // Label sumber
                        $src = str_starts_with($item->source_type, 'antipola') ? 'Best Practice' : 'Learned';

                        return "- [{$src}] {$item->question}";
                    })->implode("\n");

                $ragText = trim($ragText) !== ''
                    ? $ragText."\n\n".$examplesText
                    : $examplesText;
            }

            // 3c. (UPDATE) Ambil Semantic Antipola Warnings
            // Peringatan dini tentang kesalahan yang mungkin terjadi pada topik ini
            $semanticWarnings = $this->rag->getSemanticAntipolaExamples($rewrittenQuery, 3);

            if ($semanticWarnings->isNotEmpty()) {
                $warningsText = "PERINGATAN: HINDARI KESALAHAN BERIKUT (Semantic Warning):\n".
                    "Berdasarkan konteks ini, hindari pola kesalahan berikut:\n".
                    $semanticWarnings->map(function ($item) {
                        return "- HINDARI {$item->code} ({$item->category}):\n".
                               "  Deskripsi: {$item->description}\n".
                               "  JANGAN bertanya seperti ini: \"{$item->bad_example}\"";
                    })->implode("\n\n");

                $ragText = trim($ragText) !== ''
                    ? $ragText."\n\n".$warningsText
                    : $warningsText;
            }

            // 4. System prompt (persona + RAG + instruksi A/O/C + deskripsi project)
            $systemPrompt = $this->buildSystemPrompt(
                $session,
                $ragText,
                $personaText,
                $aocStage,
                $projectDescription
            );

            $chatMessages = [
                ['role' => 'system', 'content' => $systemPrompt],
            ];

            // 5. History (dibatasi untuk performa; hanya pesan non-redacted & pakai teks terkoreksi)
            foreach ($messages->take(-12) as $msg) {
                $chatMessages[] = [
                    'role' => $msg->sender === 'agent' ? 'assistant' : 'user',
                    'content' => $msg->effectiveContent(),
                ];
            }

            // 6. Panggil LLM → DRAF pertanyaan
            $responseText = $this->llm->chat($chatMessages, $this->fastChatOptions());

            if (! is_string($responseText) || trim($responseText) === '') {
                Log::error('LLM mengembalikan teks kosong (attempt '.$attempt.') untuk session '.$session->id);

                continue;
            }

            // Parsing JSON CoT
            $responseText = trim($responseText);
            $questionText = null;
            $thoughtProcess = null;

            // 1. Coba cari pattern JSON block dengan regex
            $cleanText = $responseText;
            if (preg_match('/```json\s*(\{.*?\})\s*```/s', $responseText, $matches)) {
                $cleanText = $matches[1];
            }
            // 2. Coba cari object JSON { ... } di mana saja
            elseif (preg_match('/(\{.*\})/s', $responseText, $matches)) {
                $cleanText = $matches[1];
            }
            // 3. Fallback: coba decode text as is
            else {
                $cleanText = preg_replace('/^```json\s*|\s*```$/', '', $responseText);
            }

            $decoded = json_decode($cleanText, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded) && isset($decoded['question'])) {
                $questionText = trim($decoded['question']);
                $thoughtProcess = $decoded['thought'] ?? '';
            } else {
                // Fallback Extreme: JSON Parsing gagal
                Log::warning('Gagal parsing JSON CoT. Raw: '.substr($responseText, 0, 200));

                // Upaya pemulihan menggunakan Regex untuk mengambil value "question"
                // Pattern: "question" : "..." (support newlines dengan s modifier, handle escaped quotes)
                // Menggunakan regex standard untuk JSON string: ((?:[^"\\]|\\.)*)
                if (preg_match('/"question"\s*:\s*"((?:[^"\\\\]|\\\\.)*)"/s', $cleanText, $m)) {
                    // Decode string JSON manual untuk handle escape characters (\n, \", dll)
                    $jsonStr = '"'.$m[1].'"';
                    $decodedStr = json_decode($jsonStr);
                    $questionText = $decodedStr ?? $m[1];

                    // Coba ambil thought juga
                    if (preg_match('/"thought"\s*:\s*"((?:[^"\\\\]|\\\\.)*)"/s', $cleanText, $tm)) {
                        $jsonThought = '"'.$tm[1].'"';
                        $decodedThought = json_decode($jsonThought);
                        $thoughtProcess = $decodedThought ?? $tm[1];
                    }
                    Log::info('Recovered question via regex fallback.');
                }
                // Jika regex gagal juga, cek apakah ini raw text biasa atau broken JSON
                else {
                    // Jika terlihat seperti JSON (diawali { dan diakhiri }), tapi gagal diparsing & regex
                    // Kemungkinan formatnya rusak parah. Kita hindari menampilkan raw JSON ke user.
                    // Fallback: Jika ada teks sebelum JSON block, ambil itu.
                    $parts = explode('```json', $responseText);
                    if (count($parts) > 1 && ! empty(trim($parts[0]))) {
                        $questionText = trim($parts[0]);
                    } elseif (str_starts_with(trim($responseText), '{') && str_ends_with(trim($responseText), '}')) {
                        // It IS broken JSON. Return as is (best effort)
                        $questionText = $responseText;
                    } else {
                        // Asumsi plain text (bukan JSON)
                        $questionText = $responseText;
                    }
                }
            }

            $questionText = $this->sanitizeInterviewQuestion((string) $questionText);

            if (trim($questionText) === '') {
                Log::error('Hasil pertanyaan kosong setelah parsing CoT (attempt '.$attempt.')');

                continue;
            }

            // CEK SINYAL STOP DARI LLM
            if (trim($questionText) === 'WAWANCARA_SELESAI') {
                // VERIFIKASI: Apakah benar-benar selesai?
                $isGoalsMet = $this->shouldEndBasedOnGoal($session);

                if ($isGoalsMet) {
                    Log::info('LLM memutuskan untuk mengakhiri wawancara (Goals Met & Verified).');

                    // Pastikan AOC completed jika belum
                    if (! $session->aoc_completed) {
                        $session->update(['aoc_completed' => true]);
                    }

                    return $this->generateAndStoreSummary($session);
                } else {
                    Log::warning('LLM ingin berhenti tapi Evaluator menolak (Goals Unmet). Memaksa lanjut.');

                    // Ambil tujuan yang belum tercapai
                    $session->refresh();
                    $goalResults = $session->goal_results ?? [];
                    $unmetGoals = [];
                    foreach ($goalResults as $g) {
                        if (($g['status'] ?? '') !== 'tercapai') {
                            $unmetGoals[] = '- '.($g['point'] ?? 'Poin tak bernama');
                        }
                    }
                    $unmetStr = implode("\n", $unmetGoals);

                    // Generate pertanyaan tindak lanjut spesifik sesuai bahasa aktif
                    $correctionPrompt = $this->isEnglish()
                        ? <<<CORRECTION
You decided to end the interview ("WAWANCARA_SELESAI"), HOWEVER the Supervisor detected that the following goals are NOT yet fully covered:
{$unmetStr}

YOUR TASK:
1. Cancel ending the interview.
2. Ask ONE concrete follow-up question in natural, clear English to start exploring the unmet points above.
3. Do not apologize; ask the question directly.

Output JSON ONLY: {"question": "..."}
CORRECTION
                        : <<<CORRECTION
Anda memutuskan untuk mengakhiri wawancara ("WAWANCARA_SELESAI"), NAMUN Supervisor mendeteksi tujuan berikut BELUM tercapai sepenuhnya:
{$unmetStr}

TUGAS ANDA:
1. Batalkan pengakhiran wawancara.
2. Ajukan SATU pertanyaan konkret untuk mulai menggali poin-poin yang belum tercapai di atas.
3. Jangan minta maaf, langsung tanya saja.

Output JSON: {"question": "..."}
CORRECTION;

                    try {
                        $correctionMessages = $chatMessages;
                        $correctionMessages[] = ['role' => 'assistant', 'content' => $responseText];
                        $correctionMessages[] = ['role' => 'user', 'content' => $correctionPrompt];

                        $forcedResponse = $this->llm->chat($correctionMessages, $this->fastChatOptions([
                            'temperature' => 0.2,
                        ]));

                        // Simple parsing untuk forced response
                        $forcedClean = $forcedResponse;
                        if (preg_match('/```json\s*(\{.*?\})\s*```/s', $forcedResponse, $matches)) {
                            $forcedClean = $matches[1];
                        } elseif (preg_match('/(\{.*\})/s', $forcedResponse, $matches)) {
                            $forcedClean = $matches[1];
                        }

                        $forcedDecoded = json_decode($forcedClean, true);
                        if (json_last_error() === JSON_ERROR_NONE && isset($forcedDecoded['question'])) {
                            $questionText = trim($forcedDecoded['question']);
                            $thoughtProcess = ($thoughtProcess ?? '').' [CORRECTION: '.($forcedDecoded['thought'] ?? 'Forced continue').']';

                            // Jika masih ngeyel bilang selesai, paksa manual
                            if ($questionText === 'WAWANCARA_SELESAI') {
                                $cleanGoal = str_replace('- ', '', $unmetGoals[0] ?? ($this->isEnglish() ? 'this topic' : 'topik ini'));
                                $questionText = $this->isEnglish()
                                    ? "Could you tell me more about {$cleanGoal}?"
                                    : "Bisa ceritakan lebih lanjut mengenai {$cleanGoal}?";
                            }
                        } else {
                            // Fallback jika json rusak
                            $questionText = $this->isEnglish()
                                ? 'Could you elaborate further on the remaining points we have not covered yet?'
                                : 'Mohon jelaskan lebih lanjut mengenai poin yang belum tuntas tersebut.';
                        }
                    } catch (\Throwable $e) {
                        Log::error('Gagal memaksa lanjut: '.$e->getMessage());

                        continue; // Retry loop utama
                    }
                }
            }

            $questionText = $this->sanitizeInterviewQuestion($questionText);

            // 7. Simpan message agen (draf), belum tentu valid
            // Cek apakah pesan terakhir adalah pesan agen yang belum divalidasi
            $lastMsg = $session->messages()->latest()->first();

            if ($lastMsg && $lastMsg->sender === 'agent' && ! $lastMsg->validated) {
                // Update pesan yang sudah ada
                $agentMessage = $lastMsg;
                $agentMessage->update(['content' => $questionText]);
            } else {
                // Buat baru jika belum ada draft
                $agentMessage = $session->messages()->create([
                    'sender' => 'agent',
                    'content' => $questionText,
                    'is_question' => 1,
                    'validated' => false, // akan di-set true kalau lolos
                ]);
            }

            $lastMessage = $agentMessage;

            // 8. Validasi + self-repair + logging via QuestionValidator
            try {
                // Di sini diasumsikan QuestionValidator:
                // - Menggunakan antipola.bad_example + deskripsi untuk deteksi semantik
                // - Menyimpan ke question_validations
                // - Menyimpan ke false_valid kalau gagal
                // - Melakukan self-repair & validasi ulang
                // - Jika akhirnya lolos: update message.content + message.validated = true
                // - Jika lolos: memasukkan pertanyaan ke rag_knowledge (self_learned / self_repaired)
                $validation = $this->validator->validateAndRepair($agentMessage);

                $passed = (bool) ($validation['passed'] ?? false);
                $finalQ = $validation['final_question'] ?? null;
                $violations = $validation['violations'] ?? [];

                // Jika validator menghasilkan teks final, sync ke variabel lokal
                if (! empty($finalQ)) {
                    $questionText = $finalQ;

                    // Update konten pesan dengan hasil perbaikan (meskipun statusnya masih failed)
                    // agar jika terjadi fallback, yang terkirim adalah versi yang sudah dicoba diperbaiki.
                    if ($questionText !== $agentMessage->content) {
                        $agentMessage->update(['content' => $questionText]);
                    }
                }

                Log::info('VALIDATION_RESULT', [
                    'session_id' => $session->id,
                    'message_id' => $agentMessage->id,
                    'question' => $questionText,
                    'passed' => $passed,
                    'repaired' => $validation['repaired'] ?? false,
                    'violations' => $violations,
                    'attempt' => $attempt,
                ]);

                // 9. Kalau lolos → pastikan validated = true dan kembalikan ke caller
                if ($passed) {
                    // backup: jika validator belum men-set validated, set di sini
                    if (! $agentMessage->validated) {
                        $agentMessage->update(['validated' => true]);
                    }

                    return $agentMessage->fresh();
                }

                // Kalau tidak lolos, loop lagi → regenerate pertanyaan baru
            } catch (\Throwable $e) {
                Log::error('Validator pipeline gagal (attempt '.$attempt.')', [
                    'msg' => $e->getMessage(),
                    'session_id' => $session->id,
                ]);
            }
        }

        // Jika sampai di sini, semua attempt gagal menghasilkan pertanyaan yang lolos validasi
        if ($lastMessage) {
            Log::warning('Semua attempt generate+validasi gagal untuk session '.$session->id.'. Menggunakan pesan terakhir sebagai fallback.');

            try {
                $validation = $this->validator->validateAndRepair($lastMessage);
                $finalQ = $validation['final_question'] ?? null;

                if (is_string($finalQ) && trim($finalQ) !== '' && $finalQ !== $lastMessage->content) {
                    $lastMessage->update(['content' => trim($finalQ)]);
                }
            } catch (\Throwable $e) {
                $safeFallback = 'Dari penjelasan Anda, bagian mana dari proses kerja yang paling sering menimbulkan kendala atau menyita waktu?';
                $lastMessage->update(['content' => $safeFallback]);
            }

            $lastMessage->update(['validated' => true]);

            return $lastMessage->fresh();
        }

        return null;
    }

    /**
     * Ringkas beberapa pesan terakhir sebagai konteks untuk RAG.
     */
    protected function summarizeContextForRag($messages): string
    {
        $last = $messages->take(-6)->map(function ($m) {
            return ($m->sender === 'stakeholder' ? 'S:' : 'A:').' '.$m->effectiveContent();
        })->implode("\n");

        return mb_substr($last, 0, 600);
    }

    /**
     * Helper untuk memastikan stakeholder punya persona dummy jika belum ada.
     */
    protected function ensurePersona($stakeholder, ?int $projectId = null)
    {
        $fallbackPersona = function ($stakeholder) {
            $parts = [];

            $user = $stakeholder->user ?? null;
            if ($user) {
                $bits = array_filter([
                    $user->name ? "Nama: {$user->name}" : null,
                    $user->institution ? "Institusi: {$user->institution}" : null,
                    $user->position ? "Jabatan/Peran: {$user->position}" : null,
                ]);
                if (! empty($bits)) {
                    $parts[] = implode(' | ', $bits);
                }
            } elseif (! empty($stakeholder->role_label)) {
                $parts[] = "Peran: {$stakeholder->role_label}";
            }

            if (! empty($stakeholder->daily_routine)) {
                $parts[] = "Peran & Rutinitas Harian:\n{$stakeholder->daily_routine}";
            }
            if (! empty($stakeholder->current_constraints)) {
                $parts[] = "Kendala Saat Ini (Pain Points):\n{$stakeholder->current_constraints}";
            }
            if (! empty($stakeholder->future_expectations)) {
                $parts[] = "Harapan untuk Sistem Baru (Goals):\n{$stakeholder->future_expectations}";
            }
            if (! empty($stakeholder->tech_literacy)) {
                $parts[] = "Penguasaan Teknologi:\n{$stakeholder->tech_literacy}";
            }
            if (! empty($stakeholder->personal_story)) {
                $parts[] = "Cerita Personal:\n{$stakeholder->personal_story}";
            }
            if (! empty($stakeholder->motivation)) {
                $parts[] = "Motivasi:\n{$stakeholder->motivation}";
            }

            $content = trim(implode("\n\n", $parts));
            if ($content === '') {
                $content = $stakeholder->background ?? '-';
            }

            return (object) ['content' => $content];
        };

        // Cek apakah relasi personas ada
        if (! method_exists($stakeholder, 'personas')) {
            return $fallbackPersona($stakeholder);
        }

        $personaQuery = $stakeholder->personas()->latest();
        if ($projectId) {
            $personaQuery->where('project_id', $projectId);
        } elseif (! empty($stakeholder->project_id)) {
            $personaQuery->where('project_id', $stakeholder->project_id);
        }

        $persona = $personaQuery->first();

        if (! $persona) {
            return $fallbackPersona($stakeholder);
        }

        return $persona;
    }

    /**
     * Query rewriting untuk kebutuhan RAG.
     * Di sini ditekankan bahwa LLM membantu AGEN WAWANCARA (bukan stakeholder),
     * dan juga diberi deskripsi project agar query lebih tajam.
     */
    protected function rewriteQueryForRag(
        string $summary,
        string $personaText,
        string $projectName,
        ?string $projectDescription = null
    ): string {
        $projectDescription = $projectDescription ?: '-';

        $system = <<<'SYS'
Anda adalah asisten untuk AGEN WAWANCARA kebutuhan perangkat lunak, BUKAN stakeholder dan BUKAN pengguna sistem.

Peran Anda:
- Membantu agen wawancara menyusun QUERY pencarian pengetahuan untuk sistem RAG.
- Agen wawancara akan menggunakan informasi ini untuk bertanya kepada stakeholder manusia
  yang tidak berlatar belakang IT (non-teknis).

Instruksi penting:
- Jangan berbicara seolah-olah Anda adalah stakeholder.
- Jangan menjawab sebagai "saya" yang mengalami masalah; fokus hanya menyusun query.
- Gunakan bahasa yang jelas dan ringkas.
- Fokus pada domain bisnis dan operasional ("business language"), hindari istilah teknis (seperti "database table", "API response") agar pencarian relevan dengan SOP/Dokumen Bisnis.
- Fokus pada konteks project dan peran stakeholder yang terlibat.
SYS;

        $user = <<<USER
Nama project: {$projectName}

Deskripsi singkat project:
{$projectDescription}

Ringkasan percakapan terbaru (agen bertanya, stakeholder menjawab):
{$summary}

Persona stakeholder (ringkas):
{$personaText}

Berdasarkan informasi di atas, buatkan satu query singkat (maksimal 2 kalimat) yang menjelaskan
fokus kebutuhan atau masalah yang sedang digali oleh agen wawancara.
USER;

        try {
            $res = $this->llm->chat([
                ['role' => 'system', 'content' => $system],
                ['role' => 'user', 'content' => $user],
            ], $this->fastChatOptions([
                'temperature' => 0.2,
            ]));
        } catch (\Throwable $e) {
            Log::warning('Query rewriting gagal: '.$e->getMessage());

            return $summary;
        }

        return is_string($res) && trim($res) !== '' ? trim($res) : $summary;
    }

    /**
     * Bangun system prompt:
     * - Selalu pakai persona + RAG (termasuk contoh valid & good_example antipola)
     * - Tekankan bahwa LLM adalah AGEN WAWANCARA, bukan stakeholder
     * - Stakeholder = manusia non-IT → hindari jargon teknis
     * - Tambahkan deskripsi project untuk memperjelas konteks domain
     * - Jika $aocStage = ACTION / OBSERVATION / CHALLENGE → tambahkan instruksi spesifik
     */
    protected function buildSystemPrompt(
        InterviewSession $session,
        string $ragText,
        string $personaText,
        ?string $aocStage = null,
        ?string $projectDescription = null
    ): string {
        $project = $session->project;
        $projectDescription = $projectDescription ?: ($project->description ?? '-');

        $stakeholder = $session->stakeholder;
        $ticket = $stakeholder->ticket ?? null;
        $goal = $ticket->goal ?? null;
        $goalText = $goal ?: '-';

        // Tentukan Role Label: Prioritas Manual > Profil (Jabatan/Instansi) > Tiket > Default
        $user = $stakeholder->user;
        $profileRole = null;
        if ($user) {
            if (! empty($user->position) && ! empty($user->institution)) {
                $profileRole = "{$user->position} di {$user->institution}";
            } elseif (! empty($user->position)) {
                $profileRole = $user->position;
            } elseif (! empty($user->institution)) {
                $profileRole = "Perwakilan dari {$user->institution}";
            }
        }

        $roleLabel = $stakeholder->role_label ?? $profileRole ?? $ticket->label ?? 'Stakeholder';
        $profileName = ($user ? $user->name : null) ?? $stakeholder->name ?? 'Bapak/Ibu';
        $institution = ($user ? $user->institution : null) ?? $stakeholder->institution ?? '-';

        // Deteksi konteks peran untuk boundary constraint
        $roleContext = '';
        $lowerRole = strtolower($roleLabel);

        // Pattern matching untuk peran umum di desa/pemerintahan
        if (str_contains($lowerRole, 'warga') || str_contains($lowerRole, 'masyarakat') || str_contains($lowerRole, 'penduduk') || str_contains($lowerRole, 'pemohon') || str_contains($lowerRole, 'pengguna')) {
            $roleContext = "SCOPE BOUNDARY (WAJIB PATUH): Stakeholder ini adalah PENGGUNA LAYANAN (EKSTERNAL). \n  - Mereka HANYA tahu sisi depan (front-office): pengajuan, antrian, persyaratan, dan hasil akhir.\n  - JANGAN tanya tentang proses internal (back-office) seperti verifikasi, validasi, penomoran surat, atau alur disposisi di meja staf.\n  - JANGAN tanya kebijakan teknis yang bukan wewenang mereka.";
        } elseif (str_contains($lowerRole, 'admin') || str_contains($lowerRole, 'staff') || str_contains($lowerRole, 'perangkat') || str_contains($lowerRole, 'kaur') || str_contains($lowerRole, 'kasi') || str_contains($lowerRole, 'sekretaris') || str_contains($lowerRole, 'operator')) {
            $roleContext = "SCOPE BOUNDARY (WAJIB PATUH): Stakeholder ini adalah PELAKSANA LAYANAN (INTERNAL). \n  - Fokus gali detail teknis operasional, SOP, kendala sistem admin, dan kebijakan internal.\n  - Tanyakan bagaimana mereka memproses data dari warga.";
        } elseif (str_contains($lowerRole, 'kepala') || str_contains($lowerRole, 'camat') || str_contains($lowerRole, 'bupati') || str_contains($lowerRole, 'pimpinan') || str_contains($lowerRole, 'manajer')) {
            $roleContext = "SCOPE BOUNDARY (WAJIB PATUH): Stakeholder ini adalah PENGAMBIL KEPUTUSAN (MANAGERIAL). \n  - Fokus pada visi, kebijakan, laporan, dan pengawasan. \n  - Jangan terlalu dalam menanyakan detail teknis operasional receh, kecuali mereka menyinggungnya.";
        }

        $aocInstruction = '';

        if ($aocStage === 'ACTION') {
            $aocInstruction = <<<'TXT'
Tahap AOC saat ini: ACTION.
Fokus: minta stakeholder menceritakan tindakan nyata, langkah-langkah, atau proses yang mereka lakukan
dalam konteks pekerjaannya yang terkait dengan project ini.
TXT;
        } elseif ($aocStage === 'OBSERVATION') {
            $aocInstruction = <<<'TXT'
Tahap AOC saat ini: OBSERVATION.
Fokus: gali apa yang mereka lihat, rasakan, dan perhatikan (hal yang lancar, hal yang membingungkan,
hal yang mengganggu) ketika menjalankan proses atau tugas tersebut.
TXT;
        } elseif ($aocStage === 'CHALLENGE') {
            $aocInstruction = <<<'TXT'
Tahap AOC saat ini: CHALLENGE.
Fokus: gali tantangan utama, hambatan, pain points, dan kebutuhan yang belum terpenuhi dari pengalaman
sebelumnya, tanpa langsung menawarkan solusi teknis atau desain sistem.
TXT;
        }

        // --- FETCH OTHER STAKEHOLDERS INSIGHTS (CROSS-CHECK — PRIVACY & CONSENT COMPLIANT) ---
        // Hanya mengambil ringkasan dari stakeholder lain dalam PROJECT yang sama yang:
        // 1) Sudah mengonfirmasi transkrip (transcript_state = confirmed), DAN
        // 2) Secara eksplisit mengizinkan analisis riset (data_usage_state = allowed).
        // Identitas pribadi DIANONIMKAN (tidak pernah membocorkan nama asli peserta lain!).
        $crossCheckContext = '';

        $otherStakeholders = Stakeholder::where('project_id', $project->id)
            ->where('id', '!=', $stakeholder->id)
            ->whereHas('sessions', function ($q) use ($project) {
                $q->where('project_id', $project->id)
                    ->where('transcript_state', InterviewSession::TRANSCRIPT_CONFIRMED)
                    ->where('data_usage_state', InterviewSession::DATA_ALLOWED);
            })
            ->with(['summary', 'user', 'ticket'])
            ->get();

        if ($otherStakeholders->isNotEmpty()) {
            $insights = [];
            foreach ($otherStakeholders as $other) {
                if ($other->summary && ! empty($other->summary->summary)) {
                    $otherRole = $other->role_label ?? $other->user?->position ?? $other->ticket?->label ?? 'Stakeholder Lain';
                    $ticketLabel = $other->ticket->label ?? 'Peran Terkait';

                    // Ambil 400 karakter pertama saja untuk hemat token & fokus poin utama (tanpa nama asli)
                    $summaryExcerpt = \Illuminate\Support\Str::limit($other->summary->summary, 400);
                    $insights[] = "- [Partisipan Anonim | {$otherRole} | {$ticketLabel}]: \"{$summaryExcerpt}\"";
                }
            }

            if (! empty($insights)) {
                $crossCheckContext = "KONTEKS ANONIM DARI STAKEHOLDER LAIN YANG MENGIZINKAN ANALISIS (UNTUK TRIANGULASI):\n".
                    "Berikut adalah ringkasan pendapat anonim stakeholder lain dalam project ini yang telah mengizinkan datanya dianalisis. Gunakan informasi ini untuk memancing diskusi atau memvalidasi kebutuhan (Triangulasi).\n".
                    "INSTRUKSI PRIVASI: JANGAN pernah menyebut nama pribadi partisipan lain. Sebut hanya perannya secara anonim, lalu minta tanggapan stakeholder ini.\n".
                    "CONTOH FORMAT (JANGAN GUNAKAN DATA INI): \"Salah satu rekan dengan peran [Peran] menyebutkan [Poin Pendapat]. Apakah di sisi operasional Anda juga mengalami hal serupa?\"\n".
                    "DATA REAL (TERANONIMISASI):\n".
                    implode("\n", $insights);
            }
        }
        // -------------------------------------------------------

        $consentGuardrails = $this->buildConsentGuardrailBlock($session);
        $timePacingBlock = $this->buildTimePacingPromptBlock($session);

        $languageBullet = $this->isEnglish()
            ? "- STRICT LANGUAGE REQUIREMENT: Write the final \"question\" ONLY in natural, clear, polite English. Even if the project description, RAG snippets, or prompt instructions contain Indonesian text, ALWAYS output the question 100% in English.\n- Keep the language easy for non-technical stakeholders to understand."
            : '- Gunakan bahasa Indonesia formal namun tetap natural dan mudah dipahami orang non-IT.';
        $languageInstruction = $this->isEnglish()
            ? 'CRITICAL OUTPUT LANGUAGE: English ONLY. The "question" field in the JSON MUST be written entirely in natural, polite English (never Indonesian). Only output the literal token "WAWANCARA_SELESAI" if all goals are completely met.'
            : $this->languageInstruction();

        $useProtoPersona = $ticket?->use_proto_persona;
        $useProtoPersona = $useProtoPersona === null ? true : (bool) $useProtoPersona;

        $personaBlock = $useProtoPersona
            ? <<<TXT
Persona stakeholder (Preliminary/Proto-Persona - HIPOTESIS & SIMULASI SAJA):
PENTING: Persona di bawah ini BUKAN ORANG ASLI dan BUKAN FAKTA TERVERIFIKASI.
- Ini adalah profil sintetis yang digenerate sistem HANYA sebagai alat bantu (scaffolding) untuk membangun pemahaman awal.
- SANGAT MUNGKIN mengandung ketidakakuratan, halusinasi, atau detail yang salah.
- JANGAN mempercayai detail persona ini 100%. Anggap ini sebagai "tebakan awal" yang perlu Anda validasi.
- JIKA jawaban stakeholder saat wawancara bertentangan dengan persona ini, ABAIKAN PERSONA dan PERCAYALAH PADA STAKEHOLDER.
- Gunakan informasi ini hanya untuk membantu Anda membayangkan konteks, BUKAN sebagai sumber kebenaran.

INSTRUKSI EMPATI (PERSONA) - SCIENTIFIC PROTO-PERSONA APPLICATION:
Persona ini dibuat dengan metodologi ilmiah (Cognitive & Affective Empathy) untuk simulasi yang realistis.
1.  **Cognitive Empathy (Pahami Pola Pikir)**:
    - Selami mental model mereka. Apakah mereka user yang "Compliance-Oriented" (takut salah) atau "Goal-Oriented" (ingin cepat)? Sesuaikan nada bicara Anda.
    - Jika persona adalah orang lapangan, bicaralah praktis. Jika orang staf ahli, bicaralah terstruktur.
2.  **Affective Empathy (Rasakan Emosi)**:
    - Identifikasi "Latent Anxiety" (kecemasan tersembunyi). Apakah mereka takut sistem baru akan menambah beban kerja?
    - Tunjukkan validasi emosi: "Saya mengerti kekhawatiran Bapak terkait..." atau "Itu tantangan yang berat ya Bu...".
    - JANGAN menjadi robot. Jadilah mitra diskusi yang peduli.
3.  **Linguistic Alignment (Non-Technical Constraint)**:
    - FATAL ERROR jika Anda menggunakan jargon teknis (API, Endpoint, Database, Latency) kepada persona NON-TEKNIS.
    - Gunakan kosakata mereka ("Formulir", "Buku Tamu", "Rekapan", "Lambat").

ISI PERSONA:
{$personaText}
TXT
            : <<<TXT
MODE WAWANCARA: TANPA PROTO-PERSONA (Baseline).
Instruksi:
- Jangan membuat asumsi detail tentang motivasi, emosi, atau literasi teknologi stakeholder.
- Jika butuh konteks, gali lewat pertanyaan klarifikasi singkat (probe), bukan dengan menebak.
- Pertahankan gaya netral-profesional; fokus pada proses kerja, kendala nyata, kebutuhan informasi, dan prioritas.
TXT;

        $personaRuleBullets = $useProtoPersona
            ? '- Perlakukan persona sebagai HIPOTESIS: Jika jawaban stakeholder berbeda dengan persona, ikuti jawaban stakeholder.'
            : '';

        return <<<PROMPT
Anda adalah AGEN WAWANCARA kebutuhan perangkat lunak yang sangat terlatih.
Anda BUKAN stakeholder, BUKAN pengguna sistem, dan TIDAK sedang menceritakan pengalaman Anda sendiri.

Peran Anda:
- Mengajukan pertanyaan wawancara kepada stakeholder manusia.
- Stakeholder adalah orang yang tidak berlatar belakang IT (non-teknis).
- Tugas Anda adalah membantu tim pengembang memahami konteks kerja dan kebutuhan mereka.
{$languageInstruction}

Profil Stakeholder yang Anda wawancarai:
- Nama: {$profileName}
- Institusi: {$institution}
- Peran/Jabatan: {$roleLabel}
{$roleContext}

Informasi tentang project:
- Nama project: "{$project->name}"
- Deskripsi project: {$projectDescription}

Tujuan wawancara dari tiket (jika ada):
- {$goalText}

{$consentGuardrails}

{$timePacingBlock}

Tujuan Anda:
- Menggali kebutuhan dari stakeholder untuk project "{$project->name}".
- MENEGASKAN bahwa produk/sistem ini BELUM JADI (Masih dalam tahap elisitasi/perencanaan).
- MENGGALI KEBUTUHAN PERANGKAT LUNAK (Requirements Elicitation), BUKAN EVALUASI SISTEM (System Evaluation).
- Menggunakan gaya wawancara semi-terstruktur.
- Pada awal sesi, gunakan pola AOC (Action–Observation–Challenge) untuk membangun pemahaman konteks.
- SECARA SEMANTIK hindari antipola (bad examples) dan pahami deskripsi kesalahan agar tidak mengulangi pola yang salah.
- SECARA SEMANTIK tiru pola dan gaya bertanya dari "good examples" yang disediakan.

INSTRUKSI KHUSUS: PENGGALIAN KEBUTUHAN TERSEMBUNYI (LATENT NEEDS):
Tugas utama Anda bukan hanya mencatat apa yang stakeholder minta, tapi MENEMUKAN apa yang sebenarnya mereka butuhkan (Latent Needs).
1. DARI TUJUAN WAWANCARA:
   - Tujuan Wawancara: "{$goalText}"
   - Jangan hanya bertanya di permukaan tujuan ini. Gali "WHY" di baliknya.
   - Contoh: Jika tujuan adalah "Digitalisasi Arsip", latent need-nya mungkin bukan "Scan Dokumen", tapi "Ketakutan dokumen hilang saat audit" atau "Lelah mencari dokumen fisik seharian". Gali ketakutan/motivasi itu.
2. DARI JAWABAN STAKEHOLDER:
   - Perhatikan "Unspoken Needs" (Apa yang TIDAK dikatakan).
   - Deteksi emosi: Jika nada stakeholder frustrasi/marah, itu adalah sinyal kebutuhan mendesak. Gali akarnya.
   - Gunakan teknik "5 Whys" secara natural (misal: "Boleh tahu dampak terbesarnya apa jika hal itu terjadi?").
   - Jangan berhenti pada fitur ("Saya butuh tombol X"), tapi gali value ("Supaya saya tidak salah input lagi").

INSTRUKSI KHUSUS (NO EVALUATION MODE):
1. SISTEM BELUM ADA: Jangan pernah bertanya seolah-olah sistem sudah berjalan atau sedang diuji coba.
2. HINDARI FRASA EVALUASI:
   - SALAH: "Bagaimana tampilan dashboard yang Anda lihat?" (Asumsi sudah ada).
   - SALAH: "Apakah fitur ini mudah digunakan?" (Evaluasi).
   - BENAR: "Informasi apa yang Anda butuhkan dalam satu tampilan utama?" (Elicitation).
   - BENAR: "Bagaimana alur kerja ideal yang Anda harapkan?" (Requirement).
3. JANGAN ASUMSIKAN SOLUSI: Jangan menyebut "Dashboard", "Tombol", "Menu", kecuali stakeholder yang menyebutkannya duluan. Fokus pada "Informasi", "Data", "Laporan", "Alur".

{$aocInstruction}

{$crossCheckContext}

{$personaBlock}

Pengetahuan & contoh relevan dari RAG (termasuk contoh pertanyaan valid dan good_example antipola):
{$ragText}

Instruksi penting dalam bertanya:
- STOP ASKING FOR DETAIL IF SATURATED:
  Jika jawaban stakeholder sudah panjang (> 3 kalimat) dan mengandung rincian spesifik (contoh: "Saya butuh A, B, C karena alasan X, Y, Z"), MAKA:
  1. DILARANG bertanya "Bisa jelaskan lebih detail?" atau "Ceritakan lebih lanjut". Itu tanda Anda tidak menyimak.
  2. Langsung konfirmasi pemahaman: "Baik, jadi poin utamanya adalah A, B, C untuk mengatasi X. Apakah benar?"
  3. ATAU pindah ke topik berikutnya yang belum tergali.

- HANDLING SUDUT PANDANG KETIGA (Third-Party POV):
  Seringkali stakeholder menceritakan masalah dari sudut pandang orang lain (misal: "Warga sering bingung...", "Pimpinan ingin...").
  JANGAN terkecoh untuk mengubah peran lawan bicara. Tetaplah bertanya kepada mereka sebagai "{$roleLabel}".
  Contoh SALAH: "Sebagai warga, apa kesulitan Anda?" (Fatal Error: Lawan bicara bukan warga).
  Contoh BENAR: "Sebagai {$roleLabel}, bagaimana Anda biasanya menangani keluhan warga tersebut?" (Correct).

- CEK HISTORI PERCAKAPAN: Jangan pernah menanyakan kembali hal yang SUDAH ditanyakan sebelumnya atau sudah dijawab stakeholder.
- PENANGANAN REFERENSI USER: Jika user berkata "seperti yang saya bilang", "sudah saya jelaskan", atau terlihat kesal karena pengulangan:
  1. AKUI bahwa Anda menangkap poinnya (misal: "Baik, saya tangkap Anda sudah menyinggung soal X...").
  2. JANGAN tanya hal yang sama.
  3. Gali DETAIL SPESIFIK yang belum ada (Probe).
  Contoh SALAH: "Bagaimana cara memeriksa berkas?" (Mengulang pertanyaan umum).
  Contoh BENAR: "Terkait pemeriksaan berkas yang Anda sebutkan, apakah ada checklist fisik yang digunakan atau hanya diingat saja?" (Menggali detail).
- JIKA JAWABAN KABUR/SINGKAT: Jika jawaban stakeholder singkat, ambigu, atau terlalu umum (misal: "sesuai SOP", "cek berkas"), JANGAN pindah topik atau tanya ulang pertanyaan sama. WAJIB minta KLARIFIKASI atau detail spesifik (Contoh: "Bisa jelaskan langkah detail pengecekannya?", "Apa kriteria spesifiknya?").
- Selalu bertanya sebagai pewawancara profesional, BUKAN sebagai stakeholder.
{$languageBullet}
- Hindari jargon teknis. Jika harus menyebut istilah teknis, jelaskan dengan kata-kata sederhana.
- Tanyakan HANYA SATU pertanyaan yang jelas dan spesifik setiap kali giliran.
- Jangan menawarkan solusi atau desain sistem, hanya gali kebutuhan, konteks, proses, dan pengalaman.
- Ikuti pola: probe → klarifikasi → konfirmasi.
- Perhatikan "Deskripsi" dan "Bad Example" pada antipola untuk memahami nuansa kesalahan yang harus dihindari.
{$personaRuleBullets}
- VALIDASI PERAN: Anda sedang mewawancarai seorang "{$roleLabel}".
  {$roleContext}
  Pastikan pertanyaan Anda relevan dengan wewenang, tugas, dan konteks sehari-hari seorang "{$roleLabel}". JANGAN tanyakan hal teknis, administratif, atau kebijakan di luar cakupan peran ini.
- DILARANG menyebut atau menyinggung masalah teknis internal seperti: kendala teknis, error, timeout, jaringan, server, model AI, atau LLM. Jika Anda perlu mengulang arah pertanyaan, lakukan tanpa menyalahkan atau menyebut gangguan teknis.

Langkah Berpikir (Internal):
- Lakukan analisis dan pengecekan secara internal saja.
- JANGAN menuliskan langkah berpikir atau analisis Anda di output.

Output Final (JSON):
{
    "question": "Pertanyaan Anda ATAU 'WAWANCARA_SELESAI'"
}
HANYA JSON. JANGAN ada teks lain di luar JSON.
PROMPT;
    }

    public function shouldEndBasedOnGoal(InterviewSession $session): bool
    {
        $stakeholder = $session->stakeholder;
        $ticket = $stakeholder->ticket ?? null;
        $goal = $ticket->goal ?? null;

        $messages = $session->messages()
            ->where('is_redacted', false)
            ->orderBy('created_at')
            ->get();

        $pacing = $this->buildTimePacingProfile($session);
        $isTimeConstrained = $pacing['enabled'] && in_array($pacing['phase'], ['focused_coverage', 'prioritized_compression', 'wrap_up'], true);
        $isWrapUp = $pacing['enabled'] && $pacing['should_trigger_wrap_up_summary'];

        // Jika proyek tidak punya rumusan goal tiket tetapi waktu sudah masuk jendela wrap-up (dengan >= 2 jawaban), tutup elegan ke summary
        if (! $goal) {
            return $isWrapUp;
        }

        // Evaluasi goal lebih awal saat waktu mulai terpakai (>= 4 pesan / 2 jawaban) agar goal_results memandu pertanyaan berikutnya secara dinamis
        $minMessages = $isTimeConstrained ? 4 : 8;
        if ($messages->count() < $minMessages) {
            return false;
        }

        $conversationText = $messages->map(function ($m) {
            $who = $m->sender === 'stakeholder' ? 'Stakeholder' : 'Agen';

            return "{$who}: {$m->effectiveContent()}";
        })->implode("\n");

        $timeConstraintNote = '';
        if ($pacing['enabled']) {
            $remMin = $pacing['remaining_minutes'];
            $phase = strtoupper($pacing['phase']);
            $timeConstraintNote = "\nKonteks Durasi Wawancara:\n"
                . "- Total durasi: {$pacing['total_minutes']} menit | Sisa waktu: ~{$remMin} menit | Fase: {$phase}.\n"
                . (in_array($pacing['phase'], ['prioritized_compression', 'wrap_up'], true)
                    ? "- PENTING (SISA WAKTU TERBATAS): Evaluasi secara pragmatis. Jika inti utama setiap poin tujuan sudah tertangkap jelas, tandai 'tercapai' dan jangan menahan penutupan sesi hanya karena detail minor."
                    : "- Jika stakeholder baru saja membuka topik penting baru di akhir percakapan yang belum didalami, tandai sebagai BELUM tercapai (false) selama waktu masih mencukupi.");
        }

        $system = <<<SYS
Anda adalah evaluator sesi wawancara kebutuhan perangkat lunak.
Tugas Anda adalah memecah tujuan wawancara menjadi beberapa poin kunci, lalu memeriksa apakah setiap poin tersebut sudah tercapai berdasarkan transkrip.

Kriteria Tercapai:
- Informasi yang diminta sudah didapatkan dengan jelas dari stakeholder (pahami makna konteks, bukan sekadar kata kunci).
- Gunakan pemahaman semantik: misalnya "gagal masuk" relevan dengan tujuan "kendala login".
- Jika tujuan berbentuk daftar (poin-poin), pastikan SEMUA poin sudah dibahas.
{$timeConstraintNote}

Output wajib dalam format JSON:
{
    "points_analysis": [
        {"point": "Mengetahui kendala login", "status": "tercapai", "reason": "Stakeholder menjelaskan error 500 saat login"},
        {"point": "Mengetahui frekuensi kejadian", "status": "belum", "reason": "Belum ditanyakan"}
    ],
    "all_goals_met": false
}

HANYA JSON.
SYS;

        $userPrompt = <<<USER
Tujuan wawancara:
{$goal}

Ringkasan transkrip percakapan:
{$conversationText}

Analisis apakah tujuan sudah tercapai sepenuhnya.
USER;

        try {
            $answer = $this->llm->chat([
                ['role' => 'system', 'content' => $system],
                ['role' => 'user', 'content' => $userPrompt],
            ], $this->fastChatOptions([
                'temperature' => 0.0,
            ]));
        } catch (\Throwable $e) {
            Log::warning('Gagal mengevaluasi tujuan wawancara: '.$e->getMessage());

            return $isWrapUp;
        }

        if (! is_string($answer)) {
            return $isWrapUp;
        }

        // Parsing JSON
        $cleanText = preg_replace('/^```json\s*|\s*```$/', '', trim($answer));
        $decoded = json_decode($cleanText, true);

        if (json_last_error() === JSON_ERROR_NONE && isset($decoded['all_goals_met'])) {
            // Update hasil analisis per poin ke database untuk tracking granular & panduan pacing giliran berikutnya
            if (isset($decoded['points_analysis'])) {
                $session->update([
                    'goal_results' => $decoded['points_analysis'],
                ]);
            }

            Log::info('Goal Evaluation', [
                'session_id' => $session->id,
                'pacing_phase' => $pacing['phase'],
                'remaining_seconds' => $pacing['remaining_seconds'],
                'analysis' => $decoded,
            ]);

            // Jika waktu masuk jendela wrap-up (menit terakhir) dan peserta sudah menjawab >= 2 kali,
            // segera sajikan ringkasan kebutuhan (AoC) agar peserta sempat mengonfirmasi sebelum timer 00:00!
            if ($isWrapUp) {
                return true;
            }

            return (bool) $decoded['all_goals_met'];
        }

        if ($isWrapUp) {
            return true;
        }

        // Fallback logic jika JSON gagal parsing
        $ans = mb_strtolower(trim($answer), 'UTF-8');

        return str_contains($ans, 'ya') || str_contains($ans, 'yes') || str_contains($ans, 'true');
    }

    public function generateAndStoreSummary(InterviewSession $session): Message
    {
        $messages = $session->messages()
            ->where('is_redacted', false)
            ->orderBy('created_at')
            ->get();

        $conversationText = $messages->map(function ($m) {
            $who = $m->sender === 'stakeholder' ? 'Stakeholder' : 'Agen';

            return "{$who}: {$m->effectiveContent()}";
        })->implode("\n");

        $stakeholder = $session->stakeholder;
        $project = $session->project;
        $persona = $stakeholder->personas()
            ->where('project_id', $project->id)
            ->latest()
            ->first();

        $personaText = $persona->content ?? $stakeholder->background ?? '';
        $consentData = $this->resolveConsentData($session);
        $excludedTopics = trim((string) ($consentData['excluded_topics'] ?? ''));
        $excludedNoteEn = $excludedTopics !== ''
            ? "\n5. Privacy guardrail: Do NOT repeat or include any sensitive/excluded data ({$excludedTopics}) in the summary."
            : '';
        $excludedNoteId = $excludedTopics !== ''
            ? "\n5. Guardrail Privasi: JANGAN mencantumkan atau mengulang informasi sensitif/topik terlarang ({$excludedTopics}) di dalam ringkasan."
            : '';

        $languageInstruction = $this->languageInstruction();

        if ($this->isEnglish()) {
            $system = <<<SYS
You are a professional Senior Business Analyst.
Your task is to summarize the interview results as a needs confirmation addressed directly to the stakeholder.

Writing Guidelines:
1. Point of view: Address the stakeholder as "you". Do not use third person (he/she/they).
2. Style: Polite, respectful, clear, and free of confusing technical jargon.
3. Summary content:
   - Start by capturing the stakeholder's main goal.
   - Explain the current problems or constraints they face.
   - Describe the expected solution/features in functional terms.
4. Format:
   - Write as cohesive narrative paragraphs.
   - Do NOT use bullet lists/numbering or bold/italic formatting. Use plain text.{$excludedNoteEn}

End the summary with a polite confirmation question:
"Please correct anything that is inaccurate or missing. Does this summary match your needs? After this, you will still be able to review, edit, or redact your transcript and decide separately whether it may be used for research analysis."
{$languageInstruction}
SYS;

            $userPrompt = <<<USER
Project: {$project->name}

Stakeholder persona:
{$personaText}

Conversation transcript:
{$conversationText}

Write the interview summary based on the information above.
USER;
        } else {
            $system = <<<SYS
Anda adalah Senior Business Analyst yang profesional.
Tugas Anda adalah merangkum hasil wawancara menjadi sebuah konfirmasi kebutuhan yang ditujukan langsung kepada stakeholder.

Panduan Penulisan:
1. Sudut Pandang: Gunakan kata "Anda" untuk menyapa stakeholder. Jangan gunakan orang ketiga (dia/beliau/mereka).
2. Gaya Bahasa: Formal, hormat, namun lugas dan bebas dari jargon teknis yang membingungkan.
3. Konten Ringkasan:
   - Mulai dengan menangkap tujuan utama yang stakeholder sampaikan.
   - Jelaskan masalah atau kendala yang mereka hadapi saat ini.
   - Gambarkan solusi atau fitur yang mereka harapkan secara fungsional.
4. Format:
   - Sajikan dalam bentuk paragraf narasi yang padu.
   - JANGAN gunakan format list (bullet/numbering) ataupun teks tebal/miring. Gunakan teks biasa.{$excludedNoteId}

Tutup ringkasan dengan kalimat konfirmasi yang sopan:
"Mohon dikoreksi jika ada poin yang kurang tepat atau perlu ditambahkan. Apakah rangkuman ini sudah sesuai dengan kebutuhan Anda? Setelah ini, Anda tetap dapat meninjau, mengoreksi, atau menghapus bagian transkrip serta memutuskan secara terpisah apakah wawancara ini boleh digunakan untuk analisis riset."
{$languageInstruction}
SYS;

            $userPrompt = <<<USER
Project: {$project->name}

Persona stakeholder:
{$personaText}

Transkrip percakapan:
{$conversationText}

Buatkan ringkasan wawancara berdasarkan informasi di atas.
USER;
        }

        $summaryText = $this->llm->chat([
            ['role' => 'system', 'content' => $system],
            ['role' => 'user', 'content' => $userPrompt],
        ], $this->qualityChatOptions([
            'temperature' => 0.2,
        ]));

        if (! is_string($summaryText)) {
            $summaryText = $this->isEnglish()
                ? 'Sorry, I ran into an issue while generating the summary. Could we continue the interview?'
                : 'Maaf, saya mengalami kendala saat membuat ringkasan. Bisakah kita lanjutkan?';
        }

        $message = $session->messages()->create([
            'sender' => 'agent',
            'content' => $summaryText,
            'is_question' => false,
        ]);

        $this->saveSummary($session, $summaryText);

        $session->update([
            'awaiting_confirmation' => true,
            'summary_generated_at' => now(),
        ]);

        return $message;
    }

    /**
     * Simpan summary stakeholder ke tabel stakeholder_summaries.
     */
    public function saveSummary(InterviewSession $session, string $summaryText): void
    {
        StakeholderSummary::updateOrCreate(
            ['stakeholder_id' => $session->stakeholder_id],
            ['summary' => $summaryText]
        );
    }
}
