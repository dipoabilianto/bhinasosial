<?php

declare(strict_types=1);

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Models\Academic\Kkm;
use App\Models\MasterData\GradeLevel;
use App\Models\MasterData\Subject;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;

class KkmController extends Controller
{
    public function index(IndexRequest $request)
    {
        $kkms = Kkm::query()
            ->with(['subject:id,kode,nama', 'gradeLevel:id,tingkat,nama'])
            ->orderBy('id')
            ->paginate($request->per_page ?? 10);

        return Inertia::render('Academic/Kkm/Index', [
            'kkms' => $kkms,
        ]);
    }

    public function create()
    {
        return Inertia::render('Academic/Kkm/Form', [
            'kkm' => new Kkm,
            'subjects' => Subject::select('id', 'kode', 'nama')->orderBy('nama')->get(),
            'grade_levels' => GradeLevel::select('id', 'tingkat', 'nama')->orderBy('tingkat')->get(),
        ]);
    }

    public function store(IndexRequest $request): RedirectResponse
    {
        Kkm::create($request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'grade_level_id' => 'required|exists:grade_levels,id',
            'nilai' => 'required|numeric|min:0|max:100',
        ]));
        return redirect()->back()->with('success', 'KKM berhasil ditambahkan.');
    }

    public function edit(Kkm $kkm)
    {
        return Inertia::render('Academic/Kkm/Form', [
            'kkm' => $kkm,
            'subjects' => Subject::select('id', 'kode', 'nama')->orderBy('nama')->get(),
            'grade_levels' => GradeLevel::select('id', 'tingkat', 'nama')->orderBy('tingkat')->get(),
        ]);
    }

    public function update(IndexRequest $request, Kkm $kkm): RedirectResponse
    {
        $kkm->update($request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'grade_level_id' => 'required|exists:grade_levels,id',
            'nilai' => 'required|numeric|min:0|max:100',
        ]));
        return redirect()->back()->with('success', 'KKM berhasil diperbarui.');
    }

    public function destroy(Kkm $kkm): RedirectResponse
    {
        $kkm->delete();
        return redirect()->back()->with('success', 'KKM berhasil dihapus.');
    }
}
