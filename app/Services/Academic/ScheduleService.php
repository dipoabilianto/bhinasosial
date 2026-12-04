<?php

declare(strict_types=1);

namespace App\Services\Academic;

use App\Repositories\Academic\ScheduleRepository;
use App\Services\BaseService;

class ScheduleService extends BaseService
{
    protected function repository(): string
    {
        return ScheduleRepository::class;
    }
}
