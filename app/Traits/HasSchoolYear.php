<?php

declare(strict_types=1);

namespace App\Traits;

use App\Models\MasterData\AcademicYear;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait HasSchoolYear
{
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function scopeByAcademicYear(Builder $query, int|AcademicYear $academicYear): Builder
    {
        $id = $academicYear instanceof AcademicYear ? $academicYear->id : $academicYear;
        return $query->where('academic_year_id', $id);
    }

    public function scopeCurrentAcademicYear(Builder $query): Builder
    {
        return $query->whereHas('academicYear', fn ($q) => $q->where('is_active', true));
    }
}
