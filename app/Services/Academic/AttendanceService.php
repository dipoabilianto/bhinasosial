<?php

declare(strict_types=1);

namespace App\Services\Academic;

use App\Repositories\Academic\AttendanceRepository;
use App\Services\BaseService;

class AttendanceService extends BaseService
{
    protected function repository(): string
    {
        return AttendanceRepository::class;
    }

    public function getByDateGroup(string $date, int $studyGroupId): \Illuminate\Database\Eloquent\Collection
    {
        return $this->repository->getByDateGroup($date, $studyGroupId);
    }

    public function upsertBulk(array $records): void
    {
        $this->repository->upsertBulk($records);
    }
}
