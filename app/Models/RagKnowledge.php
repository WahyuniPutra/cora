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
        'validated_answer',
        'source_type',   // self_learned, self_repaired, admin_seed, ...
        'is_valid',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
