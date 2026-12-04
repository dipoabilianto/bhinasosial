<?php

declare(strict_types=1);

namespace App\Http\Requests\MasterData;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAcademicYearRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('master-data.update');
    }

    public function rules(): array
    {
        $id = $this->route('academic_year');

        return [
            'kurikulum' => ['nullable', 'string', 'max:100'],
            'tahun_awal' => [
                'required', 'integer', 'min:2000', 'max:2099',
                Rule::unique('academic_years', 'tahun_awal')
                    ->ignore($id)
                    ->whereNull('deleted_at')
                    ->where(fn($q) => $q->where('tahun_akhir', $this->tahun_awal + 1)),
            ],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'tahun_awal' => 'Tahun Awal',
        ];
    }

    public function messages(): array
    {
        return [
            'tahun_awal.unique' => 'Tahun Akademik ' . $this->tahun_awal . '/' . ($this->tahun_awal + 1) . ' sudah ada.',
        ];
    }
}
