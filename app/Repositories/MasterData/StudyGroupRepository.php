<?php

declare(strict_types=1);

namespace App\Repositories\MasterData;

use App\Models\MasterData\StudyGroup;
use App\Repositories\BaseRepository;

class StudyGroupRepository extends BaseRepository
{
    protected function model(): string
    {
        return StudyGroup::class;
    }

    protected function searchableColumns(): array
    {
        return ['kode', 'nama'];
    }

    protected function query(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::query()
            ->with([
                'academicYear:id,nama',
                'schoolClass:id,nama',
                'schoolClass.gradeLevel:id,tingkat',
                'waliKelas:id,nama_lengkap',
            ])
            ->withCount('classAssignments');
    }
}
