<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'code',
        'label',
        'max_uses',
        'start_time',
        'end_time',
        'expires_at', // Legacy, bisa dihapus nanti atau disamakan dengan end_time
        'goal',
        'use_proto_persona',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'expires_at' => 'datetime',
        'use_proto_persona' => 'boolean',
    ];

    protected static function booted()
    {
        static::creating(function ($ticket) {
            if (empty($ticket->code)) {
                $ticket->code = 'TKT-' . strtoupper(Str::random(10));
            }
        });
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'ticket_users', 'ticket_id', 'user_id')
            ->withTimestamps();
    }

    public function stakeholders()
    {
        return $this->hasMany(Stakeholder::class);
    }
}
