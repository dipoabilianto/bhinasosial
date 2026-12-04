<?php

declare(strict_types=1);

namespace App\Http\Requests\MasterData;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('master-data.update');
    }

    public function rules(): array
    {
        $studentId = $this->route('student');
        return [
            'nis' => ['required', 'string', 'max:30', 'unique:students,nis,' . $studentId],
            'nisn' => ['nullable', 'string', 'max:30', 'unique:students,nisn,' . $studentId],
            'nik' => ['nullable', 'string', 'max:20'],
            'nama_lengkap' => ['required', 'string', 'max:200'],
            'panggilan' => ['nullable', 'string', 'max:50'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'jenis_kelamin' => ['nullable', 'in:L,P'],
            'agama' => ['nullable', 'string', 'max:20'],
            'anak_ke' => ['nullable', 'integer', 'min:1'],
            'jumlah_saudara' => ['nullable', 'integer', 'min:0'],
            'alamat' => ['nullable', 'string'],
            'rt_rw' => ['nullable', 'string'],
            'dusun' => ['nullable', 'string'],
            'kelurahan' => ['nullable', 'string'],
            'kecamatan' => ['nullable', 'string'],
            'kode_pos' => ['nullable', 'string'],
            'telepon' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'string', 'email', 'max:100'],
            'tanggal_masuk' => ['nullable', 'date'],
            'nama_ayah' => ['nullable', 'string'],
            'nama_ibu' => ['nullable', 'string'],
            'pekerjaan_ayah' => ['nullable', 'string'],
            'pekerjaan_ibu' => ['nullable', 'string'],
            'status' => ['nullable', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nis' => 'NIS',
            'nisn' => 'NISN',
            'nama_lengkap' => 'Nama Lengkap',
        ];
    }
}
