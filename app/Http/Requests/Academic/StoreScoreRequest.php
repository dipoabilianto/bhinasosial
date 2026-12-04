<?php

declare(strict_types=1);

namespace App\Http\Requests\Academic;

use Illuminate\Foundation\Http\FormRequest;

class StoreScoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('academic.create');
    }

    public function rules(): array
    {
        return [
            'schedule_id' => ['required', 'exists:schedules,id'],
            'student_id' => ['required', 'exists:students,id'],
            'kkm_id' => ['required', 'exists:kkm,id'],
            'jenis' => ['required', 'in:pengetahuan,keterampilan'],
            'nilai' => ['required', 'numeric', 'between:0,100'],
            'semester_id' => ['required', 'exists:semesters,id'],
        ];
    }

    public function attributes(): array
    {
        return [
            'schedule_id' => 'Jadwal',
            'student_id' => 'Siswa',
            'nilai' => 'Nilai',
        ];
    }
}
