<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InterviewSession;
use App\Models\FalseValid;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\RagKnowledge;
use App\Models\RagPersona;
use App\Models\Message;
use App\Services\PersonaPerceptionScaleService;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MonitoringController extends Controller
{
    public function __construct(
        protected PersonaPerceptionScaleService $ppsService
    ) {
    }

    public function index()
    {
        $sessions = InterviewSession::with(['stakeholder.user', 'project'])
            ->orderBy('updated_at', 'desc')
            ->paginate(10);

        return view('admin.monitoring.index', compact('sessions'));
    }

    public function show(InterviewSession $session)
    {
        $session->load(['messages', 'stakeholder.user', 'stakeholder.summary', 'stakeholder.ticket', 'project']);
        return view('admin.monitoring.show', compact('session'));
    }

    public function falseValid()
    {
        $falseValids = FalseValid::with('message.session.project')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        // Statistics
        $total = FalseValid::count();
        $repaired = FalseValid::where('repair_passed', true)->count();
        $failed = FalseValid::where('repair_passed', false)->count();
        $successRate = $total > 0 ? round(($repaired / $total) * 100, 1) : 0;

        return view('admin.monitoring.falsevalid', compact('falseValids', 'total', 'repaired', 'failed', 'successRate'));
    }

    public function ragKnowledge()
    {
        $knowledge = RagKnowledge::with('project')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.monitoring.rag_knowledge', compact('knowledge'));
    }

    public function ragPersonas()
    {
        $personas = RagPersona::with('ppsEvaluation')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.monitoring.rag_personas', compact('personas'));
    }

    public function showRagPersona($id)
    {
        $persona = RagPersona::with([
            'ppsEvaluation',
        ])->findOrFail($id);

        $ppsConstructs = $this->ppsService->getConstructs();
        $ppsSummary = $persona->ppsEvaluation
            ? $this->ppsService->summarizeEvaluations([$persona->ppsEvaluation])
            : $this->ppsService->summarizeEvaluations([]);

        return view('admin.monitoring.rag_personas_show', compact(
            'persona',
            'ppsConstructs',
            'ppsSummary'
        ));
    }

    public function downloadRagPersonaPdf($id)
    {
        $persona = RagPersona::with([
            'ppsEvaluation',
        ])->findOrFail($id);

        $ppsConstructs = $this->ppsService->getConstructs();
        $ppsSummary = $persona->ppsEvaluation
            ? $this->ppsService->summarizeEvaluations([$persona->ppsEvaluation])
            : $this->ppsService->summarizeEvaluations([]);

        $safeDomain = Str::slug($persona->domain ?? 'domain');
        $safeRole = Str::slug($persona->role ?? 'role');
        $pdfFileName = "rag-persona-{$persona->id}-{$safeDomain}-{$safeRole}-" . date('Y-m-d') . '.pdf';

        $pdf = Pdf::loadView('admin.monitoring.rag_persona_pdf', [
            'persona' => $persona,
            'ppsConstructs' => $ppsConstructs,
            'ppsSummary' => $ppsSummary,
            'exportedAt' => now(),
            'logoDataUri' => $this->getPdfLogoDataUri(),
        ])->setPaper('a4', 'portrait');

        return $pdf->download($pdfFileName);
    }

    public function exportSessionQuestions(InterviewSession $session)
    {
        // Load relationships needed for header info
        $session->load(['stakeholder.user', 'stakeholder.ticket', 'project']);

        // Ambil pesan dari agen (pertanyaan) untuk sesi ini saja
        $messages = Message::query()
            ->where('session_id', $session->id)
            ->where('sender', 'agent') // Perbaiki sender: 'assistant' -> 'agent'
            ->orderBy('created_at', 'asc') // Urutkan kronologis
            ->cursor();

        $safeName = \Illuminate\Support\Str::slug($session->stakeholder->user->name ?? 'stakeholder');
        $csvFileName = "export_pertanyaan_{$session->id}_{$safeName}_" . date('Y-m-d') . '.csv';

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$csvFileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($messages, $session) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for Excel UTF-8 compatibility
            fputs($file, "\xEF\xBB\xBF");
            
            // Data Header
            $projectName = $session->project->name ?? '-';
            $stakeholderName = $session->stakeholder->user->name ?? '-';
            // Mitra: Institution only
            $mitra = $session->stakeholder->user->institution ?? '-';
            // Role: Position from user
            $role = $session->stakeholder->user->position ?? '-';
            $ticket = $session->stakeholder->ticket;
            $ticketCode = $ticket->code ?? '-';
            $useProtoPersona = $ticket?->use_proto_persona;
            $useProtoPersona = $useProtoPersona === null ? true : (bool) $useProtoPersona;
            $protoPersonaLabel = $useProtoPersona ? 'ON (Menggunakan Proto-Persona)' : 'OFF (Tanpa Proto-Persona)';

            // Row 1: Nama Project
            fputcsv($file, ['Nama Project :', $projectName]);
            // Row 2: Nama Stakeholder
            fputcsv($file, ['Nama Stakeholder :', $stakeholderName]);
            // Row 3: Mitra
            fputcsv($file, ['Mitra :', $mitra]);
            // Row 4: Role
            fputcsv($file, ['Role :', $role]);
            // Row 5: Kode Ticket
            fputcsv($file, ['Kode Ticket :', $ticketCode]);
            // Row 6: Mode Proto-Persona
            fputcsv($file, ['Mode Proto-Persona :', $protoPersonaLabel]);
            
            // Row 7: Empty
            fputcsv($file, []);

            // Row 8: List Pertanyaan agen
            fputcsv($file, ['List Pertanyaan agen :']);

            $i = 1;
            foreach ($messages as $msg) {
                // Row 8+: Numbered list
                // Option A: Single cell "1. Question"
                // Option B: Cell 1 "1.", Cell 2 "Question" -> Better for Excel alignment
                fputcsv($file, [$i . '.', $msg->content]);
                $i++;
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportSessionTranscript(InterviewSession $session)
    {
        $exportData = $this->buildSessionExportData($session);
        $safeName = Str::slug($exportData['stakeholder_name'] ?? 'stakeholder');
        $pdfFileName = "export_wawancara_lengkap_{$session->id}_{$safeName}_" . date('Y-m-d') . '.pdf';

        $pdf = Pdf::loadView('admin.monitoring.export_transcript_pdf', $exportData)
            ->setPaper('a4', 'portrait');

        return $pdf->download($pdfFileName);
    }

    protected function buildSessionExportData(InterviewSession $session): array
    {
        $session->load([
            'messages' => fn ($query) => $query->orderBy('created_at', 'asc'),
            'stakeholder.user',
            'stakeholder.ticket',
            'stakeholder.summary',
            'project',
        ]);

        $stakeholder = $session->stakeholder;
        $user = $stakeholder->user;
        $ticket = $stakeholder->ticket;
        $summaryModel = $stakeholder->summary;
        $storedSummary = trim((string) ($summaryModel->summary ?? ''));
        $useProtoPersona = $ticket?->use_proto_persona;
        $useProtoPersona = $useProtoPersona === null ? true : (bool) $useProtoPersona;
        $protoPersonaLabel = $useProtoPersona ? 'ON (Menggunakan Proto-Persona)' : 'OFF (Tanpa Proto-Persona)';

        $transcriptRows = $session->messages->values()->map(function ($message, $index) {
            $senderLabel = match ($message->sender) {
                'agent' => 'AI Assistant',
                'stakeholder' => 'Stakeholder',
                default => ucfirst((string) $message->sender),
            };

            $messageType = $message->sender === 'agent'
                ? ($message->is_question ? 'Pertanyaan' : 'Respons/Resume')
                : 'Jawaban';

            return [
                'no' => $index + 1,
                'time' => optional($message->created_at)->format('d M Y H:i:s') ?? '-',
                'sender' => $senderLabel,
                'type' => $messageType,
                'content' => trim((string) $message->content),
            ];
        });

        $individualSummaries = $session->messages
            ->filter(fn ($message) => $message->sender === 'agent' && ! $message->is_question)
            ->values()
            ->map(function ($message, $index) use ($storedSummary) {
                $content = trim((string) $message->content);
                $isStoredSummary = $storedSummary !== '' && trim($storedSummary) === $content;

                return [
                    'no' => $index + 1,
                    'time' => optional($message->created_at)->format('d M Y H:i:s') ?? '-',
                    'content' => $content,
                    'is_latest_stored' => $isStoredSummary,
                ];
            });

        if ($storedSummary !== '' && $individualSummaries->every(fn ($summary) => ! $summary['is_latest_stored'])) {
            $individualSummaries->push([
                'no' => $individualSummaries->count() + 1,
                'time' => optional($summaryModel?->updated_at)->format('d M Y H:i:s') ?? '-',
                'content' => $storedSummary,
                'is_latest_stored' => true,
            ]);
        }

        return [
            'session' => $session,
            'project_name' => $session->project->name ?? '-',
            'project_description' => $session->project->description ?? '-',
            'stakeholder_name' => $user->name ?? '-',
            'mitra' => $user->institution ?? '-',
            'role' => $user->position ?? ($stakeholder->role_label ?? '-'),
            'ticket_code' => $ticket->code ?? '-',
            'use_proto_persona' => $useProtoPersona,
            'proto_persona_mode' => $protoPersonaLabel,
            'session_status' => $session->status ?? '-',
            'started_at' => optional($session->started_at)->format('d M Y H:i:s') ?? '-',
            'ended_at' => optional($session->ended_at)->format('d M Y H:i:s') ?? '-',
            'stored_summary_exists' => $storedSummary !== '',
            'stored_summary' => $storedSummary,
            'transcript_rows' => $transcriptRows,
            'individual_summaries' => $individualSummaries,
            'exported_at' => now()->format('d M Y H:i:s'),
            'logoDataUri' => $this->getPdfLogoDataUri(),
        ];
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
}
