<?php

declare(strict_types=1);

namespace App\Http\Requests\MasterData;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSubjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('master-data.create');
    }

    public function rules(): array
    {
        $subject = $this->route('subject');

        return [
            'kode' => [
                'required', 'string', 'max:20',
                Rule::unique('subjects', 'kode')
                    ->whereNull('deleted_at')
                    ->ignore($subject?->id),
            ],
            'nama' => ['required', 'string', 'max:200'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'jenis' => ['required', 'in:nasional,lokal,peminatan'],
            'jam_per_minggu' => ['required', 'integer', 'min:0'],
            'is_praktik' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'kode' => 'Kode',
            'nama' => 'Nama Mata Pelajaran',
            'jenis' => 'Jenis',
            'jam_per_minggu' => 'Jam per Minggu',
        ];
    }
}
