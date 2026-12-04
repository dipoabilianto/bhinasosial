<?php

declare(strict_types=1);

namespace App\Repositories\MasterData;

use App\Models\MasterData\RefJabatan;
use App\Repositories\BaseRepository;

class RefJabatanRepository extends BaseRepository
{
    protected function model(): string
    {
        return RefJabatan::class;
    }

    protected function searchableColumns(): array
    {
        return ['kode', 'nama'];
    }
}
