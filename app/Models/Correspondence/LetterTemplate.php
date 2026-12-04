<?php

declare(strict_types=1);

namespace App\Models\Correspondence;

use Illuminate\Database\Eloquent\Model;

class LetterTemplate extends Model
{
    protected $fillable = [
        'nama', 'konten', 'variabel', 'status',
    ];

    protected function casts(): array
    {
        return [
            'variabel' => 'array',
        ];
    }
}
