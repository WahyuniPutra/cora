<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonaPerceptionEvaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'rag_persona_id',
        'evaluator_id',
        'task_context',
        'evaluation_mode',
        'evaluator_label',
        'llm_model',
        'responses',
        'construct_scores',
        'overall_score',
        'notes',
        'raw_result',
    ];

    protected $casts = [
        'responses' => 'array',
        'construct_scores' => 'array',
        'raw_result' => 'array',
        'overall_score' => 'decimal:2',
    ];

    public function persona()
    {
        return $this->belongsTo(RagPersona::class, 'rag_persona_id');
    }

    public function evaluator()
    {
        return $this->belongsTo(User::class, 'evaluator_id');
    }
}
