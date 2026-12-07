<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DataWithdrawal extends Model
{
    use HasFactory;

    public const CHANNEL_WEB_FORM = 'web_form';
    public const CHANNEL_EMAIL = 'email';
    public const CHANNEL_TELEPHONE = 'telephone';

    public const STATUS_RECEIVED = 'received';
    public const STATUS_BLOCKED = 'blocked';
    public const STATUS_DELETING = 'deleting';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_REJECTED = 'rejected';

    public const VERIFICATION_PENDING = 'pending';
    public const VERIFICATION_VERIFIED = 'verified';
    public const VERIFICATION_REJECTED = 'rejected';

    protected $fillable = [
        'project_id',
        'interview_session_id',
        'session_code',
        'channel',
        'requester_note',
        'verification_status',
        'status',
        'received_at',
        'blocked_at',
        'completed_at',
        'deleted_locations',
        'execution_outcome',
        'processed_by',
    ];

    protected $casts = [
        'received_at' => 'datetime',
        'blocked_at' => 'datetime',
        'completed_at' => 'datetime',
        'deleted_locations' => 'array',
    ];

    public static function channels(): array
    {
        return [
            self::CHANNEL_WEB_FORM => __('Form Web'),
            self::CHANNEL_EMAIL => __('Email'),
            self::CHANNEL_TELEPHONE => __('Telepon / WhatsApp'),
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(InterviewSession::class, 'interview_session_id');
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
