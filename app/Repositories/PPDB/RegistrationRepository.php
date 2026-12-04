<?php

declare(strict_types=1);

namespace App\Repositories\PPDB;

use App\Models\PPDB\Registration;
use App\Repositories\BaseRepository;

class RegistrationRepository extends BaseRepository
{
    protected function model(): string
    {
        return Registration::class;
    }

    protected function searchableColumns(): array
    {
        return ['nama_lengkap', 'nomor_pendaftaran', 'nomor_ujian', 'nik', 'nisn'];
    }

    protected function query(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::query()->with('wave:id,nama,jalur');
    }
}
