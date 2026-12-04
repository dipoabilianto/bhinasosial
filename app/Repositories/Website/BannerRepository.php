<?php

declare(strict_types=1);

namespace App\Repositories\Website;

use App\Models\Website\Banner;
use App\Repositories\BaseRepository;

class BannerRepository extends BaseRepository
{
    protected function model(): string
    {
        return Banner::class;
    }

    protected function searchableColumns(): array
    {
        return ['judul', 'deskripsi'];
    }
}
