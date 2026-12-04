<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageOverride extends Model
{
    protected $fillable = [
        'page_key',
        'is_unlocked',
        'unlocked_by',
        'unlocked_at',
    ];

    protected function casts(): array
    {
        return [
            'is_unlocked' => 'boolean',
            'unlocked_at' => 'datetime',
        ];
    }
}
