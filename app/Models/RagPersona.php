<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RagPersona extends Model
{
    use HasFactory;

    protected $table = 'rag_personas';

    protected $fillable = [
        'domain',
        'role',
        'tags',
        'content',
        'source_type',
        'rating',
        'embedding',
    ];

    protected $casts = [
        'content' => 'array',
        'embedding' => 'array',
    ];

    public function personas()
    {
        return $this->hasMany(Persona::class, 'rag_persona_id');
    }
}
