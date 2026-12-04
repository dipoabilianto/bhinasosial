<?php

declare(strict_types=1);

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Http\Requests\MasterData\StoreStudentRequest;
use App\Http\Requests\MasterData\UpdateStudentRequest;
use App\Imports\StudentImport;
use App\Services\MasterData\StudentService;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class StudentController extends Controller
{
    public function __construct(
        private StudentService $service
    ) {}

    public function index(IndexRequest $request)
    {
        $students = $this->service->getAll($request->validated());
        return Inertia::render('MasterData/Student/Index', [
            'students' => $students,
        ]);
    }

    public function create()
    {
        return Inertia::render('MasterData/Student/Form');
    }

    public function store(StoreStudentRequest $request): RedirectResponse
    {
        $this->service->create($request->validated());
        return redirect()->back()
            ->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $student = $this->service->findById($id);
        return Inertia::render('MasterData/Student/Form', [
            'student' => $student,
        ]);
    }

    public function update(UpdateStudentRequest $request, int $id): RedirectResponse
    {
        $this->service->update($id, $request->validated());
        return redirect()->route('students.index')
            ->with('success', 'Siswa berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->service->delete($id);
        return redirect()->back()->with('success', 'Siswa berhasil dihapus.');
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:2048',
        ]);

        try {
            Excel::import(new StudentImport, $request->file('file'));
            return redirect()->route('students.index')
                ->with('success', 'Data siswa berhasil diimpor.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal mengimpor: ' . $e->getMessage());
        }
    }
}
