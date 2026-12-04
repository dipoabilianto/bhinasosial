<?php

declare(strict_types=1);

namespace App\Models\MasterData;

use App\Models\Academic\Kkm;
use App\Models\Academic\TeacherSubject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subject extends Model
{
    use HasFactory, SoftDeletes, Searchable;

    protected $fillable = [
        'department_id', 'competency_skill_id', 'kode',
        'nama', 'jenis', 'jam_per_minggu', 'is_praktik',
    ];

    protected array $searchable = [
        'kode', 'nama',
    ];

    protected function casts(): array
    {
        return [
            'is_praktik' => 'boolean',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function competencySkill(): BelongsTo
    {
        return $this->belongsTo(CompetencySkill::class);
    }

    public function kkm(): HasMany
    {
        return $this->hasMany(Kkm::class);
    }

    public function teacherSubjects(): HasMany
    {
        return $this->hasMany(TeacherSubject::class);
    }
}
