<?php

declare(strict_types=1);

namespace App\Models\Website;

use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Model;

class Download extends Model
{
    use Searchable;

    protected $fillable = [
        'judul', 'file', 'kategori', 'format', 'ukuran', 'unduhan', 'status',
    ];

    protected array $searchable = [
        'judul', 'kategori',
    ];

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
}
