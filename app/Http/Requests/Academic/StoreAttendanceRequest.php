<?php

declare(strict_types=1);

namespace App\Http\Requests\Academic;

use Illuminate\Foundation\Http\FormRequest;

class StoreAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('academic.create');
    }

    public function rules(): array
    {
        return [
            'schedule_id' => ['required', 'exists:schedules,id'],
            'date' => ['required', 'date'],
            'student_id' => ['required', 'exists:students,id'],
            'status' => ['required', 'in:hadir,izin,sakit,alpha'],
            'status_hadir' => ['nullable', 'in:tepat_waktu,terlambat'],
        ];
    }

    public function attributes(): array
    {
        return [
            'schedule_id' => 'Jadwal',
            'date' => 'Tanggal',
            'student_id' => 'Siswa',
            'status' => 'Status',
        ];
    }
}
