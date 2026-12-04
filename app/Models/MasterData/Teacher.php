<?php

declare(strict_types=1);

namespace App\Models\MasterData;

use App\Models\Academic\Schedule;
use App\Models\Academic\TeacherSubject;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Teacher extends Model
{
    use HasFactory, SoftDeletes, Searchable;

    protected $fillable = [
        'user_id', 'nik', 'nip', 'nuptk', 'nama_lengkap',
        'gelar_depan', 'gelar_belakang', 'tempat_lahir',
        'tanggal_lahir', 'jenis_kelamin', 'agama', 'alamat',
        'telepon', 'email', 'foto', 'status',
        'status_kepegawaian', 'jenis_ptk',
        'jenjang_pendidikan', 'jurusan_pendidikan',
        'sertifikasi', 'tmt_kerja',
    ];

    protected array $searchable = [
        'nik', 'nip', 'nuptk', 'nama_lengkap',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'tmt_kerja' => 'date',
            'status' => 'boolean',
        ];
    }

    public function user(): MorphOne
    {
        return $this->morphOne(User::class, 'userable');
    }

    public function teacherSubjects(): HasMany
    {
        return $this->hasMany(TeacherSubject::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function studyGroups(): HasMany
    {
        return $this->hasMany(StudyGroup::class, 'teacher_id');
    }

    public function jabatans(): BelongsToMany
    {
        return $this->belongsToMany(RefJabatan::class, 'teacher_jabatan', 'teacher_id', 'ref_jabatan_id')
            ->withPivot(['academic_year_id', 'target_type', 'target_id', 'keterangan', 'is_active'])
            ->withTimestamps()
            ->wherePivot('is_active', true);
    }

    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class, 'teacher_subjects', 'teacher_id', 'subject_id')
            ->withPivot('academic_year_id')
            ->withTimestamps();
    }
}
