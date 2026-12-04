<?php

declare(strict_types=1);

namespace App\Repositories\MasterData;

use App\Models\MasterData\Student;
use App\Repositories\BaseRepository;

class StudentRepository extends BaseRepository
{
    protected function model(): string
    {
        return Student::class;
    }

    protected function searchableColumns(): array
    {
        return ['nama_lengkap', 'nis', 'nisn', 'nik'];
    }

    protected function query(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::query()->with('user:id,name,email', 'parent:id,nama_ayah,nama_ibu');
    }
}
