<?php

declare(strict_types=1);

namespace App\Http\Requests\MasterData;

use App\Models\MasterData\Semester;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSemesterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('master-data.update');
    }

    public function rules(): array
    {
        $semesterId = $this->route('semester');

        return [
            'academic_year_id' => [
                'prohibited',
            ],
            'is_active' => ['nullable', 'boolean'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after:tanggal_mulai'],
        ];
    }

    public function attributes(): array
    {
        return [
            'academic_year_id' => 'Tahun Akademik',
            'tanggal_mulai' => 'Tanggal Mulai',
            'tanggal_selesai' => 'Tanggal Selesai',
        ];
    }
}
