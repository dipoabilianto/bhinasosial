<?php

declare(strict_types=1);

namespace App\Repositories\Correspondence;

use App\Models\Correspondence\Letter;
use App\Repositories\BaseRepository;

class LetterRepository extends BaseRepository
{
    protected function model(): string
    {
        return Letter::class;
    }

    protected function searchableColumns(): array
    {
        return ['nomor_surat', 'perihal', 'tujuan'];
    }

    protected function query(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::query()->with('template:id,nama', 'pengirim:id,name');
    }
}
