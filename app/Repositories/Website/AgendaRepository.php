<?php

declare(strict_types=1);

namespace App\Repositories\Website;

use App\Models\Website\Agenda;
use App\Repositories\BaseRepository;

class AgendaRepository extends BaseRepository
{
    protected function model(): string
    {
        return Agenda::class;
    }

    protected function searchableColumns(): array
    {
        return ['judul', 'deskripsi', 'lokasi'];
    }
}
