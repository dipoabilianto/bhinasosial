<?php

declare(strict_types=1);

namespace App\Models\Academic;

use App\Models\MasterData\AcademicYear;
use App\Models\MasterData\Semester;
use App\Models\MasterData\Student;
use App\Models\MasterData\StudyGroup;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Report extends Model
{
    use SoftDeletes, Searchable;

    protected $fillable = [
        'academic_year_id', 'semester_id', 'student_id', 'study_group_id',
        'nomor_rapor', 'file_pdf', 'catatan_wali',
        'tinggi_badan', 'berat_badan',
        'jumlah_sakit', 'jumlah_izin', 'jumlah_alpha',
    ];

    protected array $searchable = [
        'nomor_rapor', 'catatan_wali',
    ];

    protected array $filterable = [
        'student_id', 'study_group_id', 'semester_id',
    ];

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

    public function studyGroup(): BelongsTo
    {
        return $this->belongsTo(StudyGroup::class);
    }
}
