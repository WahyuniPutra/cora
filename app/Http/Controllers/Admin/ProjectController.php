<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use App\Models\RagKnowledge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('creator')->latest()->get();
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $project = Project::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'user_id' => Auth::id(),
        ]);

        return redirect()
            ->route('admin.projects.show', $project->id)
            ->with('success', 'Project berhasil dibuat.');
    }

    public function show(Project $project)
    {
        // Load tickets beserta data penggunaan untuk progress bar
        $project->load(['tickets.stakeholders.sessions']);

        $stakeholders = User::where('role', 'stakeholder')
            ->orderBy('name')
            ->get();

        return view(
            'admin.projects.show',
            compact('project', 'stakeholders')
        );
    }

    public function destroy(Project $project)
    {
        // 1. Amankan RagKnowledge (set project_id = null) agar tidak ikut terhapus (cascade)
        // RagPersona dan User tidak memiliki relasi cascade delete dari project, jadi aman.
        RagKnowledge::where('project_id', $project->id)->update(['project_id' => null]);

        // 2. Hapus Project 
        // (Cascade di database akan otomatis menghapus: tickets, stakeholders, interview_sessions, messages, personas ad-hoc, dll)
        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project berhasil dihapus. Data RagKnowledge telah diamankan (unlink).');
    }
}
