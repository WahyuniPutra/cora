<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InterviewSession;
use App\Models\FalseValid;
use App\Models\RagKnowledge;
use App\Models\RagPersona;
use Illuminate\Http\Request;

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
}
