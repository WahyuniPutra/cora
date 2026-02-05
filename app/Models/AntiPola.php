<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Antipola extends Model
{
    use HasFactory;

    protected $table = 'antipola';

    protected $fillable = [
        'code',          // QF1, QF2, ...
        'category',      // Question Formulation, ...
        'description',
        'bad_example',
        'good_example',
        'embedding',
    ];

    protected $casts = [
        'embedding' => 'array',
    ];
}
