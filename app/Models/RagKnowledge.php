<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Services\GeminiClient;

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

    protected static function booted(): void
    {
        static::saved(function (RagKnowledge $model) {
            if (app()->environment('testing')) {
                return;
            }

            if (!empty($model->embedding)) {
                return;
            }

            if (!$model->wasRecentlyCreated && !$model->wasChanged(['question', 'validated_answer'])) {
                return;
            }

            $apiKey = config('gemini.api_key');
            if (empty($apiKey)) {
                return;
            }

            $text = (string) ($model->question ?? '');
            if ($text === '') {
                return;
            }

            if (!empty($model->validated_answer)) {
                $text .= "\nAnswer: " . $model->validated_answer;
            }

            try {
                $embedding = app(GeminiClient::class)->embed($text);
                if (!empty($embedding)) {
                    $model->updateQuietly(['embedding' => $embedding]);
                }
            } catch (\Throwable $e) {
                return;
            }
        });
    }
}
