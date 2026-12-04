<?php

declare(strict_types=1);

namespace App\Imports;

use App\Models\MasterData\Student;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Validation\Rule;

class StudentImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        return new Student([
            'nis' => $row['nis'],
            'nisn' => $row['nisn'] ?? null,
            'nik' => $row['nik'] ?? null,
            'nama_lengkap' => $row['nama_lengkap'],
            'panggilan' => $row['panggilan'] ?? null,
            'tempat_lahir' => $row['tempat_lahir'] ?? null,
            'tanggal_lahir' => $row['tanggal_lahir'] ?? null,
            'jenis_kelamin' => $row['jenis_kelamin'] ?? 'L',
            'agama' => $row['agama'] ?? null,
            'alamat' => $row['alamat'] ?? null,
            'telepon' => $row['telepon'] ?? null,
            'email' => $row['email'] ?? null,
            'status' => 'aktif',
            'tanggal_masuk' => $row['tanggal_masuk'] ?? now()->toDateString(),
        ]);
    }

    public function rules(): array
    {
        return [
            'nis' => ['required', 'string', 'max:20', Rule::unique('students', 'nis')],
            'nisn' => ['nullable', 'string', 'max:20'],
            'nik' => ['nullable', 'string', 'max:30'],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'panggilan' => ['nullable', 'string', 'max:100'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'jenis_kelamin' => ['nullable', 'in:L,P'],
            'agama' => ['nullable', 'string', 'max:50'],
            'alamat' => ['nullable', 'string'],
            'telepon' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:100'],
            'tanggal_masuk' => ['nullable', 'date'],
        ];
    }

    public function customValidationAttributes(): array
    {
        return [
            'nis' => 'NIS',
            'nama_lengkap' => 'Nama Lengkap',
        ];
    }
}
