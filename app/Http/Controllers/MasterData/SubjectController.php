<?php

declare(strict_types=1);

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Http\Requests\MasterData\StoreSubjectRequest;
use App\Models\MasterData\Department;
use App\Models\MasterData\Subject;
use App\Repositories\MasterData\SubjectRepository;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;

class SubjectController extends Controller
{
    public function __construct(
        private SubjectRepository $repository
    ) {}

    public function index(IndexRequest $request)
    {
        $subjects = $this->repository->getAll($request->validated());
        return Inertia::render('MasterData/Subject/Index', [
            'subjects' => $subjects,
            'departments' => Department::select('id', 'nama')->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('MasterData/Subject/Form', [
            'subject' => new Subject,
            'departments' => Department::select('id', 'nama')->get(),
        ]);
    }

    public function edit(Subject $subject)
    {
        return Inertia::render('MasterData/Subject/Form', [
            'subject' => $subject,
            'departments' => Department::select('id', 'nama')->get(),
        ]);
    }

    public function store(StoreSubjectRequest $request): RedirectResponse
    {
        Subject::create($request->validated());
        return redirect()->back()->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function update(StoreSubjectRequest $request, Subject $subject): RedirectResponse
    {
        $subject->update($request->validated());
        return redirect()->back()->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function destroy(Subject $subject): RedirectResponse
    {
        $subject->delete();
        return redirect()->back()->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}
