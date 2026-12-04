<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\MasterData\SchoolProfile;
use Illuminate\Database\Seeder;

class SchoolProfileSeeder extends Seeder
{
    public function run(): void
    {
        SchoolProfile::create([
            'nama_sekolah' => 'SMK Bhina Sosial',
            'npsn' => '12345678',
            'nss' => '321234567890',
            'akreditasi' => 'A',
            'alamat' => 'Jl. Raya Bhina Sosial No. 1',
            'kelurahan' => 'Cipayung',
            'kecamatan' => 'Cipayung',
            'kota' => 'Jakarta Timur',
            'provinsi' => 'DKI Jakarta',
            'kode_pos' => '13870',
            'email' => 'info@smkbhinasosial.sch.id',
            'website' => 'https://smkbhinasosial.sch.id',
            'telepon' => '021-12345678',
            'kepala_sekolah' => 'Drs. H. Ahmad Fauzi, M.Pd.',
            'yayasan' => 'Yayasan Bhina Sosial',
            'visi' => 'Menjadi sekolah unggulan yang menghasilkan lulusan berkarakter, kompeten, dan berdaya saing global.',
            'misi' => 'Menyelenggarakan pendidikan berkualitas yang berorientasi pada pengembangan potensi siswa.',
            'sejarah' => 'SMK Bhina Sosial didirikan pada tahun 2000.',
            'google_maps' => '',
            'sosial_media' => [],
            'status' => true,
        ]);
    }
}
