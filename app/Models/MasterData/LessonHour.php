<?php

declare(strict_types=1);

namespace App\Models\MasterData;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\SoftDeletes;

class LessonHour extends Model
{
    use HasFactory, SoftDeletes, Searchable;

    protected $fillable = [
        'jam_ke', 'waktu_mulai', 'waktu_selesai', 'durasi_menit', 'is_break',
    ];

    protected array $searchable = [
        'jam_ke',
    ];

    protected function casts(): array
    {
        return [
            'waktu_mulai' => 'datetime:H:i',
            'waktu_selesai' => 'datetime:H:i',
            'is_break' => 'boolean',
        ];
    }
}
