<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RmarReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'decision_under_review',
        'decision_holder',
        'setting',
        'authorized_sources',
        'participant_facing_versions',
        'affected_actions',
        'release_owner_name',
        'ai_tool_verified',
        'hidden_metadata_checked',
        'project_exclusions',
        'unanswerable_question_tested',
        'unanswerable_question_prompt',
        'unanswerable_question_result',
        'fictional_me4_tested',
        'fictional_me4_notes',
        'fictional_correction_tested',
        'fictional_correction_notes',
        'updated_by',
    ];

    protected $casts = [
        'ai_tool_verified' => 'boolean',
        'hidden_metadata_checked' => 'boolean',
        'unanswerable_question_tested' => 'boolean',
        'fictional_me4_tested' => 'boolean',
        'fictional_correction_tested' => 'boolean',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
