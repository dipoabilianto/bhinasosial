<?php

declare(strict_types=1);

namespace App\Repositories\Academic;

use App\Models\Academic\Attendance;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class AttendanceRepository extends BaseRepository
{
    protected function model(): string
    {
        return Attendance::class;
    }

    protected function query(): Builder
    {
        return parent::query()->with([
            'student:id,nama_lengkap,nis',
            'schedule.subject:id,nama',
            'schedule.studyGroup:id,nama',
        ]);
    }

    public function getAll(array $filters = []): Collection|LengthAwarePaginator
    {
        $query = $this->query();

        $studyGroupIds = $filters['study_group_ids'] ?? null;
        if ($studyGroupIds !== null) {
            $query->where(function ($q) use ($studyGroupIds) {
                $q->whereHas('schedule', fn ($sq) => $sq->whereIn('study_group_id', $studyGroupIds))
                    ->orWhere(function ($oq) use ($studyGroupIds) {
                        $oq->whereNull('schedule_id')
                            ->whereHas('student.classAssignments', fn ($cq) => $cq->whereIn('study_group_id', $studyGroupIds));
                    });
            });
            unset($filters['study_group_ids']);
        }

        if (method_exists($this->model, 'scopeFilterBy')) {
            $query->filterBy($filters);
        }

        if (method_exists($this->model, 'scopeSearch')) {
            $query->search(
                $filters['search'] ?? null,
                $this->searchableColumns() ?? []
            );
        }

        $perPage = (int) ($filters['per_page'] ?? 10);

        return $query->paginate(min(max($perPage, 1), 100));
    }

    public function getByDate(string $date, ?int $studyGroupId = null): Collection
    {
        $query = $this->query()->where('tanggal', $date);

        if ($studyGroupId) {
            $query->whereHas('schedule', fn ($q) => $q->where('study_group_id', $studyGroupId));
        }

        return $query->get();
    }

    public function getMonthlyRecap(int $studentId, int $month, int $year): Collection
    {
        return $this->query()
            ->where('student_id', $studentId)
            ->whereMonth('tanggal', $month)
            ->whereYear('tanggal', $year)
            ->get();
    }

    public function getByDateGroup(string $date, int $studyGroupId): \Illuminate\Database\Eloquent\Collection
    {
        return $this->query()
            ->where('tanggal', $date)
            ->whereHas('schedule', fn ($q) => $q->where('study_group_id', $studyGroupId))
            ->orWhere(function ($q) use ($date, $studyGroupId) {
                $q->whereNull('schedule_id')
                    ->where('tanggal', $date)
                    ->whereHas('student.classAssignments', fn ($sq) => $sq->where('study_group_id', $studyGroupId));
            })
            ->get();
    }

    public function upsertBulk(array $records): void
    {
        foreach ($records as $record) {
            $existing = Attendance::where('student_id', $record['student_id'])
                ->where('tanggal', $record['tanggal'])
                ->where(function ($q) use ($record) {
                    if (isset($record['schedule_id']) && $record['schedule_id']) {
                        $q->where('schedule_id', $record['schedule_id']);
                    } else {
                        $q->whereNull('schedule_id');
                    }
                })
                ->first();

            if ($existing) {
                $existing->update($record);
            } else {
                Attendance::create($record);
            }
        }
    }

    public function getRecapByStatus(int $studentId, int $academicYearId): array
    {
        $recaps = $this->query()
            ->selectRaw("status, COUNT(*) as total")
            ->where('student_id', $studentId)
            ->where('academic_year_id', $academicYearId)
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        return [
            'hadir' => $recaps['hadir'] ?? 0,
            'sakit' => $recaps['sakit'] ?? 0,
            'izin' => $recaps['izin'] ?? 0,
            'alpha' => $recaps['alpha'] ?? 0,
            'terlambat' => $recaps['terlambat'] ?? 0,
        ];
    }
}
