<?php

namespace App\Http\Controllers\Stakeholder;

use App\Http\Controllers\Controller;
use App\Models\InterviewSession;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Get all stakeholders profiles associated with this user
        $stakeholderIds = $user->stakeholders->pluck('id');

        // Statistics
        $baseQuery = InterviewSession::whereIn('stakeholder_id', $stakeholderIds)
            ->whereHas('stakeholder', function ($q) {
                $q->whereNotNull('ticket_id');
            });

        $totalInterviews = (clone $baseQuery)->count();
        $completedInterviews = (clone $baseQuery)
            ->where('status', 'completed')
            ->count();
        $ongoingInterviews = (clone $baseQuery)
            ->where('status', 'ongoing')
            ->count();

        // Recent Activity (Sessions)
        $recentSessions = InterviewSession::with(['project', 'stakeholder'])
            ->whereIn('stakeholder_id', $stakeholderIds)
            ->whereHas('stakeholder', function ($q) {
                $q->whereNotNull('ticket_id');
            })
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
