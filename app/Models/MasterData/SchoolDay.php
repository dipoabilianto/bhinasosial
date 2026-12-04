<?php

declare(strict_types=1);

namespace App\Models\MasterData;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\SoftDeletes;

class SchoolDay extends Model
{
    use HasFactory, SoftDeletes, Searchable;

    protected $fillable = [
        'hari', 'is_active',
    ];

    protected array $searchable = [
        'hari',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
