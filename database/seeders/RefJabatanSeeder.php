<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\MasterData\RefJabatan;
use Illuminate\Database\Seeder;

class RefJabatanSeeder extends Seeder
{
    public function run(): void
    {
        $jabatans = [
            ['kode' => 'KEPSEK', 'nama' => 'Kepala Sekolah', 'level' => 'sekolah', 'urutan' => 1],
            ['kode' => 'WAKA_KUR', 'nama' => 'Wakil Kepala bidang Kurikulum', 'level' => 'sekolah', 'urutan' => 2],
            ['kode' => 'WAKA_KESISWAAN', 'nama' => 'Wakil Kepala bidang Kesiswaan', 'level' => 'sekolah', 'urutan' => 3],
            ['kode' => 'WAKA_SARPRAS', 'nama' => 'Wakil Kepala bidang Sarana Prasarana', 'level' => 'sekolah', 'urutan' => 4],
            ['kode' => 'WAKA_HUMAS', 'nama' => 'Wakil Kepala bidang Humas', 'level' => 'sekolah', 'urutan' => 5],
            ['kode' => 'KAPROG', 'nama' => 'Kepala Program Keahlian', 'level' => 'jurusan', 'urutan' => 6],
            ['kode' => 'BK', 'nama' => 'Guru Bimbingan Konseling', 'level' => 'sekolah', 'urutan' => 7],
            ['kode' => 'WALAS', 'nama' => 'Wali Kelas', 'level' => 'sekolah', 'urutan' => 8],
            ['kode' => 'PEM_OSIS', 'nama' => 'Pembina OSIS', 'level' => 'ekskul', 'urutan' => 9],
            ['kode' => 'PEM_PRAMUKA', 'nama' => 'Pembina Pramuka', 'level' => 'ekskul', 'urutan' => 10],
            ['kode' => 'BENDAHARA', 'nama' => 'Bendahara Sekolah', 'level' => 'sekolah', 'urutan' => 11],
            ['kode' => 'KATU_PUS', 'nama' => 'Kepala Tata Usaha / Administrasi', 'level' => 'sekolah', 'urutan' => 12],
            ['kode' => 'LAB', 'nama' => 'Kepala Laboratorium', 'level' => 'sekolah', 'urutan' => 13],
            ['kode' => 'PERPUS', 'nama' => 'Kepala Perpustakaan', 'level' => 'sekolah', 'urutan' => 14],
            ['kode' => 'PEM_UKS', 'nama' => 'Pembina UKS', 'level' => 'sekolah', 'urutan' => 15],
        ];

        foreach ($jabatans as $jabatan) {
            RefJabatan::updateOrCreate(
                ['kode' => $jabatan['kode']],
                $jabatan
            );
        }
    }
}
