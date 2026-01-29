<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Persona extends Model
{
    use HasFactory;

    protected $table = 'personas';

    protected $fillable = [
        'stakeholder_id',
        'project_id',
        'source_type',          // ad_hoc / admin_seed
        'background_snapshot',  // gabungan background saat generate
        'content',              // persona full (teks hasil LLM)
        'rag_persona_id',
    ];

    public function stakeholder()
    {
        return $this->belongsTo(Stakeholder::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function ragPersona()
    {
        return $this->belongsTo(RagPersona::class, 'rag_persona_id');
    }
}
