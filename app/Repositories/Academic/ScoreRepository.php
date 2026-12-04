<?php

declare(strict_types=1);

namespace App\Repositories\Academic;

use App\Models\Academic\Score;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ScoreRepository extends BaseRepository
{
    protected function model(): string
    {
        return Score::class;
    }

    protected function query(): Builder
    {
        return parent::query()->with([
            'student:id,nama_lengkap,nis',
            'subject:id,kode,nama',
            'studyGroup:id,nama',
            'semester:id,nama,academic_year_id',
            'semester.academicYear:id,nama',
        ]);
    }

    public function getAll(array $filters = []): Collection|LengthAwarePaginator
    {
        return $this->query()
            ->filterBy($filters)
            ->search($filters['search'] ?? null, $this->searchableColumns() ?? [])
            ->orderBy('id', 'desc')
            ->paginate(min(max((int)($filters['per_page'] ?? 10), 1), 100));
    }

    public function getByType(int $studentId, int $subjectId, int $semesterId, string $type): Collection
    {
        return $this->query()
            ->where('student_id', $studentId)
            ->where('subject_id', $subjectId)
            ->where('semester_id', $semesterId)
            ->where('tipe', $type)
            ->get();
    }

    public function getAllByStudent(int $studentId, int $semesterId): Collection
    {
        return $this->query()
            ->where('student_id', $studentId)
            ->where('semester_id', $semesterId)
            ->get();
    }

    public function getAverageByType(int $studentId, int $subjectId, int $semesterId, string $type): ?float
    {
        $avg = $this->query()
            ->where('student_id', $studentId)
            ->where('subject_id', $subjectId)
            ->where('semester_id', $semesterId)
            ->where('tipe', $type)
            ->avg('nilai');

        return $avg !== null ? (float) $avg : null;
    }
}
