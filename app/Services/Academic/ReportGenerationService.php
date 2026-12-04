<?php

declare(strict_types=1);

namespace App\Services\Academic;

use App\Repositories\Academic\ScoreRepository;
use App\Services\BaseService;

class ReportGenerationService extends BaseService
{
    protected function repository(): string
    {
        return ScoreRepository::class;
    }
}
