<?php

declare(strict_types=1);

namespace App\Repositories\MasterData;

use App\Models\MasterData\Department;
use App\Repositories\BaseRepository;

class DepartmentRepository extends BaseRepository
{
    protected function model(): string
    {
        return Department::class;
    }

    protected function searchableColumns(): array
    {
        return ['kode', 'nama'];
    }

    protected function query(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::query()->with('competencySkills');
    }
}
