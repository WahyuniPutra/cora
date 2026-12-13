<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ConsentQuestion;
use App\Models\InterviewSession;
use App\Models\FalseValid;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\RagKnowledge;
use App\Models\RagPersona;
use App\Models\Message;
use App\Services\PersonaPerceptionScaleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MonitoringController extends Controller
{
    public function __construct(
        protected PersonaPerceptionScaleService $ppsService
    ) {
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $dataFilter = (string) $request->query('data_state', '');

        $query = InterviewSession::with(['stakeholder.user', 'project'])
            ->orderBy('updated_at', 'desc');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('session_code', 'like', "%{$search}%")
                    ->orWhereHas('stakeholder.user', fn ($u) => $u->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('project', fn ($p) => $p->where('name', 'like', "%{$search}%"));
            });
        }

        if ($dataFilter === 'allowed') {
            $query->where('data_usage_state', InterviewSession::DATA_ALLOWED);
        } elseif ($dataFilter === 'held') {
            $query->where('data_usage_state', InterviewSession::DATA_HELD);
        } elseif ($dataFilter === 'restricted') {
            $query->whereIn('data_usage_state', [
                InterviewSession::DATA_DECLINED,
                InterviewSession::DATA_WITHDRAWN,
                InterviewSession::DATA_DELETING,
                InterviewSession::DATA_DELETED,
            ]);
        }

        $sessions = $query->paginate(10)->withQueryString();

        $monitoringStats = [
            'total' => InterviewSession::count(),
            'allowed' => InterviewSession::where('data_usage_state', InterviewSession::DATA_ALLOWED)->count(),
            'held' => InterviewSession::where('data_usage_state', InterviewSession::DATA_HELD)->count(),
            'restricted' => InterviewSession::whereIn('data_usage_state', [
                InterviewSession::DATA_DECLINED,
                InterviewSession::DATA_WITHDRAWN,
                InterviewSession::DATA_DELETING,
                InterviewSession::DATA_DELETED,
            ])->count(),
        ];

        return view('admin.monitoring.index', compact('sessions', 'monitoringStats', 'search', 'dataFilter'));
    }

    public function show(InterviewSession $session)
    {
        $session->load([
            'messages' => fn ($q) => $q->orderBy('created_at', 'asc'),
            'consentQuestions' => fn ($q) => $q->latest(),
            'stakeholder.user',
            'stakeholder.summary',
            'stakeholder.ticket',
            'project',
        ]);

        $consentSummary = $session->buildConsentSummaryData();
        // Jangan pernah menyalin/menampilkan pesan yang direksi (dihapus) ke Elicitor Report
        $visibleMessages = $session->isWithdrawnOrDeleted()
            ? collect()
            : $session->messages->filter(fn (Message $m) => ! $m->is_redacted)->values();

        return view('admin.monitoring.show', compact('session', 'consentSummary', 'visibleMessages'));
    }

    public function answerConsentQuestion(Request $request, InterviewSession $session, ConsentQuestion $question)
    {
        if ((int) $question->interview_session_id !== (int) $session->id) {
            abort(404);
        }

        $validated = $request->validate([
            'admin_response' => ['required', 'string', 'max:3000'],
        ]);

        $question->update([
            'admin_response' => $validated['admin_response'],
            'status' => ConsentQuestion::STATUS_ANSWERED,
            'responded_by' => Auth::id(),
            'responded_at' => now(),
        ]);

        return back()->with('success', __('Jawaban atas pertanyaan consent peserta berhasil disimpan.'));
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
        if ($session->isWithdrawnOrDeleted() || ! $session->isAnalysisAllowed()) {
            return back()->withErrors([
                'export' => __('Ekspor pertanyaan diblokir: data sesi :code tidak berstatus diizinkan untuk analisis (transcript: :ts, data: :ds).', [
                    'code' => $session->session_code,
                    'ts' => $session->transcript_state,
                    'ds' => $session->data_usage_state,
                ]),
            ]);
        }

        // Load relationships needed for header info
        $session->load(['stakeholder.user', 'stakeholder.ticket', 'project']);

        // Ambil pesan dari agen (pertanyaan) yang tidak direksi untuk sesi ini saja
        $messages = Message::query()
            ->where('session_id', $session->id)
            ->where('sender', 'agent')
            ->where('is_redacted', false)
            ->orderBy('created_at', 'asc')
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
            'consentQuestions' => fn ($query) => $query->latest(),
            'stakeholder.user',
            'stakeholder.ticket',
            'stakeholder.summary',
            'project',
        ]);

        $stakeholder = $session->stakeholder;
        $user = $stakeholder->user;
        $ticket = $stakeholder->ticket;
        $summaryModel = $stakeholder->summary;
        $consentSummary = $session->buildConsentSummaryData();
        $analysisAllowed = $session->isAnalysisAllowed();

        $hasRedactionsOrCorrections = $session->messages->contains(
            fn (Message $message) => $message->is_redacted || $message->corrected_content !== null
        );
        // Jika peserta menghapus/mengoreksi pesan saat Review Transkrip, ringkasan lama
        // tidak disertakan agar teks terhapus/lama tidak bocor ke Elicitor Report PDF.
        $storedSummary = ($analysisAllowed && ! $hasRedactionsOrCorrections)
            ? trim((string) ($summaryModel->summary ?? ''))
            : '';
        $useProtoPersona = $ticket?->use_proto_persona;
        $useProtoPersona = $useProtoPersona === null ? true : (bool) $useProtoPersona;
        $protoPersonaLabel = $useProtoPersona ? __('ON (Menggunakan Proto-Persona)') : __('OFF (Tanpa Proto-Persona)');

        // Jika analisis tidak diizinkan (mis. peserta mengonfirmasi salinan tapi menolak analisis,
        // atau data berstatus held/withdrawn/deleted), konten transkrip & ringkasan TIDAK disertakan.
        // Selain itu, baris yang direksi (is_redacted = true) TIDAK PERNAH disalin ke ekspor.
        $transcriptRows = $analysisAllowed
            ? $session->messages
                ->filter(fn (Message $message) => ! $message->is_redacted)
                ->values()
                ->map(function (Message $message, $index) {
                    $senderLabel = match ($message->sender) {
                        'agent' => __('AI Assistant'),
                        'stakeholder' => __('Stakeholder'),
                        default => ucfirst((string) $message->sender),
                    };

                    $messageType = $message->sender === 'agent'
                        ? ($message->is_question ? __('Pertanyaan') : __('Respons/Resume'))
                        : ($message->corrected_content !== null ? __('Jawaban (Dikoreksi)') : __('Jawaban'));

                    return [
                        'no' => $index + 1,
                        'time' => optional($message->created_at)->format('d M Y H:i:s') ?? '-',
                        'sender' => $senderLabel,
                        'type' => $messageType,
                        'content' => trim((string) $message->effectiveContent()),
                    ];
                })
            : collect();

        $individualSummaries = ($analysisAllowed && ! $hasRedactionsOrCorrections)
            ? $session->messages
                ->filter(fn (Message $message) => ! $message->is_redacted && $message->sender === 'agent' && ! $message->is_question)
                ->values()
                ->map(function (Message $message, $index) use ($storedSummary) {
                    $content = trim((string) $message->effectiveContent());
                    $isStoredSummary = $storedSummary !== '' && trim($storedSummary) === $content;

                    return [
                        'no' => $index + 1,
                        'time' => optional($message->created_at)->format('d M Y H:i:s') ?? '-',
                        'content' => $content,
                        'is_latest_stored' => $isStoredSummary,
                    ];
                })
            : collect();

        if ($analysisAllowed && $storedSummary !== '' && $individualSummaries->every(fn ($summary) => ! $summary['is_latest_stored'])) {
            $individualSummaries->push([
                'no' => $individualSummaries->count() + 1,
                'time' => optional($summaryModel?->updated_at)->format('d M Y H:i:s') ?? '-',
                'content' => $storedSummary,
                'is_latest_stored' => true,
            ]);
        }

        return [
            'session' => $session,
            'session_code' => $session->session_code,
            'consent_summary' => $consentSummary,
            'analysis_allowed' => $analysisAllowed,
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
