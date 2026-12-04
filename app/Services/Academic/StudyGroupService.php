<?php

declare(strict_types=1);

namespace App\Services\Academic;

use App\Repositories\MasterData\StudyGroupRepository;
use App\Services\BaseService;

class StudyGroupService extends BaseService
{
    protected function repository(): string
    {
        return StudyGroupRepository::class;
    }
}
