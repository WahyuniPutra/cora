<?php

namespace App\Http\Controllers\Stakeholder;

use App\Http\Controllers\Controller;
use App\Models\InterviewSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get all stakeholders profiles associated with this user
        $stakeholderIds = $user->stakeholders->pluck('id');

        // Statistics
        $totalInterviews = InterviewSession::whereIn('stakeholder_id', $stakeholderIds)->count();
        $completedInterviews = InterviewSession::whereIn('stakeholder_id', $stakeholderIds)
            ->where('status', 'completed')
            ->count();
        $ongoingInterviews = InterviewSession::whereIn('stakeholder_id', $stakeholderIds)
            ->where('status', 'ongoing')
            ->count();

        // Recent Activity (Sessions)
        $recentSessions = InterviewSession::with(['project', 'stakeholder'])
            ->whereIn('stakeholder_id', $stakeholderIds)
            ->latest()
            ->take(5)
            ->get();

        return view('stakeholder.dashboard', compact(
            'totalInterviews',
            'completedInterviews',
            'ongoingInterviews',
            'recentSessions'
        ));
    }
}
