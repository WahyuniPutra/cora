<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class AnalysisController extends Controller
{
    public function index()
    {
        // Get projects with their interview session stats
        $projects = Project::withCount([
            'interviewSessions as total_sessions',
            'interviewSessions as completed_sessions' => function ($query) {
                $query->where('status', 'completed');
            }
        ])->paginate(10);

        return view('admin.analysis.index', compact('projects'));
    }
}
