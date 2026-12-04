<?php

declare(strict_types=1);

namespace App\Repositories\MasterData;

use App\Models\MasterData\SchoolProfile;
use App\Repositories\BaseRepository;

class SchoolProfileRepository extends BaseRepository
{
    protected function model(): string
    {
        return SchoolProfile::class;
    }

    public function getFirst(): ?SchoolProfile
    {
        return $this->query()->first();
    }

    public function updateOrCreate(array $data): SchoolProfile
    {
        return SchoolProfile::updateOrCreate(['id' => 1], $data);
    }
}
