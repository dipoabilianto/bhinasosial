<?php

declare(strict_types=1);

namespace App\Models\Website;

use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use Searchable;

    protected $fillable = [
        'judul', 'subjudul', 'deskripsi', 'link', 'tombol_teks', 'gambar', 'gambar_mobile', 'urutan', 'status',
    ];

    protected array $searchable = [
        'judul', 'deskripsi',
    ];

    public function scopePublished($query)
    {
        return $query->where('status', 'published')->orderBy('urutan');
    }
}
