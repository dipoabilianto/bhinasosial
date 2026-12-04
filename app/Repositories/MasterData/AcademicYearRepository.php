<?php

declare(strict_types=1);

namespace App\Repositories\MasterData;

use App\Models\MasterData\AcademicYear;
use App\Repositories\BaseRepository;

class AcademicYearRepository extends BaseRepository
{
    protected function model(): string
    {
        return AcademicYear::class;
    }

    protected function searchableColumns(): array
    {
        return ['nama'];
    }

    public function getActive(): ?AcademicYear
    {
        return $this->query()->where('is_active', true)->first();
    }

    public function activate(int $id): AcademicYear
    {
        AcademicYear::query()->update(['is_active' => false]);
        $year = $this->findByIdOrFail($id);
        $year->update(['is_active' => true]);
        return $year->fresh();
    }
}
