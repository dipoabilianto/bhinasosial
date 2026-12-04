<?php

declare(strict_types=1);

namespace App\Services\MasterData;

use App\Repositories\MasterData\RefJabatanRepository;
use App\Services\BaseService;

class RefJabatanService extends BaseService
{
    protected function repository(): string
    {
        return RefJabatanRepository::class;
    }
}
