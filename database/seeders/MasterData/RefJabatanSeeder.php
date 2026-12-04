<?php

namespace Database\Seeders\MasterData;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RefJabatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jabatans = [
            ['kode' => 'KS', 'nama' => 'Kepala Sekolah'],
            ['kode' => 'WKS', 'nama' => 'Wakil Kepala Sekolah'],
            ['kode' => 'WK', 'nama' => 'Wali Kelas'],
            ['kode' => 'GMP', 'nama' => 'Guru Mata Pelajaran'],
            ['kode' => 'STU', 'nama' => 'Staff Tata Usaha'],
            ['kode' => 'KSL', 'nama' => 'Konselor'],
        ];

        foreach ($jabatans as $j) {
            \App\Models\MasterData\RefJabatan::create($j);
        }
    }
}
