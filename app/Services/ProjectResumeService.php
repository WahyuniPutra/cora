<?php

namespace App\Services;

use App\Models\InterviewSession;
use App\Models\Message;
use App\Models\Project;
use App\Models\ProjectSummary;
use App\Models\StakeholderSummary;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class ProjectResumeService
{
    public const MODE_SUMMARY_AND_ANSWERS = 'summary_and_answers';
    public const MODE_DIRECT_ANSWERS = 'direct_answers';

    public function saveProjectResume(Project $project, string $text, array $opts = []): ProjectSummary
    {
        $userId = $opts['user_id'] ?? Auth::id();
        $source = $opts['source_type'] ?? 'llm';
        $html = $opts['summary_html'] ?? null;

        // cari versi terakhir
        $last = ProjectSummary::where('project_id', $project->id)->latest('version')->first();
        $nextVersion = $last ? $last->version + 1 : 1;

        $ps = ProjectSummary::create([
            'project_id' => $project->id,
            'summary' => $text,
            'summary_html' => $html,
            'created_by' => $userId,
            'source_type' => $source,
            'version' => $nextVersion,
            'published' => $opts['published'] ?? true,
            'meta' => $opts['meta'] ?? null,
        ]);

        return $ps;
    }

    /**
     * Kumpulkan seluruh sumber wawancara yang SAH secara AI-Consent dan masih memiliki
     * jawaban nyata stakeholder untuk dirangkum ke Resume Proyek.
     *
     * Mendukung 2 sumber konten secara otomatis:
     * 1. Ringkasan percakapan terkonfirmasi + jawaban langsung (wawancara tuntas tanpa redaksi/koreksi).
     * 2. Jawaban langsung / transkrip Q&A bersih (wawancara berhenti awal, waktu habis,
     *    belum sempat dibuatkan summary AI, ada koreksi teks, ada penghapusan/redaksi baris,
     *    atau ada jawaban lanjutan setelah ringkasan dibuat).
     *
     * Guardrail etik:
     * - Sesi tanpa (transcript_state = confirmed AND data_usage_state = allowed) selalu dikecualikan.
     * - Pesan is_redacted = true atau is_skipped = true TIDAK PERNAH disertakan.
     * - Jika seluruh jawaban stakeholder dihapus/kosong, sesi TIDAK dipaksakan masuk dari sapaan AI saja.
     * - Jika ada redaksi/koreksi, StakeholderSummary lama dan pesan ringkasan agen lama dibuang
     *   agar teks yang dihapus peserta tidak bocor lewat ringkasan lama.
     *
     * @return array{
     *     sources: Collection<int, array<string, mixed>>,
     *     stats: array<string, int>,
     *     excluded_sessions: array<int, array<string, mixed>>
     * }
     */
    public function collectEligibleSources(Project $project, bool $isEnglish = false): array
    {
        $sessions = InterviewSession::with([
            'messages' => fn ($q) => $q->orderBy('created_at', 'asc')->orderBy('id', 'asc'),
            'stakeholder.user',
            'stakeholder.ticket',
            'stakeholder.summary',
        ])
            ->where('project_id', $project->id)
            ->orderBy('id', 'asc')
            ->get();

        $stakeholderIds = $sessions->pluck('stakeholder_id')->filter()->unique()->values()->all();
        $storedSummaries = StakeholderSummary::whereIn('stakeholder_id', $stakeholderIds)
            ->get()
            ->keyBy('stakeholder_id');

        $sources = collect();
        $excludedSessions = [];
        $stats = [
            'total_sessions' => $sessions->count(),
            'eligible_count' => 0,
            'summary_and_answers_count' => 0,
            'direct_answers_count' => 0,
            'excluded_consent_count' => 0,
            'excluded_no_answers_count' => 0,
        ];

        foreach ($sessions as $session) {
            if (! $session->isAnalysisAllowed()) {
                $stats['excluded_consent_count']++;
                $excludedSessions[] = [
                    'session_id' => $session->id,
                    'session_code' => $session->session_code,
                    'reason' => 'consent_not_allowed',
                    'transcript_state' => $session->transcript_state,
                    'data_usage_state' => $session->data_usage_state,
                ];
                continue;
            }

            $stakeholder = $session->stakeholder;
            if (! $stakeholder) {
                $stats['excluded_no_answers_count']++;
                continue;
            }

            $allMessages = $session->messages;
            $redactedCount = $allMessages->where('is_redacted', true)->count();
            $correctedCount = $allMessages->filter(fn (Message $m) => ! $m->is_redacted && $m->corrected_content !== null)->count();
            $hasRedactionsOrCorrections = ($redactedCount > 0 || $correctedCount > 0);

            // Ambil pesan aktif yang bersih (tidak direksi, tidak dilewati, dan tidak kosong)
            $activeMessages = $allMessages->filter(function (Message $m) {
                if ($m->is_redacted || $m->is_skipped) {
                    return false;
                }

                $content = trim((string) $m->effectiveContent());

                return $content !== '';
            })->values();

            // Cek jawaban nyata dari stakeholder (WAJIB ada minimal 1 agar tidak halusinasi dari sapaan AI)
            $stakeholderAnswers = $activeMessages
                ->filter(fn (Message $m) => $m->sender === 'stakeholder')
                ->values();

            if ($stakeholderAnswers->isEmpty()) {
                $stats['excluded_no_answers_count']++;
                $excludedSessions[] = [
                    'session_id' => $session->id,
                    'session_code' => $session->session_code,
                    'reason' => 'no_remaining_stakeholder_answers',
                    'redacted_count' => $redactedCount,
                ];
                continue;
            }

            // Cek apakah StakeholderSummary tersimpan masih aman dan mutakhir
            $summaryModel = $storedSummaries->get($stakeholder->id);
            $storedSummaryText = trim((string) ($summaryModel->summary ?? ''));

            // Apakah ada pesan jawaban stakeholder yang dikirim SETELAH ringkasan terakhir dibuat?
            $hasAnswersAfterSummary = $session->summary_generated_at !== null
                && $stakeholderAnswers->contains(fn (Message $m) => $m->created_at && $m->created_at->gt($session->summary_generated_at));

            // Apakah ada pesan ringkasan agen (is_question = false) yang direksi peserta?
            $summaryMessageRedacted = $allMessages->contains(
                fn (Message $m) => $m->sender === 'agent' && ! $m->is_question && $m->is_redacted
            );

            $canUseStoredSummary = $storedSummaryText !== ''
                && ! $hasRedactionsOrCorrections
                && ! $hasAnswersAfterSummary
                && ! $summaryMessageRedacted;

            // Susun transkrip Q&A langsung yang bersih.
            // Bila peserta melakukan redaksi/koreksi, pesan ringkasan agen lama (sender=agent & is_question=false)
            // juga dikeluarkan agar teks yang sudah direksi tidak bocor melalui parafrase ringkasan lama.
            $directMessages = $activeMessages->filter(function (Message $m) use ($hasRedactionsOrCorrections) {
                if ($hasRedactionsOrCorrections && $m->sender === 'agent' && ! $m->is_question) {
                    return false;
                }

                return true;
            })->values();

            $directTranscript = $directMessages->map(function (Message $m) use ($isEnglish) {
                $content = trim((string) $m->effectiveContent());
                if ($m->sender === 'stakeholder') {
                    $wasCorrected = $m->corrected_content !== null;
                    $label = $isEnglish
                        ? ($wasCorrected ? 'STAKEHOLDER ANSWER (CORRECTED)' : 'STAKEHOLDER ANSWER')
                        : ($wasCorrected ? 'JAWABAN STAKEHOLDER (DIKOREKSI)' : 'JAWABAN STAKEHOLDER');

                    return "{$label}: {$content}";
                }

                $label = $isEnglish
                    ? ($m->is_question ? 'AI QUESTION' : 'AI NOTE')
                    : ($m->is_question ? 'PERTANYAAN AI' : 'CATATAN AI');

                return "{$label}: {$content}";
            })->implode("\n");

            if ($canUseStoredSummary) {
                $sourceMode = self::MODE_SUMMARY_AND_ANSWERS;
                $stats['summary_and_answers_count']++;

                // Sertakan ringkasan terkonfirmasi PLUS jawaban langsung stakeholder agar detail spesifik tidak hilang
                $directAnswersOnly = $stakeholderAnswers->map(function (Message $m) use ($isEnglish) {
                    $label = $isEnglish ? 'STAKEHOLDER ANSWER' : 'JAWABAN STAKEHOLDER';

                    return "{$label}: " . trim((string) $m->effectiveContent());
                })->implode("\n");

                $corpusText = $isEnglish
                    ? "[Source Mode: Confirmed Interview Summary + Direct Stakeholder Answers]\n"
                        . "CONFIRMED INTERVIEW SUMMARY:\n{$storedSummaryText}\n\n"
                        . "DIRECT STAKEHOLDER ANSWERS (SUPPORTING DETAILS):\n{$directAnswersOnly}"
                    : "[Mode Sumber: Ringkasan Wawancara Terkonfirmasi + Jawaban Langsung Stakeholder]\n"
                        . "RINGKASAN WAWANCARA TERKONFIRMASI:\n{$storedSummaryText}\n\n"
                        . "JAWABAN LANGSUNG STAKEHOLDER (DETAIL PENDUKUNG):\n{$directAnswersOnly}";
            } else {
                $sourceMode = self::MODE_DIRECT_ANSWERS;
                $stats['direct_answers_count']++;

                $reasonNote = $this->buildDirectAnswersReasonNote(
                    $storedSummaryText === '',
                    $hasRedactionsOrCorrections,
                    $hasAnswersAfterSummary,
                    $isEnglish
                );

                $corpusText = $isEnglish
                    ? "[Source Mode: Direct Answers Transcript Only — {$reasonNote}]\n"
                        . "DIRECT INTERVIEW TRANSCRIPT (CLEAN & AUTHORIZED):\n{$directTranscript}"
                    : "[Mode Sumber: Transkrip Jawaban Langsung — {$reasonNote}]\n"
                        . "TRANSKRIP JAWABAN LANGSUNG (BERSIH & DIIZINKAN):\n{$directTranscript}";
            }

            $stats['eligible_count']++;

            $sources->push([
                'session' => $session,
                'stakeholder' => $stakeholder,
                'summary_model' => $summaryModel,
                'source_mode' => $sourceMode,
                'source_label' => $sourceMode === self::MODE_SUMMARY_AND_ANSWERS
                    ? __('Ringkasan + Jawaban Langsung')
                    : __('Jawaban Langsung (Transkrip)'),
                'allow_quotes' => (bool) $session->allow_quotes,
                'stakeholder_answer_count' => $stakeholderAnswers->count(),
                'redacted_count' => $redactedCount,
                'corrected_count' => $correctedCount,
                'corpus_text' => $corpusText,
                'updated_at' => $session->transcript_confirmed_at
                    ?? $summaryModel?->updated_at
                    ?? $session->updated_at,
            ]);
        }

        return [
            'sources' => $sources,
            'stats' => $stats,
            'excluded_sessions' => $excludedSessions,
        ];
    }

    protected function buildDirectAnswersReasonNote(
        bool $noStoredSummary,
        bool $hasRedactionsOrCorrections,
        bool $hasAnswersAfterSummary,
        bool $isEnglish
    ): string {
        $reasons = [];
        if ($noStoredSummary) {
            $reasons[] = $isEnglish
                ? 'interview ended early / timed out before final AI summary'
                : 'wawancara berhenti awal / waktu habis sebelum ringkasan akhir AI';
        }
        if ($hasRedactionsOrCorrections) {
            $reasons[] = $isEnglish
                ? 'transcript was corrected or had redacted lines removed'
                : 'transkrip telah dikoreksi atau memiliki baris yang dihapus/direksi';
        }
        if ($hasAnswersAfterSummary) {
            $reasons[] = $isEnglish
                ? 'additional direct answers were added after the earlier summary'
                : 'terdapat jawaban langsung tambahan setelah ringkasan sebelumnya';
        }

        if (empty($reasons)) {
            return $isEnglish
                ? 'extracted directly from confirmed stakeholder answers'
                : 'diekstrak langsung dari jawaban stakeholder terkonfirmasi';
        }

        return implode('; ', $reasons);
    }
}
