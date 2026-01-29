<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use App\Models\InterviewSession;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Project Statistics
        $totalProjects = Project::count();
        // Since we don't have a status column on projects yet, we'll just show total
        // We could infer "active" as created in the last 30 days
        $newProjectsThisMonth = Project::where('created_at', '>=', now()->subDays(30))->count();

        // 2. Stakeholder Statistics
        $totalStakeholders = User::where('role', 'stakeholder')->count();
        $newStakeholdersThisMonth = User::where('role', 'stakeholder')
            ->where('created_at', '>=', now()->subDays(30))
            ->count();
        
        // 3. Interview Statistics
        $totalInterviews = InterviewSession::count();
        $completedInterviews = InterviewSession::where('status', 'completed')->count();
        $ongoingInterviews = InterviewSession::where('status', 'ongoing')->count();
        
        // 4. Recent Projects (take 5)
        $recentProjects = Project::with('creator')->latest()->take(5)->get();

        // 5. Recent Activity / Interviews (take 5)
        $recentInterviews = InterviewSession::with(['project', 'stakeholder.user'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalProjects', 
            'newProjectsThisMonth',
            'totalStakeholders',
            'newStakeholdersThisMonth',
            'totalInterviews',
            'completedInterviews',
            'ongoingInterviews',
            'recentProjects',
            'recentInterviews'
        ));
    }
}
