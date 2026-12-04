<?php

declare(strict_types=1);

namespace App\Http\Requests\Academic;

use Illuminate\Foundation\Http\FormRequest;

class StoreScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('academic.create');
    }

    public function rules(): array
    {
        return [
            'study_group_id' => ['required', 'exists:study_groups,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'teacher_id' => ['required', 'exists:teachers,id'],
            'day' => ['required', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu'],
            'jam_ke_mulai' => ['required', 'integer', 'min:1'],
            'jam_ke_selesai' => ['required', 'integer', 'min:1'],
            'ruangan' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function attributes(): array
    {
        return [
            'study_group_id' => 'Rombel',
            'subject_id' => 'Mata Pelajaran',
            'teacher_id' => 'Guru',
            'day' => 'Hari',
            'jam_ke_mulai' => 'Jam Mulai',
            'jam_ke_selesai' => 'Jam Selesai',
        ];
    }
}
