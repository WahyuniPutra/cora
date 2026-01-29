<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StakeholderSummary extends Model
{
    use HasFactory;

    protected $fillable = ['stakeholder_id', 'summary'];

    public function stakeholder()
    {
        return $this->belongsTo(Stakeholder::class);
    }
}
