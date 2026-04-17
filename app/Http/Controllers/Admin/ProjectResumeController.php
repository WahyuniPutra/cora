<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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

    public function generate(Request $request, Project $project, GeminiClient $llm, ProjectResumeService $service)
    {
        // 1. Ambil ringkasan stakeholder yang sudah ada (tidak perlu menunggu semua selesai)
        $stakeholderIds = $project->stakeholders()->pluck('id')->toArray();
        $summaries = StakeholderSummary::with(['stakeholder.user', 'stakeholder.ticket'])
            ->whereIn('stakeholder_id', $stakeholderIds)
            ->get();

        if ($summaries->isEmpty()) {
            return back()->with('error', 'Belum ada ringkasan stakeholder untuk digabung.');
        }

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

        $system = <<<SYS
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
            $finalText = "!!! PERINGATAN SISTEM: AI GAGAL MEMPROSES DATA !!!\n";
            $finalText .= "Berikut adalah data mentah dari hasil wawancara:\n\n";
            $finalText .= mb_substr($combined, 0, 3000);
        }

        $ps = $service->saveProjectResume($project, $finalText, [
            'source_type' => $source,
            'published' => true,
        ]);

        return back()->with('success', 'Resume berhasil digabung (versi ' . $ps->version . ').');
    }
}
