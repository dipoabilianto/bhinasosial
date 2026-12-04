<?php

declare(strict_types=1);

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Http\Requests\MasterData\StoreTeacherRequest;
use App\Http\Requests\MasterData\UpdateTeacherRequest;
use App\Models\MasterData\RefJabatan;
use App\Models\MasterData\Subject;
use App\Services\MasterData\TeacherService;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;

class TeacherController extends Controller
{
    public function __construct(
        private TeacherService $service
    ) {}

    public function index(IndexRequest $request)
    {
        $teachers = $this->service->getAll($request->validated());
        return Inertia::render('MasterData/Teacher/Index', [
            'teachers' => $teachers,
            'ref_jabatan' => RefJabatan::active()->get(['id', 'kode', 'nama', 'level']),
        ]);
    }

    public function create()
    {
        return Inertia::render('MasterData/Teacher/Form', [
            'ref_jabatan' => RefJabatan::active()->get(['id', 'kode', 'nama', 'level']),
            'subjects' => Subject::select('id', 'kode', 'nama')->orderBy('nama')->get(),
        ]);
    }

    public function store(StoreTeacherRequest $request): RedirectResponse
    {
        $this->service->create($request->validated());
        return redirect()->back()
            ->with('success', 'Guru berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $teacher = $this->service->findById($id);
        $teacher->load('subjects');
        return Inertia::render('MasterData/Teacher/Form', [
            'teacher' => $teacher,
            'ref_jabatan' => RefJabatan::active()->get(['id', 'kode', 'nama', 'level']),
            'subjects' => Subject::select('id', 'kode', 'nama')->orderBy('nama')->get(),
        ]);
    }

    public function update(UpdateTeacherRequest $request, int $id): RedirectResponse
    {
        $this->service->update($id, $request->validated());
        return redirect()->route('teachers.index')
            ->with('success', 'Guru berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->service->delete($id);
        return redirect()->back()->with('success', 'Guru berhasil dihapus.');
    }
}
