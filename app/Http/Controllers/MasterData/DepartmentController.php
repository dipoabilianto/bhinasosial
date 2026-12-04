<?php

declare(strict_types=1);

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Models\MasterData\Department;
use App\Repositories\MasterData\DepartmentRepository;
use Inertia\Inertia;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    public function __construct(
        private DepartmentRepository $repository
    ) {}

    public function index(IndexRequest $request)
    {
        $departments = $this->repository->getAll($request->validated());
        return Inertia::render('MasterData/Department/Index', [
            'departments' => $departments,
        ]);
    }

    public function create()
    {
        return Inertia::render('MasterData/Department/Form', [
            'department' => new Department,
        ]);
    }

    public function edit(Department $department)
    {
        return Inertia::render('MasterData/Department/Form', [
            'department' => $department,
        ]);
    }

    public function store(IndexRequest $request)
    {
        Department::create($request->validate([
            'kode' => [
                'required', 'string', 'max:20',
                Rule::unique('departments', 'kode')->whereNull('deleted_at'),
            ],
            'nama' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ]));
        return redirect()->back()->with('success', 'Jurusan berhasil ditambahkan.');
    }

    public function update(IndexRequest $request, Department $department)
    {
        $department->update($request->validate([
            'kode' => [
                'required', 'string', 'max:20',
                Rule::unique('departments', 'kode')->whereNull('deleted_at')->ignore($department->id),
            ],
            'nama' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ]));
        return redirect()->back()->with('success', 'Jurusan berhasil diperbarui.');
    }

    public function destroy(Department $department)
    {
        $department->delete();
        return redirect()->back()->with('success', 'Jurusan berhasil dihapus.');
    }
}
