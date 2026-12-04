<?php

declare(strict_types=1);

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Models\MasterData\Employee;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;

class EmployeeController extends Controller
{
    public function index(IndexRequest $request)
    {
        $employees = Employee::query()
            ->search($request->search, ['nik', 'nama_lengkap', 'jabatan'])
            ->orderBy('nama_lengkap')
            ->paginate($request->per_page ?? 10);

        return Inertia::render('MasterData/Employee/Index', [
            'employees' => $employees,
        ]);
    }

    public function create()
    {
        return Inertia::render('MasterData/Employee/Form', [
            'employee' => new Employee,
        ]);
    }

    public function store(IndexRequest $request): RedirectResponse
    {
        Employee::create($request->validate([
            'nik' => [
                'required', 'string', 'max:20',
                Rule::unique('employees', 'nik')->whereNull('deleted_at'),
            ],
            'nama_lengkap' => 'required|string|max:200',
            'tempat_lahir' => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'required|in:L,P',
            'jabatan' => 'required|string|max:100',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:200',
            'status' => 'nullable|boolean',
        ]));
        return redirect()->back()->with('success', 'Karyawan berhasil ditambahkan.');
    }

    public function edit(Employee $employee)
    {
        return Inertia::render('MasterData/Employee/Form', [
            'employee' => $employee,
        ]);
    }

    public function update(IndexRequest $request, Employee $employee): RedirectResponse
    {
        $employee->update($request->validate([
            'nik' => [
                'required', 'string', 'max:20',
                Rule::unique('employees', 'nik')->whereNull('deleted_at')->ignore($employee->id),
            ],
            'nama_lengkap' => 'required|string|max:200',
            'tempat_lahir' => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'required|in:L,P',
            'jabatan' => 'required|string|max:100',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:200',
            'status' => 'nullable|boolean',
        ]));
        return redirect()->back()->with('success', 'Karyawan berhasil diperbarui.');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        $employee->delete();
        return redirect()->back()->with('success', 'Karyawan berhasil dihapus.');
    }
}
