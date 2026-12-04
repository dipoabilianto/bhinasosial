<?php

declare(strict_types=1);

namespace App\Models\Website;

use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Agenda extends Model
{
    use SoftDeletes, Searchable;

    protected $fillable = [
        'judul', 'tanggal_mulai', 'tanggal_selesai',
        'jam', 'lokasi', 'deskripsi', 'status',
    ];

    protected array $searchable = [
        'judul', 'deskripsi', 'lokasi',
    ];

    protected array $filterable = [
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'jam' => 'datetime',
        ];
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
}
