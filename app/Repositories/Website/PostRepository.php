<?php

declare(strict_types=1);

namespace App\Repositories\Website;

use App\Models\Website\Post;
use App\Repositories\BaseRepository;

class PostRepository extends BaseRepository
{
    protected function model(): string
    {
        return Post::class;
    }

    protected function searchableColumns(): array
    {
        return ['judul', 'konten'];
    }

    protected function query(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::query()->with('author:id,name');
    }
}
