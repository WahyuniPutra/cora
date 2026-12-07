<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsentQuestion extends Model
{
    use HasFactory;

    public const STAGE_PRE_INTERVIEW = 'pre_interview';
    public const STAGE_DURING_INTERVIEW = 'during_interview';
    public const STAGE_POST_INTERVIEW = 'post_interview';

    public const STATUS_OPEN = 'open';
    public const STATUS_ANSWERED = 'answered';

    protected $fillable = [
        'interview_session_id',
        'project_id',
        'user_id',
        'stage',
        'question_text',
        'status',
        'admin_response',
        'responded_by',
        'responded_at',
    ];

    protected $casts = [
        'responded_at' => 'datetime',
    ];

    public function session(): BelongsTo
    {
        return $this->belongsTo(InterviewSession::class, 'interview_session_id');
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function responder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responded_by');
    }
}
