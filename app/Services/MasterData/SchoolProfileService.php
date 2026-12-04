<?php

declare(strict_types=1);

namespace App\Services\MasterData;

use App\Models\MasterData\SchoolProfile;
use App\Repositories\MasterData\SchoolProfileRepository;
use App\Services\BaseService;

class SchoolProfileService extends BaseService
{
    protected function repository(): string
    {
        return SchoolProfileRepository::class;
    }

    public function getFirst(): ?SchoolProfile
    {
        return $this->repository->getFirst();
    }

    public function updateOrCreate(array $data): SchoolProfile
    {
        return $this->repository->updateOrCreate($data);
    }
}
