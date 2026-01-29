<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InterviewSession;
use App\Models\FalseValid;
use App\Models\RagKnowledge;
use App\Models\RagPersona;
use App\Models\Message;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MonitoringController extends Controller
{
    public function index()
    {
        $sessions = InterviewSession::with(['stakeholder.user', 'project'])
            ->orderBy('updated_at', 'desc')
            ->paginate(10);

        return view('admin.monitoring.index', compact('sessions'));
    }

    public function show(InterviewSession $session)
    {
        $session->load(['messages', 'stakeholder.user', 'project']);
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
        $personas = RagPersona::orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.monitoring.rag_personas', compact('personas'));
    }

    public function showRagPersona($id)
    {
        $persona = RagPersona::findOrFail($id);
        
        // Ensure content is decoded if it's a string, or just pass it as is if array
        // The model cast handles this, but good to be safe if accessing raw
        
        return view('admin.monitoring.rag_personas_show', compact('persona'));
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
            // Mitra: Prefer institution, fallback to role_label
            $mitra = $session->stakeholder->user->institution ?? $session->stakeholder->role_label ?? '-';
            // Pekerjaan: Prefer position, fallback to '-'
            $pekerjaan = $session->stakeholder->user->position ?? '-';
            $ticketCode = $session->stakeholder->ticket->code ?? '-';

            // Row 1: Nama Project
            fputcsv($file, ['Nama Project :', $projectName]);
            // Row 2: Nama Stakeholder
            fputcsv($file, ['Nama Stakeholder :', $stakeholderName]);
            // Row 3: Mitra
            fputcsv($file, ['Mitra :', $mitra]);
            // Row 4: Pekerjaan
            fputcsv($file, ['Pekerjaan :', $pekerjaan]);
            // Row 5: Kode Ticket
            fputcsv($file, ['Kode Ticket :', $ticketCode]);
            
            // Row 6: Empty
            fputcsv($file, []);

            // Row 7: List Pertanyaan agen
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
}
