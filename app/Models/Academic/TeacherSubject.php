<?php

declare(strict_types=1);

namespace App\Models\Academic;

use App\Models\MasterData\AcademicYear;
use App\Models\MasterData\Subject;
use App\Models\MasterData\Teacher;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class TeacherSubject extends Model
{
    use SoftDeletes, Searchable;

    protected $fillable = [
        'academic_year_id', 'teacher_id', 'subject_id',
    ];

    protected array $filterable = [
        'academic_year_id', 'teacher_id', 'subject_id',
    ];

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }
}
