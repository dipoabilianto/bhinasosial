<?php

declare(strict_types=1);

namespace App\Services\MasterData;

use App\Repositories\MasterData\SubjectRepository;
use App\Services\BaseService;

class SubjectService extends BaseService
{
    protected function repository(): string
    {
        return SubjectRepository::class;
    }
}
