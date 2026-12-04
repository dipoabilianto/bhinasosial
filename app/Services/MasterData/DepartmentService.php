<?php

declare(strict_types=1);

namespace App\Services\MasterData;

use App\Repositories\MasterData\DepartmentRepository;
use App\Services\BaseService;

class DepartmentService extends BaseService
{
    protected function repository(): string
    {
        return DepartmentRepository::class;
    }
}
