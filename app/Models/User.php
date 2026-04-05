<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'institution',
        'position',
        'date_of_birth',
        'gender',
        'education',
        'work_status',
        'geographic_location',
        'family_environment',
        'avatar',
    ];

    protected $hidden = [
        'password',
    ];

    /**
     * Disable remember token.
     */
    public function getRememberTokenName()
    {
        return '';
    }

    protected $casts = [
        'email_verified_at' => 'datetime',
        'date_of_birth' => 'date',
    ];

    /**
     * Get the user's age based on date_of_birth.
     */
    public function getAgeAttribute()
    {
        return $this->date_of_birth ? $this->date_of_birth->age : null;
    }

    /* =============================
     |  SCOPES
     ============================= */

    public function scopeStakeholder($query)
    {
        return $query->where('role', 'stakeholder');
    }

    public function scopeAdmin($query)
    {
        return $query->where('role', 'admin');
    }

    public function stakeholders()
    {
        return $this->hasMany(Stakeholder::class);
    }
}
