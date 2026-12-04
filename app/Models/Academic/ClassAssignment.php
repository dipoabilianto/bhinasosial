<?php

declare(strict_types=1);

namespace App\Models\Academic;

use App\Models\MasterData\Student;
use App\Models\MasterData\StudyGroup;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClassAssignment extends Model
{
    use HasFactory, SoftDeletes, Searchable;

    protected $fillable = [
        'study_group_id', 'student_id', 'tanggal_masuk',
    ];

    protected array $filterable = [
        'study_group_id', 'student_id',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_masuk' => 'date:Y-m-d',
        ];
    }

    public function studyGroup(): BelongsTo
    {
        return $this->belongsTo(StudyGroup::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
