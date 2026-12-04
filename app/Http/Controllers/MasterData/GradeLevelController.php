<?php

declare(strict_types=1);

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Models\MasterData\GradeLevel;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;

class GradeLevelController extends Controller
{
    public function index(IndexRequest $request)
    {
        $gradeLevels = GradeLevel::query()
            ->search($request->search, ['tingkat', 'nama'])
            ->orderBy('tingkat')
            ->paginate($request->per_page ?? 10);

        return Inertia::render('MasterData/GradeLevel/Index', [
            'grade_levels' => $gradeLevels,
        ]);
    }

    public function create()
    {
        return Inertia::render('MasterData/GradeLevel/Form', [
            'grade_level' => new GradeLevel,
        ]);
    }

    public function store(IndexRequest $request): RedirectResponse
    {
        GradeLevel::create($request->validate([
            'tingkat' => [
                'required', 'integer', 'min:1', 'max:15',
                Rule::unique('grade_levels', 'tingkat')->whereNull('deleted_at'),
            ],
            'nama' => 'required|string|max:50',
        ]));
        return redirect()->back()->with('success', 'Tingkat kelas berhasil ditambahkan.');
    }

    public function edit(GradeLevel $gradeLevel)
    {
        return Inertia::render('MasterData/GradeLevel/Form', [
            'grade_level' => $gradeLevel,
        ]);
    }

    public function update(IndexRequest $request, GradeLevel $gradeLevel): RedirectResponse
    {
        $gradeLevel->update($request->validate([
            'tingkat' => [
                'required', 'integer', 'min:1', 'max:15',
                Rule::unique('grade_levels', 'tingkat')->whereNull('deleted_at')->ignore($gradeLevel->id),
            ],
            'nama' => 'required|string|max:50',
        ]));
        return redirect()->back()->with('success', 'Tingkat kelas berhasil diperbarui.');
    }

    public function destroy(GradeLevel $gradeLevel): RedirectResponse
    {
        $gradeLevel->delete();
        return redirect()->back()->with('success', 'Tingkat kelas berhasil dihapus.');
    }
}
