<?php

declare(strict_types=1);

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Models\MasterData\CompetencySkill;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;

class CompetencySkillController extends Controller
{
    public function store(IndexRequest $request): RedirectResponse
    {
        CompetencySkill::create($request->validate([
            'department_id' => 'required|exists:departments,id',
            'kode' => [
                'required', 'string', 'max:20',
                Rule::unique('competency_skills', 'kode')->whereNull('deleted_at'),
            ],
            'nama' => 'required|string|max:200',
            'deskripsi' => 'nullable|string',
        ]));
        return redirect()->back()->with('success', 'Kompetensi keahlian berhasil ditambahkan.');
    }

    public function update(IndexRequest $request, CompetencySkill $competencySkill): RedirectResponse
    {
        $competencySkill->update($request->validate([
            'department_id' => 'required|exists:departments,id',
            'kode' => [
                'required', 'string', 'max:20',
                Rule::unique('competency_skills', 'kode')->whereNull('deleted_at')->ignore($competencySkill->id),
            ],
            'nama' => 'required|string|max:200',
            'deskripsi' => 'nullable|string',
        ]));
        return redirect()->back()->with('success', 'Kompetensi keahlian berhasil diperbarui.');
    }

    public function destroy(CompetencySkill $competencySkill): RedirectResponse
    {
        $competencySkill->delete();
        return redirect()->back()->with('success', 'Kompetensi keahlian berhasil dihapus.');
    }
}
