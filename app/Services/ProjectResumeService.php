<?php

namespace App\Services;

use App\Models\Project;
use App\Models\ProjectSummary;
use Illuminate\Support\Facades\Auth;

class ProjectResumeService
{
    public function saveProjectResume(Project $project, string $text, array $opts = []): ProjectSummary
    {
        $userId = $opts['user_id'] ?? Auth::id();
        $source = $opts['source_type'] ?? 'llm';
        $html = $opts['summary_html'] ?? null;

        // cari versi terakhir
        $last = ProjectSummary::where('project_id', $project->id)->latest('version')->first();
        $nextVersion = $last ? $last->version + 1 : 1;

        $ps = ProjectSummary::create([
            'project_id' => $project->id,
            'summary' => $text,
            'summary_html' => $html,
            'created_by' => $userId,
            'source_type' => $source,
            'version' => $nextVersion,
            'published' => $opts['published'] ?? true,
            'meta' => $opts['meta'] ?? null,
        ]);

        return $ps;
    }
}
