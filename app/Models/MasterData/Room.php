<?php

declare(strict_types=1);

namespace App\Models\MasterData;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Room extends Model
{
    use HasFactory, SoftDeletes, Searchable;

    protected $fillable = [
        'kode', 'nama', 'tipe', 'kapasitas',
    ];

    protected array $searchable = [
        'kode', 'nama', 'tipe',
    ];
}
