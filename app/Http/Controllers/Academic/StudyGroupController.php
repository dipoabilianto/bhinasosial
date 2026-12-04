<?php

declare(strict_types=1);

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Models\MasterData\AcademicYear;
use App\Models\MasterData\Department;
use App\Models\MasterData\GradeLevel;
use App\Models\MasterData\SchoolClass;
use App\Models\MasterData\StudyGroup;
use App\Models\MasterData\Teacher;
use App\Services\Academic\StudyGroupService;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudyGroupController extends Controller
{
    public function __construct(
        private StudyGroupService $service
    ) {}

    public function index(IndexRequest $request)
    {
        $studyGroups = $this->service->getAll($request->validated());
        return Inertia::render('Academic/StudyGroup/Index', [
            'study_groups' => $studyGroups,
            'filters' => $request->validated(),
            'academic_years' => AcademicYear::select('id', 'nama')->orderByDesc('id')->get(),
            'school_classes' => SchoolClass::with('gradeLevel:id,tingkat')->select('id', 'nama', 'grade_level_id')->orderBy('nama')->get(),
            'teachers' => Teacher::select('id', 'nama_lengkap')->orderBy('nama_lengkap')->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Academic/StudyGroup/Form', [
            'study_group' => new StudyGroup,
            'academic_years' => AcademicYear::select('id', 'nama')->orderByDesc('id')->get(),
            'school_classes' => SchoolClass::with('gradeLevel:id,tingkat')->select('id', 'nama', 'grade_level_id')->orderBy('nama')->get(),
            'teachers' => Teacher::select('id', 'nama_lengkap')->orderBy('nama_lengkap')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'school_class_id' => [
                'required',
                'exists:school_classes,id',
                Rule::unique('study_groups', 'school_class_id')
                    ->where('academic_year_id', $request->academic_year_id)
                    ->whereNull('deleted_at'),
            ],
            'teacher_id' => 'nullable|exists:teachers,id',
            'kapasitas' => 'nullable|integer|min:1',
        ]);
        $schoolClass = SchoolClass::findOrFail($data['school_class_id']);
        $data['kode'] = $schoolClass->nama;
        $data['nama'] = $schoolClass->nama;
        $this->service->create($data);
        return redirect()->back()->with('success', 'Rombel berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $studyGroup = $this->service->findById($id);
        return Inertia::render('Academic/StudyGroup/Form', [
            'study_group' => $studyGroup,
            'academic_years' => AcademicYear::select('id', 'nama')->orderByDesc('id')->get(),
            'school_classes' => SchoolClass::with('gradeLevel:id,tingkat')->select('id', 'nama', 'grade_level_id')->orderBy('nama')->get(),
            'teachers' => Teacher::select('id', 'nama_lengkap')->orderBy('nama_lengkap')->get(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'school_class_id' => [
                'required',
                'exists:school_classes,id',
                Rule::unique('study_groups', 'school_class_id')
                    ->where('academic_year_id', $request->academic_year_id)
                    ->whereNull('deleted_at')
                    ->ignore($id),
            ],
            'teacher_id' => 'nullable|exists:teachers,id',
            'kapasitas' => 'nullable|integer|min:1',
        ]);
        $schoolClass = SchoolClass::findOrFail($data['school_class_id']);
        $data['kode'] = $schoolClass->nama;
        $data['nama'] = $schoolClass->nama;
        $this->service->update($id, $data);
        return redirect()->back()->with('success', 'Rombel berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $this->service->delete($id);
        return redirect()->back()->with('success', 'Rombel berhasil dihapus.');
    }
}
