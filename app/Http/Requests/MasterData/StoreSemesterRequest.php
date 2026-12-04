<?php

declare(strict_types=1);

namespace App\Http\Requests\MasterData;

use App\Models\MasterData\Semester;
use Illuminate\Foundation\Http\FormRequest;

class StoreSemesterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('master-data.create');
    }

    public function rules(): array
    {
        return [
            'academic_year_id' => [
                'required',
                'exists:academic_years,id',
                function ($attr, $value, $fail) {
                    $count = Semester::where('academic_year_id', $value)->count();
                    if ($count >= 2) {
                        $fail('Tahun akademik ini sudah memiliki 2 semester (Ganjil & Genap).');
                    }
                },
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
