<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InterviewSession;
use App\Models\Message;
use App\Models\Project;
use App\Services\GeminiClient;
use App\Services\ProjectResumeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProjectResumeController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'isAdmin']);
    }

    public function show(Project $project, ProjectResumeService $service)
    {
        $latest = $project->summaries()->orderByDesc('version')->first();
        $eligibility = $service->collectEligibleSources($project, app()->getLocale() === 'en');

        return view('admin.projects.summaries.summary', [
            'project' => $project,
            'latestSummary' => $latest,
            'resumeStats' => $eligibility['stats'],
            'eligibleSources' => $eligibility['sources'],
        ]);
    }

    public function downloadPdf(Project $project, ProjectResumeService $service)
    {
        $latest = $project->summaries()->orderByDesc('version')->first();

        if (! $latest) {
            return back()->with('error', 'Belum ada resume project yang dapat diunduh.');
        }

        $eligibility = $service->collectEligibleSources($project, app()->getLocale() === 'en');

        $stakeholderMetadata = $eligibility['sources']
            ->sortBy(fn (array $item) => strtolower($item['stakeholder']->user->name ?? ''))
            ->values()
            ->map(function (array $item, $index) {
                $stakeholder = $item['stakeholder'];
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
                    'summary_status' => $item['source_label'] . ' (' . $item['stakeholder_answer_count'] . ' jawaban)',
                    'summary_updated_at' => optional($item['updated_at'])->format('d M Y H:i') ?? '-',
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
        $isEnglish = app()->getLocale() === 'en';

        // 1. Kumpulkan semua sumber wawancara yang sah (confirmed + allowed) dan masih memiliki
        //    jawaban nyata stakeholder — baik dari ringkasan terkonfirmasi maupun langsung dari transkrip Q&A
        //    (mis. sesi berhenti awal, waktu habis, atau ada koreksi/redaksi transkrip).
        $eligibility = $service->collectEligibleSources($project, $isEnglish);
        $eligibleSources = $eligibility['sources'];
        $stats = $eligibility['stats'];

        if ($eligibleSources->isEmpty()) {
            if (($stats['excluded_no_answers_count'] ?? 0) > 0 && ($stats['excluded_consent_count'] ?? 0) === 0) {
                return back()->with('error', __('Seluruh sesi yang diizinkan tidak memiliki jawaban stakeholder tersisa (kosong atau seluruh jawaban telah dihapus/direksi), sehingga belum ada bahan untuk membuat Resume Proyek.'));
            }

            return back()->with('error', __('Belum ada wawancara dengan transkrip terkonfirmasi, izin analisis riset (allowed), dan jawaban stakeholder aktif untuk digabung ke Resume Proyek.'));
        }

        // 2. Siapkan Context Project & Goals
        $ticketGoals = $project->tickets->pluck('goal')->filter()->map(function ($g) {
            return '- ' . trim($g);
        })->implode("\n");

        $context = "KONTEKS PROJECT:\n";
        $context .= "Nama Project: {$project->name}\n";
        $context .= "Deskripsi: {$project->description}\n\n";
        $context .= "TUJUAN WAWANCARA (Aggregated Goals):\n{$ticketGoals}\n\n";

        $combined = $context . "SUMBER DATA WAWANCARA STAKEHOLDER (RINGKASAN & JAWABAN LANGSUNG YANG DIIZINKAN):\n" . $eligibleSources->map(function (array $item) use ($isEnglish) {
            $stakeholder = $item['stakeholder'];
            $user = $stakeholder->user;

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
            if (! empty($stakeholder->role_label)) {
                $sourceIdentity .= " (Peran: {$stakeholder->role_label})";
            }

            // Tambahkan Konteks Tiket & Waktu
            if ($stakeholder->ticket) {
                $ticket = $stakeholder->ticket;
                if ($ticket->start_time && $ticket->end_time) {
                    $start = $ticket->start_time->format('d M Y');
                    $end = $ticket->end_time->format('d M Y');
                    $timeContext = " [Tiket: {$ticket->label} | Periode: {$start} - {$end}]";
                } elseif ($ticket->expires_at) {
                    $exp = $ticket->expires_at->format('d M Y');
                    $timeContext = " [Tiket: {$ticket->label} | Exp: {$exp}]";
                } else {
                    $timeContext = " [Tiket: {$ticket->label}]";
                }
                $sourceIdentity .= $timeContext;
            }

            $quotePolicy = $item['allow_quotes']
                ? ($isEnglish ? 'Direct Quotes: ALLOWED (anonymized)' : 'Kutipan Langsung: DIIZINKAN (anonim)')
                : ($isEnglish ? 'Direct Quotes: NOT ALLOWED (paraphrase objectively only)' : 'Kutipan Langsung: TIDAK DIIZINKAN (parafrase objektif saja)');

            return "[[SUMBER: {$sourceIdentity} | {$quotePolicy}]]\n" . $item['corpus_text'];
        })->implode("\n\n");

        if ($isEnglish) {
            $system = <<<'SYS'
You are a Lead Requirements Engineer tasked with authoring an advanced Project Requirements Document (PRD).
Your goal is to synthesize multiple authorized stakeholder interview sources into a single, comprehensive, cohesive project requirements document that developers can act on immediately.

IMPORTANT INPUT RULES:
1. Input sources may include BOTH confirmed interview summaries AND direct Q&A transcripts (for example, interviews that ended early, timed out before an AI summary was created, or had lines edited/redacted during transcript review).
2. Extract factual system requirements directly from the stakeholder's actual answers as well as any confirmed summary provided.
3. STRICTLY DO NOT invent, assume, or extrapolate requirements that are not supported by the provided answers—especially when a session ended early or had parts redacted.
4. Respect each source's Direct Quotes policy: if direct quotes are NOT allowed, paraphrase objectively without quoting verbatim.
5. IGNORE conversational/letter phrasing (e.g., "Good afternoon Mr. Budi", "You mentioned...") and AI greeting boilerplate; convert all findings into formal, objective, third-person statements.

AUTHORING INSTRUCTIONS:
1. Identify Patterns & Conflicts: Surface recurring consensus needs and conflicting requirements across stakeholders. Note conflicts or partial coverage from early-stopped interviews as items needing clarification.
2. Narrative Structure:
   - Overview: Executive summary of what is being built based on project context and interview findings.
   - Core Functional Requirements: Key requested features grouped logically (not per individual).
   - Non-Functional Requirements: Performance, security, usability, reliability, etc.
   - Constraints & Risks: Identified technical or operational constraints.
3. Source Attribution: When referencing unique or critical features, mention the stakeholder role requesting it (e.g., "The Doctor requires...", "Administrative Staff require...").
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
Tugas Anda adalah mensintesis berbagai sumber wawancara stakeholder yang diizinkan menjadi satu dokumen kebutuhan proyek yang komprehensif, padu, dan bernilai tinggi bagi tim pengembang.

ATURAN INPUT PENTING:
1. Data input dapat berupa campuran dari RINGKASAN WAWANCARA TERKONFIRMASI maupun TRANSKRIP JAWABAN LANGSUNG (misalnya dari wawancara yang berhenti lebih awal, waktu habis sebelum ringkasan AI terbentuk, atau transkrip yang sebagian barisnya telah dikoreksi/dihapus peserta).
2. Ekstrak kebutuhan sistem secara langsung dari jawaban nyata stakeholder maupun ringkasan terkonfirmasi yang tersedia.
3. DILARANG KERAS mengarang, menebak, atau menambahkan kebutuhan yang tidak dinyatakan dalam jawaban yang tersedia—khususnya untuk wawancara parsial atau yang sebagian teksnya dihapus.
4. Patuhi kebijakan Kutipan Langsung tiap sumber: jika kutipan langsung tidak diizinkan, lakukan parafrase objektif tanpa menyalin kutipan verbatim.
5. ABAIKAN gaya bahasa percakapan/surat ("Selamat siang Bapak Budi", "Anda mengatakan...") maupun basa-basi sapaan agen AI; ubah seluruh temuan menjadi pernyataan formal, objektif, dan berfokus pada fakta kebutuhan sistem.

INSTRUKSI PENYUSUNAN:
1. Identifikasi Pola & Konflik: Temukan kebutuhan yang berulang (konsensus) dan kebutuhan yang saling bertentangan antar stakeholder. Jika ada konflik atau area yang belum tergali penuh karena sesi berhenti awal, catat sebagai poin yang perlu diklarifikasi.
2. Struktur Narasi:
   - Gambaran Umum: Ringkasan eksekutif tentang apa yang ingin dibangun, berdasarkan konteks project dan hasil wawancara.
   - Kebutuhan Fungsional Utama: Fitur-fitur kunci yang diminta, dikelompokkan secara logis (bukan per orang).
   - Kebutuhan Non-Fungsional: Performa, keamanan, usabilitas, keandalan, dll.
   - Constraint & Risiko: Batasan teknis atau operasional yang teridentifikasi.
3. Atribusi Sumber (Penting): Saat menyebutkan fitur spesifik yang unik atau krusial, sebutkan peran stakeholder yang memintanya (misal: "Dokter membutuhkan...", "Staf Administrasi membutuhkan...").
4. Format Output:
   - DILARANG KERAS menggunakan kalimat pembuka/pengantar seperti "Baik", "Berdasarkan data di atas", "Berikut adalah hasil", dsb. Langsung masuk ke substansi (Gambaran Umum).
   - DILARANG menggunakan tanda bintang (*) untuk format bold/italic atau list. Gunakan teks polos biasa.
   - Gunakan bahasa Indonesia formal dan teknis yang tepat.
   - Sajikan dalam paragraf-paragraf yang terstruktur rapi tanpa bullet points atau numbering list (gunakan narasi yang mengalir).
   - Akhiri dengan satu paragraf rekomendasi strategis untuk MVP (Minimum Viable Product).

Tujuan akhir: Dokumen ini harus bisa langsung dipahami oleh System Analyst dan UI/UX Designer untuk mulai bekerja.
SYS;
        }

        try {
            $merged = $llm->chat([
                ['role' => 'system', 'content' => $system],
                ['role' => 'user', 'content' => $combined],
            ]);

            if (! is_string($merged) || trim($merged) === '') {
                throw new \RuntimeException('LLM returned empty');
            }

            $source = 'llm';
            $finalText = trim($merged);
        } catch (\Throwable $e) {
            Log::warning('LLM merge failed: ' . $e->getMessage());
            $source = 'fallback_combined';
            $finalText = $isEnglish
                ? "!!! SYSTEM WARNING: AI FAILED TO PROCESS DATA !!!\nBelow is the raw authorized interview data:\n\n"
                : "!!! PERINGATAN SISTEM: AI GAGAL MEMPROSES DATA !!!\nBerikut adalah data mentah wawancara yang diizinkan:\n\n";
            $finalText .= mb_substr($combined, 0, 3000);
        }

        $ps = $service->saveProjectResume($project, $finalText, [
            'source_type' => $source,
            'published' => true,
            'meta' => [
                'included_count' => $stats['eligible_count'],
                'summary_and_answers_count' => $stats['summary_and_answers_count'],
                'direct_answers_count' => $stats['direct_answers_count'],
                'excluded_consent_count' => $stats['excluded_consent_count'],
                'excluded_no_answers_count' => $stats['excluded_no_answers_count'],
                'included_sessions' => $eligibleSources->map(fn (array $item) => [
                    'session_code' => $item['session']->session_code,
                    'role' => $item['stakeholder']->role_label ?? '-',
                    'source_mode' => $item['source_mode'],
                    'answer_count' => $item['stakeholder_answer_count'],
                    'corrected_count' => $item['corrected_count'],
                    'redacted_count' => $item['redacted_count'],
                ])->values()->all(),
            ],
        ]);

        return back()->with('success', __('Resume berhasil digabung (versi :version) dari :count sesi yang diizinkan (:direct dari jawaban langsung, :summary dari ringkasan + jawaban).', [
            'version' => $ps->version,
            'count' => $stats['eligible_count'],
            'direct' => $stats['direct_answers_count'],
            'summary' => $stats['summary_and_answers_count'],
        ]));
    }
}
