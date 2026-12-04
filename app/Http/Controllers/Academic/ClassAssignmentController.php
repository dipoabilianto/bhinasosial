<?php

declare(strict_types=1);

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Models\Academic\ClassAssignment;
use App\Models\MasterData\AcademicYear;
use App\Models\MasterData\Department;
use App\Models\MasterData\GradeLevel;
use App\Models\MasterData\Student;
use App\Models\MasterData\StudyGroup;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClassAssignmentController extends Controller
{
    public function manage(Request $request)
    {
        $data = $request->validate([
            'academic_year_id' => 'nullable|exists:academic_years,id',
            'grade_level_id' => 'nullable|exists:grade_levels,id',
            'department_id' => 'nullable|exists:departments,id',
        ]);

        $academicYearId = $data['academic_year_id'] ?? AcademicYear::where('is_active', true)->value('id');

        $studyGroupsQuery = StudyGroup::with('schoolClass.gradeLevel:id,tingkat')
            ->where('academic_year_id', $academicYearId)
            ->withCount('classAssignments');

        if (!empty($data['grade_level_id'])) {
            $studyGroupsQuery->whereHas('schoolClass', fn($q) => $q->where('grade_level_id', $data['grade_level_id']));
        }
        if (!empty($data['department_id'])) {
            $studyGroupsQuery->whereHas('schoolClass', fn($q) => $q->where('department_id', $data['department_id']));
        }

        $studyGroups = $studyGroupsQuery->orderBy('nama')->get();

        $students = Student::select('id', 'nis', 'nama_lengkap')
            ->whereDoesntHave('classAssignments', fn($q) => $q->whereHas('studyGroup', fn($sq) => $sq->where('academic_year_id', $academicYearId)))
            ->orderBy('nama_lengkap')
            ->get();

        return Inertia::render('Academic/ClassAssignment/Manage', [
            'study_groups' => $studyGroups,
            'students' => $students,
            'grade_levels' => GradeLevel::select('id', 'tingkat')->orderBy('tingkat')->get(),
            'departments' => Department::select('id', 'nama')->orderBy('nama')->get(),
            'academic_years' => AcademicYear::select('id', 'nama')->orderByDesc('id')->get(),
            'filters' => $data,
        ]);
    }

    public function manageStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'assignments' => 'required|array',
            'assignments.*.student_id' => 'required|distinct|exists:students,id',
            'assignments.*.study_group_id' => 'required|exists:study_groups,id',
            'tanggal_masuk' => 'nullable|date',
        ]);

        $tanggalMasuk = $data['tanggal_masuk'] ?? now()->toDateString();

        DB::transaction(function () use ($data, $tanggalMasuk) {
            foreach ($data['assignments'] as $item) {
                ClassAssignment::create([
                    'student_id' => $item['student_id'],
                    'study_group_id' => $item['study_group_id'],
                    'tanggal_masuk' => $tanggalMasuk,
                ]);
            }
        });

        return redirect()->back()->with('success', 'Penempatan siswa berhasil disimpan.');
    }

    public function index(IndexRequest $request)
    {
        $query = ClassAssignment::query()
            ->with(['studyGroup:id,nama,academic_year_id', 'studyGroup.academicYear:id,nama', 'student:id,nama_lengkap,nis']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('student', fn($q) => $q->where('nama_lengkap', 'like', "%{$search}%")
                ->orWhere('nis', 'like', "%{$search}%"));
        }

        if ($request->filled('study_group_id')) {
            $query->where('study_group_id', $request->study_group_id);
        }

        if ($request->filled('academic_year_id')) {
            $query->whereHas('studyGroup', fn($q) => $q->where('academic_year_id', $request->academic_year_id));
        }

        $assignments = $query->orderBy('id', 'desc')->paginate($request->per_page ?? 10);

        return Inertia::render('Academic/ClassAssignment/Index', [
            'assignments' => $assignments,
            'filters' => $request->only(['search', 'study_group_id']),
            'study_groups' => StudyGroup::select('id', 'nama')->orderBy('nama')->get(),
            'academic_years' => AcademicYear::select('id', 'nama')->orderByDesc('id')->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Academic/ClassAssignment/Form', [
            'assignment' => new ClassAssignment,
            'study_groups' => StudyGroup::select('id', 'nama')->orderBy('nama')->get(),
            'students' => Student::select('id', 'nama_lengkap', 'nis')->orderBy('nama_lengkap')->get(),
        ]);
    }

    public function store(IndexRequest $request): RedirectResponse
    {
        ClassAssignment::create($request->validate([
            'study_group_id' => 'required|exists:study_groups,id',
            'student_id' => 'required|exists:students,id|unique:class_assignments,student_id',
            'tanggal_masuk' => 'nullable|date',
        ]));
        return redirect()->back()->with('success', 'Penempatan siswa berhasil ditambahkan.');
    }

    public function edit(ClassAssignment $classAssignment)
    {
        return Inertia::render('Academic/ClassAssignment/Form', [
            'assignment' => $classAssignment,
            'study_groups' => StudyGroup::select('id', 'nama')->orderBy('nama')->get(),
            'students' => Student::select('id', 'nama_lengkap', 'nis')->orderBy('nama_lengkap')->get(),
        ]);
    }

    public function update(IndexRequest $request, ClassAssignment $classAssignment): RedirectResponse
    {
        $classAssignment->update($request->validate([
            'study_group_id' => 'required|exists:study_groups,id',
            'student_id' => 'required|exists:students,id|unique:class_assignments,student_id,' . $classAssignment->id,
            'tanggal_masuk' => 'nullable|date',
        ]));
        return redirect()->back()->with('success', 'Penempatan siswa berhasil diperbarui.');
    }

    public function destroy(ClassAssignment $classAssignment): RedirectResponse
    {
        $classAssignment->delete();
        return redirect()->back()->with('success', 'Penempatan siswa berhasil dihapus.');
    }
}
