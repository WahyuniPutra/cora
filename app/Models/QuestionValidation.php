<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionValidation extends Model
{
    use HasFactory;

    protected $table = 'question_validations';
    public $timestamps = true;

    protected $fillable = [
        'message_id',
        'violations',
        'passed',
    ];

    protected $casts = [
        'violations' => 'array',   // biar JSON ↔ array otomatis
        'passed' => 'boolean',
    ];

    // Relasi ke pesan asal (Message)
    public function message()
    {
        return $this->belongsTo(Message::class);
    }

    // Helper scopes
    public function scopePassed($query)
    {
        return $query->where('passed', true);
    }

    public function scopeFailed($query)
    {
        return $query->where('passed', false);
    }
}
