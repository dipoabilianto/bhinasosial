<?php

declare(strict_types=1);

namespace App\Models\Academic;

use App\Models\MasterData\AcademicYear;
use App\Models\MasterData\Semester;
use App\Models\MasterData\Student;
use App\Models\MasterData\Subject;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinalScore extends Model
{
    use SoftDeletes, Searchable;

    protected $fillable = [
        'academic_year_id', 'semester_id', 'student_id', 'subject_id',
        'rata_rata_tugas', 'nilai_uts', 'nilai_uas', 'nilai_praktik',
        'nilai_sikap', 'nilai_ekstra', 'nilai_kehadiran',
        'nilai_akhir', 'predikat', 'tuntas',
    ];

    protected array $searchable = [
        'predikat',
    ];

    protected array $filterable = [
        'student_id', 'subject_id', 'semester_id', 'tuntas',
    ];

    protected function casts(): array
    {
        return [
            'tuntas' => 'boolean',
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

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }
}
