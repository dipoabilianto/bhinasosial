<?php

declare(strict_types=1);

namespace App\Models\Website;

use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Achievement extends Model
{
    use SoftDeletes, Searchable;

    protected $fillable = [
        'judul', 'jenis', 'tingkat', 'tahun',
        'deskripsi', 'cover_img', 'status',
    ];

    protected array $searchable = [
        'judul', 'deskripsi',
    ];

    protected array $filterable = [
        'jenis', 'tingkat', 'tahun', 'status',
    ];

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
        ];
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
}
