<?php

declare(strict_types=1);

namespace App\Models\Academic;

use App\Models\MasterData\AcademicYear;
use App\Models\MasterData\LessonHour;
use App\Models\MasterData\Room;
use App\Models\MasterData\SchoolDay;
use App\Models\MasterData\Semester;
use App\Models\MasterData\StudyGroup;
use App\Models\MasterData\Subject;
use App\Models\MasterData\Teacher;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Schedule extends Model
{
    use HasFactory, SoftDeletes, Searchable;

    protected $fillable = [
        'academic_year_id', 'semester_id', 'study_group_id',
        'subject_id', 'teacher_id', 'room_id',
        'school_day_id', 'lesson_hour_id',
    ];

    protected array $filterable = [
        'study_group_id', 'subject_id', 'teacher_id', 'school_day_id',
    ];

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    public function studyGroup(): BelongsTo
    {
        return $this->belongsTo(StudyGroup::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function schoolDay(): BelongsTo
    {
        return $this->belongsTo(SchoolDay::class);
    }

    public function lessonHour(): BelongsTo
    {
        return $this->belongsTo(LessonHour::class);
    }
}
