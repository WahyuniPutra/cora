<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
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
}
