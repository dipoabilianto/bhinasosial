<?php

declare(strict_types=1);

namespace Database\Seeders\MasterData;

use App\Models\MasterData\CompetencySkill;
use App\Models\MasterData\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            [
                'kode' => 'RPL',
                'nama' => 'Rekayasa Perangkat Lunak',
                'deskripsi' => 'Bidang keahlian pengembangan perangkat lunak, web, dan mobile',
                'competency_skills' => [
                    ['kode' => 'RPL1', 'nama' => 'Pengembangan Perangkat Lunak dan Gim', 'deskripsi' => 'Kompetensi keahlian pengembangan aplikasi dan game'],
                    ['kode' => 'RPL2', 'nama' => 'Teknik Komputer dan Informatika', 'deskripsi' => 'Kompetensi keahlian jaringan dan sistem komputer'],
                ],
            ],
            [
                'kode' => 'AKL',
                'nama' => 'Akuntansi dan Keuangan Lembaga',
                'deskripsi' => 'Bidang keahlian akuntansi, perpajakan, dan keuangan',
                'competency_skills' => [
                    ['kode' => 'AKL1', 'nama' => 'Akuntansi dan Keuangan', 'deskripsi' => 'Kompetensi keahlian akuntansi perusahaan dan lembaga'],
                ],
            ],
            [
                'kode' => 'OTKP',
                'nama' => 'Otomatisasi dan Tata Kelola Perkantoran',
                'deskripsi' => 'Bidang keahlian administrasi perkantoran dan manajemen',
                'competency_skills' => [
                    ['kode' => 'OTKP1', 'nama' => 'Otomatisasi Perkantoran', 'deskripsi' => 'Kompetensi keahlian administrasi dan manajemen perkantoran'],
                ],
            ],
            [
                'kode' => 'BDP',
                'nama' => 'Bisnis Daring dan Pemasaran',
                'deskripsi' => 'Bidang keahlian bisnis online dan pemasaran digital',
                'competency_skills' => [
                    ['kode' => 'BDP1', 'nama' => 'Bisnis Daring', 'deskripsi' => 'Kompetensi keahlian e-commerce dan pemasaran digital'],
                ],
            ],
        ];

        foreach ($departments as $dept) {
            $department = Department::create([
                'kode' => $dept['kode'],
                'nama' => $dept['nama'],
                'deskripsi' => $dept['deskripsi'],
            ]);

            foreach ($dept['competency_skills'] as $skill) {
                CompetencySkill::create([
                    'department_id' => $department->id,
                    'kode' => $skill['kode'],
                    'nama' => $skill['nama'],
                    'deskripsi' => $skill['deskripsi'],
                ]);
            }
        }
    }
}
