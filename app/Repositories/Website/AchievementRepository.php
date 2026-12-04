<?php

declare(strict_types=1);

namespace App\Repositories\Website;

use App\Models\Website\Achievement;
use App\Repositories\BaseRepository;

class AchievementRepository extends BaseRepository
{
    protected function model(): string
    {
        return Achievement::class;
    }

    protected function searchableColumns(): array
    {
        return ['judul', 'deskripsi'];
    }
}
