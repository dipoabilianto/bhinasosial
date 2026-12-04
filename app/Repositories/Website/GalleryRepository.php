<?php

declare(strict_types=1);

namespace App\Repositories\Website;

use App\Models\Website\Gallery;
use App\Repositories\BaseRepository;

class GalleryRepository extends BaseRepository
{
    protected function model(): string
    {
        return Gallery::class;
    }

    protected function searchableColumns(): array
    {
        return ['judul', 'deskripsi'];
    }

    protected function query(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::query()->with('items');
    }
}
