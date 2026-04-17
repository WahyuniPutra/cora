<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Services\GeminiClient;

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

    public function ppsEvaluations()
    {
        return $this->hasMany(PersonaPerceptionEvaluation::class, 'rag_persona_id');
    }

    public function ppsEvaluation()
    {
        return $this->hasOne(PersonaPerceptionEvaluation::class, 'rag_persona_id')->latestOfMany();
    }

    protected static function booted(): void
    {
        static::saved(function (RagPersona $model) {
            if (app()->environment('testing')) {
                return;
            }

            if (!empty($model->embedding)) {
                return;
            }

            if (
                !$model->wasRecentlyCreated &&
                !$model->wasChanged(['domain', 'role', 'tags', 'content', 'rating', 'source_type'])
            ) {
                return;
            }

            $apiKey = config('gemini.api_key');
            if (empty($apiKey)) {
                return;
            }

            $text = trim(($model->domain ?? '') . ' ' . ($model->role ?? '') . ' ' . ($model->tags ?? ''));

            $content = $model->content;
            if (is_string($content)) {
                $text .= "\n" . mb_substr($content, 0, 500);
            } elseif (is_array($content)) {
                $narrative = $content['json_schema']['result']['narative'] ?? '';
                if (is_string($narrative) && $narrative !== '') {
                    $text .= "\n" . mb_substr($narrative, 0, 500);
                } else {
                    $text .= "\n" . mb_substr(json_encode($content, JSON_UNESCAPED_UNICODE) ?: '', 0, 500);
                }
            }

            $text = trim($text);
            if ($text === '') {
                return;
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
