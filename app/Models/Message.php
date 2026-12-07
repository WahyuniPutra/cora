<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'sender',
        'content',
        'corrected_content',
        'is_redacted',
        'corrected_at',
        'redacted_at',
        'is_skipped',
        'is_question',
        'validated',
    ];

    protected $casts = [
        'is_redacted' => 'boolean',
        'is_skipped' => 'boolean',
        'is_question' => 'boolean',
        'validated' => 'boolean',
        'corrected_at' => 'datetime',
        'redacted_at' => 'datetime',
    ];

    /**
     * Mengembalikan teks efektif yang boleh digunakan (null jika direksi/dihapus).
     * Teks yang dihapus TIDAK BOLEH disalin ke receipt, laporan elicitor, atau ringkasan proyek.
     */
    public function effectiveContent(): ?string
    {
        if ($this->is_redacted) {
            return null;
        }

        if ($this->corrected_content !== null && trim($this->corrected_content) !== '') {
            return $this->corrected_content;
        }

        return $this->content;
    }

    public function session()
    {
        return $this->belongsTo(InterviewSession::class, 'session_id');
    }
}
