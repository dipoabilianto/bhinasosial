<?php

declare(strict_types=1);

namespace App\Models\Academic;

use App\Models\MasterData\AcademicYear;
use App\Models\MasterData\Semester;
use App\Models\MasterData\Student;
use App\Models\MasterData\StudyGroup;
use App\Models\MasterData\Subject;
use App\Models\MasterData\Teacher;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Score extends Model
{
    use HasFactory, SoftDeletes, Searchable;

    protected $fillable = [
        'academic_year_id', 'semester_id', 'study_group_id',
        'subject_id', 'teacher_id', 'student_id',
        'tipe', 'nama_tugas', 'nilai', 'bobot', 'tanggal',
    ];

    protected array $searchable = [
        'nama_tugas', 'tipe',
    ];

    protected array $filterable = [
        'study_group_id', 'subject_id', 'student_id', 'semester_id', 'tipe',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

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

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
