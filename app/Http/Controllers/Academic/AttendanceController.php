<?php

declare(strict_types=1);

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Models\Academic\Attendance;
use App\Models\Academic\Schedule;
use App\Models\MasterData\AcademicYear;
use App\Models\Academic\ClassAssignment;
use App\Models\MasterData\SchoolDay;
use App\Models\MasterData\StudyGroup;
use App\Services\Academic\AttendanceService;
use Carbon\Carbon;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    private const DAY_MAP = [
        'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu',
    ];

    public function __construct(
        private AttendanceService $service
    ) {}

    public function index(Request $request)
    {
        $filters = $request->all();
        $studyGroupIds = $this->getFilteredStudyGroupIds($request);

        if ($studyGroupIds !== null) {
            $filters['study_group_ids'] = $studyGroupIds->toArray();
        }

        $attendances = $this->service->getAll($filters);
        return Inertia::render('Academic/Attendance/Index', [
            'attendances' => $attendances,
        ]);
    }

    public function create()
    {
        return Inertia::render('Academic/Attendance/Form', [
            'attendance' => new Attendance,
            'schedules' => Schedule::with('studyGroup', 'subject', 'teacher')
                ->select('id', 'study_group_id', 'subject_id', 'teacher_id')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
            'student_id' => 'required|exists:students,id',
            'tanggal' => 'required|date',
            'status' => 'required|in:hadir,izin,sakit,alpha',
            'keterangan' => 'nullable|string|max:255',
        ]);
        $data['academic_year_id'] = $this->getActiveAcademicYearId();
        $this->service->create($data);
        return redirect()->back()->with('success', 'Absensi berhasil ditambahkan.');
    }

    public function take(Request $request)
    {
        $tanggal = $request->input('tanggal', today()->toDateString());
        $studyGroupId = $request->input('study_group_id');
        $user = $request->user();
        $teacher = $user?->teacher;

        $tanggal = Carbon::parse($tanggal);
        $hari = self::DAY_MAP[$tanggal->format('l')] ?? null;

        $schoolDay = $hari ? SchoolDay::where('hari', $hari)->where('is_active', true)->first() : null;

        $studyGroupsQuery = StudyGroup::with('schoolClass')
            ->whereHas('academicYear', fn ($q) => $q->where('is_active', true));

        if ($teacher && !$user->can('keylock.bypass') && !$user->hasRole('super_admin')) {
            $studyGroupsQuery->where(function ($q) use ($teacher) {
                $q->whereHas('schedules', fn ($sq) => $sq->where('teacher_id', $teacher->id))
                    ->orWhere('teacher_id', $teacher->id);
            });
        }

        $studyGroups = $studyGroupsQuery->get(['id', 'nama', 'school_class_id']);

        if (!$studyGroupId && $studyGroups->isNotEmpty()) {
            $studyGroupId = $studyGroups->first()->id;
        }

        $students = collect();
        $schedules = collect();
        $attendances = collect();

        if ($studyGroupId) {
            $students = ClassAssignment::with('student:id,nama_lengkap,nis,nisn')
                ->where('study_group_id', $studyGroupId)
                ->get()
                ->pluck('student');

            if ($schoolDay) {
                $schedulesQuery = Schedule::with([
                    'subject:id,kode,nama',
                    'teacher:id,nama_lengkap',
                    'lessonHour:id,jam_ke,waktu_mulai,waktu_selesai',
                ])
                    ->where('study_group_id', $studyGroupId)
                    ->where('school_day_id', $schoolDay->id);

                if ($teacher && !$user->can('keylock.bypass') && !$user->hasRole('super_admin')) {
                    $schedulesQuery->where('teacher_id', $teacher->id);
                }

                $schedules = $schedulesQuery->orderBy('lesson_hour_id')
                    ->get()
                    ->map(fn ($s) => [
                        'id' => $s->id,
                        'label' => ($s->subject?->nama ?? '-') . ' - Jam ke-' . ($s->lessonHour?->jam_ke ?? '?')
                            . ' (' . optional($s->lessonHour)->waktu_mulai?->format('H:i') . '-' . optional($s->lessonHour)->waktu_selesai?->format('H:i') . ')'
                            . ' - ' . ($s->teacher?->nama_lengkap ?? '-'),
                    ]);
            }

            $attendances = $this->service->getByDateGroup($tanggal->toDateString(), (int) $studyGroupId);
        }

        return Inertia::render('Academic/Attendance/Take', [
            'studyGroups' => $studyGroups,
            'students' => $students->values(),
            'schedules' => $schedules,
            'attendances' => $attendances,
            'tanggal' => $tanggal->toDateString(),
            'studyGroupId' => (int) $studyGroupId,
            'schoolDayName' => $hari,
            'isTeacher' => (bool) $teacher,
        ]);
    }

    public function storeBulk(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tanggal' => 'required|date',
            'schedule_id' => 'nullable|exists:schedules,id',
            'study_group_id' => 'required|exists:study_groups,id',
            'data' => 'required|array|min:1',
            'data.*.student_id' => 'required|exists:students,id',
            'data.*.status' => 'required|in:hadir,izin,sakit,alpha',
            'data.*.jam_masuk' => 'nullable|date_format:H:i',
            'data.*.jam_keluar' => 'nullable|date_format:H:i',
            'data.*.keterangan' => 'nullable|string|max:255',
        ]);

        $academicYearId = $this->getActiveAcademicYearId();

        $records = collect($data['data'])->map(function ($item) use ($data, $academicYearId) {
            return [
                'academic_year_id' => $academicYearId,
                'schedule_id' => $data['schedule_id'],
                'student_id' => $item['student_id'],
                'tanggal' => $data['tanggal'],
                'status' => $item['status'],
                'jam_masuk' => $item['jam_masuk'] ?? null,
                'jam_keluar' => $item['jam_keluar'] ?? null,
                'keterangan' => $item['keterangan'] ?? null,
                'metode' => 'manual',
            ];
        })->toArray();

        $this->service->upsertBulk($records);

        return redirect()->back()->with('success', 'Absensi berhasil disimpan.');
    }

    public function edit(int $id)
    {
        $attendance = $this->service->findById($id);
        return Inertia::render('Academic/Attendance/Form', [
            'attendance' => $attendance,
            'schedules' => Schedule::with('studyGroup', 'subject', 'teacher')
                ->select('id', 'study_group_id', 'subject_id', 'teacher_id')
                ->get(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
            'student_id' => 'required|exists:students,id',
            'tanggal' => 'required|date',
            'status' => 'required|in:hadir,izin,sakit,alpha',
            'keterangan' => 'nullable|string|max:255',
        ]);
        $this->service->update($id, $data);
        return redirect()->back()->with('success', 'Absensi berhasil diperbarui.');
    }

    private function getActiveAcademicYearId(): ?int
    {
        return request('academic_year_id') ?? AcademicYear::where('is_active', true)->value('id');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->service->delete($id);
        return redirect()->back()->with('success', 'Absensi berhasil dihapus.');
    }
}
