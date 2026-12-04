<?php

declare(strict_types=1);

namespace App\Models\Website;

use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use Searchable;

    protected $fillable = [
        'pertanyaan', 'jawaban', 'kategori', 'urutan', 'status',
    ];

    protected array $searchable = [
        'pertanyaan', 'jawaban',
    ];

    public function scopePublished($query)
    {
        return $query->where('status', 'published')->orderBy('urutan');
    }
}
