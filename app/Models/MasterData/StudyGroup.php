<?php

declare(strict_types=1);

namespace App\Models\MasterData;

use App\Models\Academic\ClassAssignment;
use App\Models\Academic\Schedule;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudyGroup extends Model
{
    use HasFactory, SoftDeletes, Searchable;

    protected $fillable = [
        'academic_year_id', 'school_class_id', 'teacher_id',
        'kode', 'nama', 'kapasitas',
    ];

    protected array $searchable = [
        'nama',
    ];

    protected array $filterable = [
        'academic_year_id',
    ];

    public function scopeSearch(Builder $query, ?string $search, array $columns = []): Builder
    {
        if (blank($search)) {
            return $query;
        }

        $columns = $columns ?: $this->searchable ?? [];

        return $query->where(function (Builder $q) use ($search, $columns) {
            foreach ($columns as $column) {
                $q->orWhere($column, 'like', "%{$search}%");
            }
            $q->orWhereHas('academicYear', fn($sq) => $sq->where('nama', 'like', "%{$search}%"));
        });
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function waliKelas(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    public function classAssignments(): HasMany
    {
        return $this->hasMany(ClassAssignment::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }
}
