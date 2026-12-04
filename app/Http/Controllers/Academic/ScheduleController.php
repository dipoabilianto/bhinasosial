<?php

declare(strict_types=1);

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Models\Academic\Schedule;
use App\Models\MasterData\AcademicYear;
use App\Models\MasterData\Department;
use App\Models\MasterData\GradeLevel;
use App\Models\MasterData\LessonHour;
use App\Models\MasterData\Room;
use App\Models\MasterData\SchoolDay;
use App\Models\MasterData\Semester;
use App\Models\MasterData\StudyGroup;
use App\Models\MasterData\Subject;
use App\Models\MasterData\Teacher;
use App\Services\Academic\ScheduleService;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function __construct(
        private ScheduleService $service
    ) {}

    public function index(IndexRequest $request)
    {
        $academicYearId = $request->filled('academic_year_id')
            ? $request->academic_year_id
            : AcademicYear::where('is_active', true)->value('id');

        return Inertia::render('Academic/Schedule/Index', [
            'subjects' => Subject::select('id', 'kode', 'nama')->orderBy('nama')->get(),
            'teachers_with_subjects' => Teacher::select('id', 'nama_lengkap')
                ->with('subjects:id')
                ->orderBy('nama_lengkap')
                ->get(),
            'rooms' => Room::select('id', 'nama')->orderBy('nama')->get(),
            'semesters' => Semester::select('id', 'nama', 'is_active', 'academic_year_id')
                ->with('academicYear:id,nama')
                ->where('academic_year_id', $academicYearId)
                ->orderBy('id')
                ->get(),
            'grade_levels' => GradeLevel::select('id', 'tingkat')->orderBy('tingkat')->get(),
            'departments' => Department::select('id', 'nama')->orderBy('nama')->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Academic/Schedule/Form', [
            'schedule' => new Schedule,
            'academic_years' => AcademicYear::select('id', 'nama')->orderByDesc('id')->get(),
            'semesters' => Semester::select('id', 'nama')->orderByDesc('id')->get(),
            'study_groups' => StudyGroup::select('id', 'nama')->orderBy('nama')->get(),
            'subjects' => Subject::select('id', 'nama')->orderBy('nama')->get(),
            'teachers' => Teacher::select('id', 'nama_lengkap')->orderBy('nama_lengkap')->get(),
            'rooms' => Room::select('id', 'nama')->orderBy('nama')->get(),
            'school_days' => SchoolDay::select('id', 'hari')->orderBy('id')->get()->unique('hari')->values(),
            'lesson_hours' => LessonHour::select('id', 'jam_ke', 'waktu_mulai', 'waktu_selesai')
                ->orderBy('jam_ke')->get(),
        ]);
    }

    public function store(IndexRequest $request): RedirectResponse
    {
        $data = $request->validate([
            'academic_year_id' => 'nullable|exists:academic_years,id',
            'semester_id' => 'required|exists:semesters,id',
            'study_group_id' => 'required|exists:study_groups,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'room_id' => 'required|exists:rooms,id',
            'school_day_id' => 'required|exists:school_days,id',
            'lesson_hour_id' => 'required|exists:lesson_hours,id',
        ]);
        $data['academic_year_id'] ??= AcademicYear::where('is_active', true)->value('id');
        $this->service->create($data);
        return redirect()->back()->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $schedule = $this->service->findById($id);
        return Inertia::render('Academic/Schedule/Form', [
            'schedule' => $schedule,
            'academic_years' => AcademicYear::select('id', 'nama')->orderByDesc('id')->get(),
            'semesters' => Semester::select('id', 'nama')->orderByDesc('id')->get(),
            'study_groups' => StudyGroup::select('id', 'nama')->orderBy('nama')->get(),
            'subjects' => Subject::select('id', 'nama')->orderBy('nama')->get(),
            'teachers' => Teacher::select('id', 'nama_lengkap')->orderBy('nama_lengkap')->get(),
            'rooms' => Room::select('id', 'nama')->orderBy('nama')->get(),
            'school_days' => SchoolDay::select('id', 'hari')->orderBy('id')->get()->unique('hari')->values(),
            'lesson_hours' => LessonHour::select('id', 'jam_ke', 'waktu_mulai', 'waktu_selesai')
                ->orderBy('jam_ke')->get(),
        ]);
    }

    public function update(IndexRequest $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester_id' => 'required|exists:semesters,id',
            'study_group_id' => 'required|exists:study_groups,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'room_id' => 'required|exists:rooms,id',
            'school_day_id' => 'required|exists:school_days,id',
            'lesson_hour_id' => 'required|exists:lesson_hours,id',
        ]);
        $this->service->update($id, $data);
        return redirect()->back()->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $this->service->delete($id);
        return redirect()->back()->with('success', 'Jadwal berhasil dihapus.');
    }

    public function byGroup(Request $request)
    {
        $data = $request->validate([
            'study_group_id' => 'required|exists:study_groups,id',
            'semester_id' => 'nullable|exists:semesters,id',
            'academic_year_id' => 'nullable|exists:academic_years,id',
        ]);

        $semesterId = $data['semester_id'] ?? Semester::where('is_active', true)->value('id');
        $academicYearId = $data['academic_year_id'] ?? AcademicYear::where('is_active', true)->value('id');

        $schedules = Schedule::with(['subject:id,kode,nama', 'teacher:id,nama_lengkap', 'room:id,nama'])
            ->where('study_group_id', $data['study_group_id'])
            ->where('semester_id', $semesterId)
            ->where('academic_year_id', $academicYearId)
            ->get(['id', 'study_group_id', 'subject_id', 'teacher_id', 'room_id', 'school_day_id', 'lesson_hour_id']);

        $schoolDays = SchoolDay::where('is_active', true)->orderBy('id')->get(['id', 'hari'])->unique('hari')->values();
        $lessonHours = LessonHour::orderBy('jam_ke')->get(['id', 'jam_ke', 'waktu_mulai', 'waktu_selesai', 'is_break']);

        return response()->json([
            'schedules' => $schedules,
            'school_days' => $schoolDays,
            'lesson_hours' => $lessonHours,
        ]);
    }

    public function grid(Request $request)
    {
        $data = $request->validate([
            'academic_year_id' => 'nullable|exists:academic_years,id',
            'semester_id' => 'nullable|exists:semesters,id',
            'grade_level_id' => 'nullable|exists:grade_levels,id',
            'department_id' => 'nullable|exists:departments,id',
        ]);

        $academicYearId = $data['academic_year_id'] ?? AcademicYear::where('is_active', true)->value('id');
        $semesterId = $data['semester_id'] ?? Semester::where('is_active', true)->value('id');

        $studyGroups = StudyGroup::select('id', 'nama', 'school_class_id')
            ->with(['schoolClass' => fn($q) => $q->select('id', 'nama', 'grade_level_id')->with('gradeLevel:id,tingkat')])
            ->where('academic_year_id', $academicYearId);

        if (!empty($data['grade_level_id'])) {
            $studyGroups->whereHas('schoolClass', fn($q) => $q->where('grade_level_id', $data['grade_level_id']));
        }
        if (!empty($data['department_id'])) {
            $studyGroups->whereHas('schoolClass', fn($q) => $q->where('department_id', $data['department_id']));
        }

        $studyGroups = $studyGroups->orderBy('nama')->get();
        $groupIds = $studyGroups->pluck('id');

        $schedules = Schedule::with(['subject:id,kode,nama', 'teacher:id,nama_lengkap', 'room:id,nama'])
            ->whereIn('study_group_id', $groupIds)
            ->where('semester_id', $semesterId)
            ->where('academic_year_id', $academicYearId)
            ->get(['id', 'study_group_id', 'subject_id', 'teacher_id', 'room_id', 'school_day_id', 'lesson_hour_id']);

        $keyed = [];
        foreach ($schedules as $s) {
            $keyed["{$s->study_group_id}:{$s->school_day_id}:{$s->lesson_hour_id}"] = $s;
        }

        $schoolDays = SchoolDay::where('is_active', true)->orderBy('id')->get(['id', 'hari'])->unique('hari')->values();
        $lessonHours = LessonHour::orderBy('jam_ke')->get(['id', 'jam_ke', 'waktu_mulai', 'waktu_selesai', 'is_break']);

        return response()->json([
            'study_groups' => $studyGroups,
            'schedules' => $keyed,
            'school_days' => $schoolDays,
            'lesson_hours' => $lessonHours,
        ]);
    }
}
