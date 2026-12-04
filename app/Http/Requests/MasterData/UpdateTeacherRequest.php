<?php

declare(strict_types=1);

namespace App\Http\Requests\MasterData;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTeacherRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('master-data.update');
    }

    public function rules(): array
    {
        return [
            'nik' => ['nullable', 'string', 'max:20', 'unique:teachers,nik,' . $this->route('teacher')],
            'nip' => ['nullable', 'string', 'max:30'],
            'nuptk' => ['nullable', 'string', 'max:20', 'unique:teachers,nuptk,' . $this->route('teacher')],
            'nama_lengkap' => ['required', 'string', 'max:200'],
            'gelar_depan' => ['nullable', 'string', 'max:50'],
            'gelar_belakang' => ['nullable', 'string', 'max:50'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'jenis_kelamin' => ['nullable', 'in:L,P'],
            'agama' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'telepon' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'string', 'email', 'max:100'],
            'password' => ['nullable', 'string', 'min:6'],
            'status_kepegawaian' => ['nullable', 'string', 'max:50'],
            'jenjang_pendidikan' => ['nullable', 'string', 'max:20'],
            'jurusan_pendidikan' => ['nullable', 'string', 'max:100'],
            'sertifikasi' => ['nullable', 'string', 'max:200'],
            'tmt_kerja' => ['nullable', 'date'],
            'jabatan_ids' => ['nullable', 'array'],
            'jabatan_ids.*' => ['exists:ref_jabatan,id'],
            'subject_ids' => ['nullable', 'array'],
            'subject_ids.*' => ['exists:subjects,id'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nama_lengkap' => 'Nama Lengkap',
        ];
    }
}
