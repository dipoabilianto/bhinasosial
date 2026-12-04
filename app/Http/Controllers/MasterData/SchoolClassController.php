<?php

declare(strict_types=1);

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Models\MasterData\CompetencySkill;
use App\Models\MasterData\Department;
use App\Models\MasterData\GradeLevel;
use App\Models\MasterData\SchoolClass;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;

class SchoolClassController extends Controller
{
    public function index(IndexRequest $request)
    {
        $schoolClasses = SchoolClass::query()
            ->with(['gradeLevel:id,tingkat,nama', 'department:id,kode,nama', 'competencySkill:id,kode,nama'])
            ->search($request->search, ['nama'])
            ->orderBy('nama')
            ->paginate($request->per_page ?? 10);

        return Inertia::render('MasterData/SchoolClass/Index', [
            'school_classes' => $schoolClasses,
            'grade_levels' => GradeLevel::select('id', 'nama', 'tingkat')->orderBy('tingkat')->get(),
            'departments' => Department::select('id', 'kode', 'nama')->orderBy('nama')->get(),
            'competency_skills' => CompetencySkill::select('id', 'department_id', 'kode', 'nama')->orderBy('nama')->get(),
            'class_counts' => SchoolClass::selectRaw('grade_level_id, department_id, count(*) as total')
                ->groupBy('grade_level_id', 'department_id')
                ->get()
                ->mapWithKeys(fn($item) => [
                    $item->grade_level_id . '_' . ($item->department_id ?? 0) => $item->total,
                ]),
        ]);
    }

    public function create()
    {
        return Inertia::render('MasterData/SchoolClass/Form', [
            'school_class' => new SchoolClass,
            'grade_levels' => GradeLevel::select('id', 'nama', 'tingkat')->orderBy('tingkat')->get(),
            'departments' => Department::select('id', 'kode', 'nama')->orderBy('nama')->get(),
            'competency_skills' => CompetencySkill::select('id', 'department_id', 'kode', 'nama')->orderBy('nama')->get(),
            'class_counts' => SchoolClass::selectRaw('grade_level_id, department_id, count(*) as total')
                ->groupBy('grade_level_id', 'department_id')
                ->get()
                ->mapWithKeys(fn($item) => [
                    $item->grade_level_id . '_' . ($item->department_id ?? 0) => $item->total,
                ]),
        ]);
    }

    public function store(IndexRequest $request): RedirectResponse
    {
        $data = $request->validate([
            'grade_level_id' => 'required|exists:grade_levels,id',
            'department_id' => 'required|exists:departments,id',
            'competency_skill_id' => 'nullable|exists:competency_skills,id',
        ]);

        $gradeLevel = GradeLevel::findOrFail($data['grade_level_id']);
        $department = Department::findOrFail($data['department_id']);
        $kode = $department->kode;

        $count = SchoolClass::where('grade_level_id', $data['grade_level_id'])
            ->where('department_id', $data['department_id'])
            ->count();

        $data['nama'] = trim($gradeLevel->nama . ' ' . $kode . ' ' . ($count + 1));

        SchoolClass::create($data);
        return redirect()->route('school-classes.index')
            ->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function edit(SchoolClass $schoolClass)
    {
        return Inertia::render('MasterData/SchoolClass/Form', [
            'school_class' => $schoolClass->load('department:id,kode,nama', 'competencySkill:id,kode,nama'),
            'grade_levels' => GradeLevel::select('id', 'nama', 'tingkat')->orderBy('tingkat')->get(),
            'departments' => Department::select('id', 'kode', 'nama')->orderBy('nama')->get(),
            'competency_skills' => CompetencySkill::select('id', 'department_id', 'kode', 'nama')->orderBy('nama')->get(),
            'class_counts' => SchoolClass::selectRaw('grade_level_id, department_id, count(*) as total')
                ->groupBy('grade_level_id', 'department_id')
                ->get()
                ->mapWithKeys(fn($item) => [
                    $item->grade_level_id . '_' . ($item->department_id ?? 0) => $item->total,
                ]),
        ]);
    }

    public function update(IndexRequest $request, SchoolClass $schoolClass): RedirectResponse
    {
        $data = $request->validate([
            'grade_level_id' => 'required|exists:grade_levels,id',
            'department_id' => 'required|exists:departments,id',
            'competency_skill_id' => 'nullable|exists:competency_skills,id',
        ]);

        $gradeLevel = GradeLevel::findOrFail($data['grade_level_id']);
        $department = Department::findOrFail($data['department_id']);
        $kode = $department->kode;

        $count = SchoolClass::where('grade_level_id', $data['grade_level_id'])
            ->where('department_id', $data['department_id'])
            ->where('id', '!=', $schoolClass->id)
            ->count();

        $data['nama'] = trim($gradeLevel->nama . ' ' . $kode . ' ' . ($count + 1));

        $schoolClass->update($data);
        return redirect()->route('school-classes.index')
            ->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(SchoolClass $schoolClass): RedirectResponse
    {
        $schoolClass->delete();
        return redirect()->back()->with('success', 'Kelas berhasil dihapus.');
    }
}
