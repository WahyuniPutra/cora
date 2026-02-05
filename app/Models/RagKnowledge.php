<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RagKnowledge extends Model
{
    use HasFactory;

    protected $table = 'rag_knowledge';

    protected $fillable = [
        'project_id',
        'question',
        'source_type',   // self_learned, self_repaired, admin_seed, ...
        'is_valid',
        'validated_answer',
        'embedding',
    ];

    protected $casts = [
        'is_valid' => 'boolean',
        'embedding' => 'array',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
