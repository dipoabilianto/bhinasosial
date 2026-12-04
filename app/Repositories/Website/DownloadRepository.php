<?php

declare(strict_types=1);

namespace App\Repositories\Website;

use App\Models\Website\Download;
use App\Repositories\BaseRepository;

class DownloadRepository extends BaseRepository
{
    protected function model(): string
    {
        return Download::class;
    }

    protected function searchableColumns(): array
    {
        return ['judul', 'kategori'];
    }
}
