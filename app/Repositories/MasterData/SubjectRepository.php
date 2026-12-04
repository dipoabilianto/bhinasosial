<?php

declare(strict_types=1);

namespace App\Repositories\MasterData;

use App\Models\MasterData\Subject;
use App\Repositories\BaseRepository;

class SubjectRepository extends BaseRepository
{
    protected function model(): string
    {
        return Subject::class;
    }

    protected function searchableColumns(): array
    {
        return ['kode', 'nama'];
    }

    protected function query(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::query()->with('department:id,nama');
    }
}
