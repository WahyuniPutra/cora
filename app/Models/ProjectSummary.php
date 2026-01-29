<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProjectSummary extends Model
{
    use HasFactory;

    protected $table = 'project_summaries';

    protected $fillable = [
        'project_id',
        'summary',
        'summary_html',
        'created_by',
        'source_type',
        'version',
        'published',
        'meta',
    ];

    protected $casts = [
        'published' => 'boolean',
        'meta' => 'array',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }
}
