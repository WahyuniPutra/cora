<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterviewSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'stakeholder_id',
        'project_id',
        'status',
        'started_at',
        'ended_at',
        'awaiting_confirmation',
        'summary_generated_at',
        'aoc_step',        // 0 = A, 1 = O, 2 = C
        'aoc_completed',   // true kalau semua fase A-O-C sudah dilewati
        'goal_results',    // Analisis pencapaian goals per poin (JSON)
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
        'summary_generated_at' => 'datetime',
        'awaiting_confirmation' => 'boolean',
        'aoc_step' => 'integer',
        'aoc_completed' => 'boolean',
        'goal_results' => 'array',
    ];

    public function stakeholder()
    {
        return $this->belongsTo(Stakeholder::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class, 'session_id');
    }
}
