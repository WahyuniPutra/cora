<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InterviewSession;
use App\Models\Message;
use App\Models\Project;
use App\Models\StakeholderSummary;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\ProjectResumeService;
use App\Services\GeminiClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProjectResumeController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'isAdmin']);
    }

    public function show(Project $project)
    {
        $latest = $project->summaries()->orderByDesc('version')->first();

        return view('admin.projects.summaries.summary', [
            'project' => $project,
            'latestSummary' => $latest,
        ]);
    }

    public function downloadPdf(Project $project)
    {
        $project->load([
            'stakeholders.user',
            'stakeholders.ticket',
            'stakeholders.summary',
        ]);

        $latest = $project->summaries()->orderByDesc('version')->first();

        if (! $latest) {
            return back()->with('error', 'Belum ada resume project yang dapat diunduh.');
        }

        $stakeholderMetadata = $project->stakeholders
            ->filter(function ($stakeholder) use ($project) {
                $latestSession = InterviewSession::where('project_id', $project->id)
                    ->where('stakeholder_id', $stakeholder->id)
                    ->latest()
                    ->first();

                return $latestSession !== null && $latestSession->isAnalysisAllowed();
            })
            ->sortBy(fn ($stakeholder) => strtolower($stakeholder->user->name ?? ''))
            ->values()
            ->map(function ($stakeholder, $index) {
                $ticket = $stakeholder->ticket;

                $period = '-';
                if ($ticket?->start_time && $ticket?->end_time) {
                    $period = $ticket->start_time->format('d M Y') . ' - ' . $ticket->end_time->format('d M Y');
                } elseif ($ticket?->expires_at) {
                    $period = 'Sampai ' . $ticket->expires_at->format('d M Y');
                }

                return [
                    'no' => $index + 1,
                    'name' => $stakeholder->user->name ?? '-',
                    'position' => $stakeholder->user->position ?? '-',
                    'institution' => $stakeholder->user->institution ?? '-',
                    'project_role' => $stakeholder->role_label ?? '-',
                    'ticket_code' => $ticket->code ?? '-',
                    'ticket_label' => $ticket->label ?? '-',
                    'ticket_period' => $period,
                    'summary_status' => !empty($stakeholder->summary?->summary) ? 'Tersedia' : 'Belum ada',
                    'summary_updated_at' => optional($stakeholder->summary?->updated_at)->format('d M Y H:i') ?? '-',
                ];
            });

        $summaryBlocks = $this->formatSummaryBlocks($latest->summary ?? '');

        $pdf = Pdf::loadView('admin.projects.summaries.summary_pdf', [
            'project' => $project,
            'latestSummary' => $latest,
            'exportedAt' => now(),
            'stakeholderMetadata' => $stakeholderMetadata,
            'summaryBlocks' => $summaryBlocks,
            'logoDataUri' => $this->getPdfLogoDataUri(),
        ])->setPaper('a4', 'portrait');

        $fileName = 'resume-project-' . Str::slug($project->name ?: 'project') . '-v' . $latest->version . '.pdf';

        return $pdf->download($fileName);
    }

    protected function getPdfLogoDataUri(): ?string
    {
        $logoPath = public_path('assets/cora.png');

        if (! is_file($logoPath)) {
            return null;
        }

        $contents = @file_get_contents($logoPath);
        if ($contents === false) {
            return null;
        }

        return 'data:image/png;base64,' . base64_encode($contents);
    }

    protected function formatSummaryBlocks(string $text): array
    {
        $normalized = preg_replace("/\r\n|\r/", "\n", trim($text));
        if (! is_string($normalized) || trim($normalized) === '') {
            return [];
        }

        $rawBlocks = preg_split("/\n\s*\n/", $normalized) ?: [];

        return collect($rawBlocks)
            ->map(function ($block) {
                $lines = array_values(array_filter(array_map('trim', explode("\n", trim($block))), fn ($line) => $line !== ''));

                if (empty($lines)) {
                    return null;
                }

                if (count($lines) === 1) {
                    $single = $lines[0];

                    return [
                        'type' => $this->looksLikeHeading($single) ? 'heading' : 'paragraph',
                        'content' => $single,
                    ];
                }

                $firstLine = $lines[0];
                if ($this->looksLikeHeading($firstLine)) {
                    return [
                        'type' => 'section',
                        'heading' => $firstLine,
                        'content' => implode(' ', array_slice($lines, 1)),
                    ];
                }

                return [
                    'type' => 'paragraph',
                    'content' => implode(' ', $lines),
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    protected function looksLikeHeading(string $text): bool
    {
        $trimmed = trim($text);

        if ($trimmed === '') {
            return false;
        }

        if (mb_strlen($trimmed) > 80) {
            return false;
        }

        if (preg_match('/[.:;!?]$/u', $trimmed)) {
            return false;
        }

        $wordCount = count(preg_split('/\s+/u', $trimmed) ?: []);

        return $wordCount <= 6;
    }

    /**
     * GET /admin/projects/{project}/analysis-export
     * Ekspor dataset analisis terstruktur yang HANYA menyertakan sesi dengan
     * transcript_state = confirmed AND data_usage_state = allowed, menggunakan
     * teks terkoreksi (effectiveContent) dan 100% mengecualikan baris yang direksi
     * serta sesi yang menolak analisis / held / withdrawn / deleted.
     */
    public function analysisExport(Project $project)
    {
        $sessions = InterviewSession::with([
            'messages' => fn ($q) => $q->orderBy('created_at', 'asc'),
            'consentQuestions' => fn ($q) => $q->latest(),
            'stakeholder.user',
            'stakeholder.summary',
        ])
            ->where('project_id', $project->id)
            ->orderBy('id')
            ->get();

        $includedInterviews = [];
        $excludedSessionsAudit = [];

        foreach ($sessions as $session) {
            $consentData = $session->buildConsentSummaryData();

            if (! $session->isAnalysisAllowed()) {
                $excludedSessionsAudit[] = [
                    'session_code' => $session->session_code,
                    'transcript_state' => $session->transcript_state,
                    'data_usage_state' => $session->data_usage_state,
                    'permitted_uses' => $consentData['permitted_uses'],
                    'exclusions' => $consentData['exclusions'],
                    'followup_welcome' => $session->allow_followup,
                    'questions_raised' => $consentData['questions_raised'],
                ];
                continue;
            }

            $cleanMessages = $session->messages
                ->filter(fn (Message $m) => ! $m->is_redacted)
                ->values()
                ->map(fn (Message $m) => [
                    'id' => $m->id,
                    'sender' => $m->sender,
                    'content' => $m->effectiveContent(),
                    'was_corrected' => $m->corrected_content !== null,
                ])
                ->all();

            $includedInterviews[] = [
                'session_code' => $session->session_code,
                'stakeholder_role' => $session->stakeholder->role_label ?? '-',
                'consent_section' => $consentData,
                'messages' => $cleanMessages,
            ];
        }

        return response()->json([
            'project_id' => $project->id,
            'project_name' => $project->name,
            'exported_at' => now()->toIso8601String(),
            'included_count' => count($includedInterviews),
            'excluded_count' => count($excludedSessionsAudit),
            'included_interviews' => $includedInterviews,
            'excluded_sessions_audit' => $excludedSessionsAudit,
        ]);
    }

    public function generate(Request $request, Project $project, GeminiClient $llm, ProjectResumeService $service)
    {
        // 1. Filter ketat AI-Consent: HANYA sesi dengan transcript_state = confirmed DAN data_usage_state = allowed
        // yang boleh masuk ke Project Requirements Summary (Resume Proyek).
        $allowedSessions = InterviewSession::with(['messages' => fn ($q) => $q->orderBy('created_at'), 'stakeholder.user', 'stakeholder.ticket', 'stakeholder.summary'])
            ->where('project_id', $project->id)
            ->where('transcript_state', InterviewSession::TRANSCRIPT_CONFIRMED)
            ->where('data_usage_state', InterviewSession::DATA_ALLOWED)
            ->get();

        $allowedStakeholderIds = $allowedSessions->pluck('stakeholder_id')->unique()->values()->all();

        $summaries = StakeholderSummary::with(['stakeholder.user', 'stakeholder.ticket'])
            ->whereIn('stakeholder_id', $allowedStakeholderIds)
            ->get();

        if ($summaries->isEmpty() && $allowedSessions->isEmpty()) {
            return back()->with('error', __('Belum ada wawancara dengan transkrip terkonfirmasi dan izin analisis riset (allowed) untuk digabung ke Resume Proyek.'));
        }

        // Bangun korpus yang bebas dari pesan terhapus (is_redacted = true) dan menggunakan teks terkoreksi
        $sourceBlocks = collect();
        foreach ($allowedSessions as $allowedSession) {
            $stakeholder = $allowedSession->stakeholder;
            if (! $stakeholder) {
                continue;
            }
            $hasRedactionsOrCorrections = $allowedSession->messages->contains(fn (Message $m) => $m->is_redacted || $m->corrected_content !== null);
            $summaryModel = $summaries->firstWhere('stakeholder_id', $stakeholder->id);

            // Jika peserta melakukan koreksi/redaksi transkrip, gunakan pesan bersih (effectiveContent) agar teks terhapus tidak bocor melalui summary lama
            if ($hasRedactionsOrCorrections || ! $summaryModel) {
                $cleanText = $allowedSession->messages
                    ->filter(fn (Message $m) => ! $m->is_redacted)
                    ->map(fn (Message $m) => strtoupper($m->sender) . ': ' . $m->effectiveContent())
                    ->implode("\n");
            } else {
                $cleanText = (string) $summaryModel->summary;
            }

            if (trim($cleanText) === '') {
                continue;
            }

            $sourceBlocks->push((object) [
                'stakeholder' => $stakeholder,
                'summary' => $cleanText,
            ]);
        }

        if ($sourceBlocks->isEmpty()) {
            return back()->with('error', __('Belum ada konten wawancara yang diizinkan untuk digabung ke Resume Proyek.'));
        }

        $summaries = $sourceBlocks;

        // 2. Siapkan Context Project & Goals
        $ticketGoals = $project->tickets->pluck('goal')->filter()->map(function ($g) {
            return "- " . trim($g);
        })->implode("\n");

        $context = "KONTEKS PROJECT:\n";
        $context .= "Nama Project: {$project->name}\n";
        $context .= "Deskripsi: {$project->description}\n\n";
        $context .= "TUJUAN WAWANCARA (Aggregated Goals):\n{$ticketGoals}\n\n";

        $combined = $context . "STAKEHOLDER SUMMARIES:\n" . $summaries->map(function ($s) {
            $user = $s->stakeholder->user;
            
            $name = $user->name ?? 'Unknown User';
            $position = $user->position ?? '-';
            $institution = $user->institution ?? '-';
            
            // Format Identity: "Nama - Jabatan di Institusi"
            $sourceIdentity = $name;
            
            if ($position !== '-' && $institution !== '-') {
                $sourceIdentity .= " - {$position} di {$institution}";
            } elseif ($position !== '-') {
                $sourceIdentity .= " - {$position}";
            } elseif ($institution !== '-') {
                $sourceIdentity .= " - {$institution}";
            }
            
            // Tambahkan Role Project jika ada (lebih spesifik dari tiket)
            if (!empty($s->stakeholder->role_label)) {
                $sourceIdentity .= " (Peran: {$s->stakeholder->role_label})";
            }

            // Tambahkan Konteks Tiket & Waktu (Penting untuk sistem berbasis waktu)
            if ($s->stakeholder->ticket) {
                $ticket = $s->stakeholder->ticket;
                $timeContext = "";
                if ($ticket->start_time && $ticket->end_time) {
                    $start = $ticket->start_time->format('d M Y');
                    $end = $ticket->end_time->format('d M Y');
                    $timeContext = " [Tiket: {$ticket->label} | Periode: {$start} - {$end}]";
                } elseif ($ticket->expires_at) {
                    // Fallback legacy
                    $exp = $ticket->expires_at->format('d M Y');
                    $timeContext = " [Tiket: {$ticket->label} | Exp: {$exp}]";
                } else {
                    $timeContext = " [Tiket: {$ticket->label}]";
                }
                $sourceIdentity .= $timeContext;
            }

            return "[[SUMBER: {$sourceIdentity}]]\n" . $s->summary;
        })->implode("\n\n");

        $isEnglish = app()->getLocale() === 'en';

        if ($isEnglish) {
            $system = <<<'SYS'
You are a Lead Requirements Engineer tasked with authoring an advanced Project Requirements Document (PRD).
Your goal is to synthesize multiple stakeholder interview summaries into a single, comprehensive, cohesive project requirements document that developers can act on immediately.

IMPORTANT:
Input data may contain personal or letter-style phrasing (e.g., "Good afternoon Mr. Budi", "You mentioned...").
IGNORE that conversational/letter style and EXTRACT only the factual system requirements.
Convert all inputs into formal, objective, third-person statements.

AUTHORING INSTRUCTIONS:
1. Identify Patterns & Conflicts: Surface recurring consensus needs and conflicting requirements across stakeholders. Note conflicts as items needing clarification.
2. Narrative Structure:
   - Overview: Executive summary of what is being built based on project context and interview findings.
   - Core Functional Requirements: Key requested features grouped logically (not per individual).
   - Non-Functional Requirements: Performance, security, usability, reliability, etc.
   - Constraints & Risks: Identified technical or operational constraints.
3. Source Attribution: When referencing unique or critical features, mention the stakeholder role requesting it (e.g., "The Finance Manager requires an export feature...").
4. Output Format:
   - STRICTLY DO NOT include introductory filler phrases such as "Sure", "Based on the data above", or "Here is the result". Start immediately with the substance (Overview).
   - DO NOT use asterisks (*) for bold/italic or bullet lists. Use clean plain text.
   - Write in clear, formal, technical English.
   - Present in well-structured flowing paragraphs without bullet points or numbered lists.
   - Conclude with one strategic recommendation paragraph for the MVP (Minimum Viable Product).
SYS;
        } else {
            $system = <<<'SYS'
Anda adalah Lead Requirements Engineer yang bertugas menyusun Project Requirements Document (PRD) tingkat lanjut.
Tugas Anda adalah mensintesis berbagai ringkasan wawancara dari para stakeholder menjadi satu dokumen kebutuhan proyek yang komprehensif, padu, dan bernilai tinggi bagi tim pengembang.

PENTING:
Data input mungkin berisi transkrip atau ringkasan yang bersifat personal/surat (contoh: "Selamat siang Bapak Budi", "Anda mengatakan...").
Tugas Anda adalah MENGABAIKAN gaya bahasa surat tersebut dan MENGEKSTRAKSI fakta kebutuhan sistemnya saja.
Ubah semua input menjadi kalimat formal, pasif, dan objektif.

INSTRUKSI PENYUSUNAN:
1.  **Identifikasi Pola & Konflik**: Temukan kebutuhan yang berulang (konsensus) dan kebutuhan yang saling bertentangan antar stakeholder. Jika ada konflik, catat sebagai poin yang perlu diklarifikasi.
2.  **Struktur Narasi**:
    -   **Gambaran Umum**: Ringkasan eksekutif tentang apa yang ingin dibangun, berdasarkan konteks project dan hasil wawancara.
    -   **Kebutuhan Fungsional Utama**: Fitur-fitur kunci yang diminta, dikelompokkan secara logis (bukan per orang).
    -   **Kebutuhan Non-Fungsional**: Performa, keamanan, usabilitas, dll.
    -   **Constraint & Risiko**: Batasan teknis atau operasional yang teridentifikasi.
3.  **Atribusi Sumber (Penting)**: Saat menyebutkan fitur spesifik yang unik atau krusial, sebutkan peran stakeholder yang memintanya (misal: "Manajer Keuangan membutuhkan fitur ekspor...").
4.  **Format Output**:
    -   **DILARANG KERAS** menggunakan kalimat pembuka/pengantar seperti "Baik", "Berdasarkan data di atas", "Berikut adalah hasil", dsb. Langsung masuk ke substansi (Gambaran Umum).
    -   **DILARANG** menggunakan tanda bintang (*) untuk format bold/italic atau list. Gunakan teks polos biasa.
    -   Gunakan bahasa Indonesia formal dan teknis yang tepat.
    -   Sajikan dalam paragraf-paragraf yang terstruktur rapi.
    -   **JANGAN** gunakan bullet points atau numbering list (gunakan narasi yang mengalir).
    -   Akhiri dengan satu paragraf rekomendasi strategis untuk MVP (Minimum Viable Product).

Tujuan akhir: Dokumen ini harus bisa langsung dipahami oleh System Analyst dan UI/UX Designer untuk mulai bekerja.
SYS;
        }

        try {
            $merged = $llm->chat([
                ['role' => 'system', 'content' => $system],
                ['role' => 'user', 'content' => $combined],
            ]);

            if (!is_string($merged) || trim($merged) === '') {
                throw new \RuntimeException('LLM returned empty');
            }

            $source = 'llm';
            $finalText = trim($merged);
        } catch (\Throwable $e) {
            Log::warning('LLM merge failed: ' . $e->getMessage());
            $source = 'fallback_combined';
            $finalText = $isEnglish
                ? "!!! SYSTEM WARNING: AI FAILED TO PROCESS DATA !!!\nBelow is the raw interview summary data:\n\n"
                : "!!! PERINGATAN SISTEM: AI GAGAL MEMPROSES DATA !!!\nBerikut adalah data mentah dari hasil wawancara:\n\n";
            $finalText .= mb_substr($combined, 0, 3000);
        }

        $ps = $service->saveProjectResume($project, $finalText, [
            'source_type' => $source,
            'published' => true,
        ]);

        return back()->with('success', __('Resume berhasil digabung (versi :version).', ['version' => $ps->version]));
    }
}
