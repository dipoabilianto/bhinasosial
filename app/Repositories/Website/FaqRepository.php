<?php

declare(strict_types=1);

namespace App\Repositories\Website;

use App\Models\Website\Faq;
use App\Repositories\BaseRepository;

class FaqRepository extends BaseRepository
{
    protected function model(): string
    {
        return Faq::class;
    }

    protected function searchableColumns(): array
    {
        return ['pertanyaan', 'jawaban'];
    }
}
