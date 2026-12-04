<?php

declare(strict_types=1);

namespace App\Repositories\Academic;

use App\Models\Academic\Schedule;
use App\Repositories\BaseRepository;

class ScheduleRepository extends BaseRepository
{
    protected function model(): string
    {
        return Schedule::class;
    }

    protected function query(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::query()->with([
            'subject:id,kode,nama',
            'teacher:id,nama_lengkap',
            'room:id,nama',
            'schoolDay:id,hari',
            'lessonHour:id,jam_ke,waktu_mulai,waktu_selesai',
            'studyGroup:id,nama',
        ]);
    }

    public function findByStudyGroup(int $studyGroupId, int $semesterId): \Illuminate\Database\Eloquent\Collection
    {
        return $this->query()
            ->where('study_group_id', $studyGroupId)
            ->where('semester_id', $semesterId)
            ->orderBy('school_day_id')
            ->orderBy('lesson_hour_id')
            ->get();
    }

    public function findConflicts(int $teacherId, int $schoolDayId, int $lessonHourId, ?int $excludeId = null): ?Schedule
    {
        $query = $this->query()
            ->where('teacher_id', $teacherId)
            ->where('school_day_id', $schoolDayId)
            ->where('lesson_hour_id', $lessonHourId);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->first();
    }
}
