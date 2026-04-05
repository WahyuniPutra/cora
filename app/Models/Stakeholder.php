<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stakeholder extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'project_id',
        'ticket_id',
        'role_label',
        // 'background', // Removed
        'daily_routine',
        'current_constraints',
        'future_expectations',
        'tech_literacy',
        'personal_story',
        'motivation',
        'communication_style',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function sessions()
    {
        return $this->hasMany(InterviewSession::class);
    }

    // app/Models/Stakeholder.php

    public function personas()
    {
        return $this->hasMany(\App\Models\Persona::class);
    }

    public function summary()
    {
        return $this->hasOne(StakeholderSummary::class);
    }


}
