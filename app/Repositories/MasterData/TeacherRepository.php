<?php

declare(strict_types=1);

namespace App\Repositories\MasterData;

use App\Models\MasterData\Teacher;
use App\Repositories\BaseRepository;

class TeacherRepository extends BaseRepository
{
    protected function model(): string
    {
        return Teacher::class;
    }

    protected function searchableColumns(): array
    {
        return ['nama_lengkap', 'nik', 'nuptk', 'email'];
    }

    protected function query(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::query()
            ->with(['user:id,name,email', 'jabatans:id,kode,nama']);
    }
}
