<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FalseValid extends Model
{
    use HasFactory;

    protected $table = 'falsevalid';

    protected $fillable = [
        'message_id',
        'original_question',
        'violations',        // JSON
        'repair_question',
        'repair_passed',
    ];

    protected $casts = [
        'violations' => 'array',
        'repair_passed' => 'boolean',
    ];

    public function message()
    {
        return $this->belongsTo(Message::class);
    }
}
