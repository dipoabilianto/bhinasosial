<?php

declare(strict_types=1);

namespace App\Http\Requests\MasterData;

use Illuminate\Foundation\Http\FormRequest;

class StoreSchoolProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('master-data.create');
    }

    public function rules(): array
    {
        return [
            'nama_sekolah' => ['required', 'string', 'max:255'],
            'npsn' => ['required', 'string', 'max:20', 'unique:school_profiles,npsn,' . $this->route('school_profile')],
            'nss' => ['nullable', 'string', 'max:30'],
            'akreditasi' => ['nullable', 'string', 'max:10'],
            'alamat' => ['nullable', 'string'],
            'kelurahan' => ['nullable', 'string', 'max:100'],
            'kecamatan' => ['nullable', 'string', 'max:100'],
            'kota' => ['nullable', 'string', 'max:100'],
            'provinsi' => ['nullable', 'string', 'max:100'],
            'kode_pos' => ['nullable', 'string', 'max:10'],
            'email' => ['nullable', 'string', 'email', 'max:100'],
            'website' => ['nullable', 'string', 'url', 'max:100'],
            'telepon' => ['nullable', 'string', 'max:20'],
            'kepala_sekolah' => ['nullable', 'string', 'max:100'],
            'yayasan' => ['nullable', 'string', 'max:255'],
            'visi' => ['nullable', 'string'],
            'misi' => ['nullable', 'string'],
            'sejarah' => ['nullable', 'string'],
            'google_maps' => ['nullable', 'string'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,svg', 'max:2048'],
            'favicon' => ['nullable', 'image', 'mimes:png,ico,svg', 'max:512'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nama_sekolah' => 'Nama Sekolah',
            'npsn' => 'NPSN',
            'logo' => 'Logo',
            'favicon' => 'Favicon',
        ];
    }
}
