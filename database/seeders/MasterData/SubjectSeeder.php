<?php

declare(strict_types=1);

namespace Database\Seeders\MasterData;

use App\Models\MasterData\CompetencySkill;
use App\Models\MasterData\Department;
use App\Models\MasterData\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $nasional = [
            ['kode' => 'AGM', 'nama' => 'Pendidikan Agama dan Budi Pekerti', 'jenis' => 'nasional', 'jam_per_minggu' => 3],
            ['kode' => 'PKN', 'nama' => 'Pendidikan Pancasila dan Kewarganegaraan', 'jenis' => 'nasional', 'jam_per_minggu' => 2],
            ['kode' => 'BIN', 'nama' => 'Bahasa Indonesia', 'jenis' => 'nasional', 'jam_per_minggu' => 3],
            ['kode' => 'MTK', 'nama' => 'Matematika', 'jenis' => 'nasional', 'jam_per_minggu' => 4],
            ['kode' => 'BIG', 'nama' => 'Bahasa Inggris', 'jenis' => 'nasional', 'jam_per_minggu' => 3],
            ['kode' => 'PJOK', 'nama' => 'Pendidikan Jasmani Olahraga dan Kesehatan', 'jenis' => 'nasional', 'jam_per_minggu' => 2],
            ['kode' => 'SBK', 'nama' => 'Seni Budaya dan Kewirausahaan', 'jenis' => 'nasional', 'jam_per_minggu' => 2],
            ['kode' => 'SEJ', 'nama' => 'Sejarah Indonesia', 'jenis' => 'nasional', 'jam_per_minggu' => 2],
        ];

        foreach ($nasional as $mapel) {
            Subject::create($mapel);
        }

        $kejuruan = [
            'RPL' => [
                ['kode' => 'RPL-DAS', 'nama' => 'Dasar-Dasar Pengembangan Perangkat Lunak', 'jenis' => 'kejuruan', 'jam_per_minggu' => 6, 'is_praktik' => true],
                ['kode' => 'RPL-PW', 'nama' => 'Pemrograman Web', 'jenis' => 'kejuruan', 'jam_per_minggu' => 6, 'is_praktik' => true],
                ['kode' => 'RPL-PD', 'nama' => 'Pemrograman Desktop', 'jenis' => 'kejuruan', 'jam_per_minggu' => 4, 'is_praktik' => true],
                ['kode' => 'RPL-PM', 'nama' => 'Pemrograman Mobile', 'jenis' => 'kejuruan', 'jam_per_minggu' => 4, 'is_praktik' => true],
                ['kode' => 'RPL-BD', 'nama' => 'Basis Data', 'jenis' => 'kejuruan', 'jam_per_minggu' => 4, 'is_praktik' => true],
                ['kode' => 'RPL-PJ', 'nama' => 'Pemrograman Berorientasi Objek', 'jenis' => 'kejuruan', 'jam_per_minggu' => 4, 'is_praktik' => true],
            ],
            'AKL' => [
                ['kode' => 'AKL-DAS', 'nama' => 'Dasar-Dasar Akuntansi', 'jenis' => 'kejuruan', 'jam_per_minggu' => 4],
                ['kode' => 'AKL-KEU', 'nama' => 'Akuntansi Keuangan', 'jenis' => 'kejuruan', 'jam_per_minggu' => 6],
                ['kode' => 'AKL-PAJ', 'nama' => 'Perpajakan', 'jenis' => 'kejuruan', 'jam_per_minggu' => 4],
                ['kode' => 'AKL-KOM', 'nama' => 'Komputer Akuntansi', 'jenis' => 'kejuruan', 'jam_per_minggu' => 4, 'is_praktik' => true],
                ['kode' => 'AKL-ANG', 'nama' => 'Anggaran Perusahaan', 'jenis' => 'kejuruan', 'jam_per_minggu' => 4],
            ],
            'OTKP' => [
                ['kode' => 'OTKP-DAS', 'nama' => 'Dasar-Dasar Administrasi Perkantoran', 'jenis' => 'kejuruan', 'jam_per_minggu' => 4],
                ['kode' => 'OTKP-KOM', 'nama' => 'Komputer Administrasi Perkantoran', 'jenis' => 'kejuruan', 'jam_per_minggu' => 6, 'is_praktik' => true],
                ['kode' => 'OTKP-MAN', 'nama' => 'Manajemen Perkantoran', 'jenis' => 'kejuruan', 'jam_per_minggu' => 4],
                ['kode' => 'OTKP-HUM', 'nama' => 'Hubungan Masyarakat', 'jenis' => 'kejuruan', 'jam_per_minggu' => 3],
                ['kode' => 'OTKP-ARS', 'nama' => 'Arsip Digital', 'jenis' => 'kejuruan', 'jam_per_minggu' => 3, 'is_praktik' => true],
            ],
            'BDP' => [
                ['kode' => 'BDP-DAS', 'nama' => 'Dasar-Dasar Bisnis Daring', 'jenis' => 'kejuruan', 'jam_per_minggu' => 4],
                ['kode' => 'BDP-ECO', 'nama' => 'E-Commerce', 'jenis' => 'kejuruan', 'jam_per_minggu' => 6, 'is_praktik' => true],
                ['kode' => 'BDP-MAR', 'nama' => 'Pemasaran Digital', 'jenis' => 'kejuruan', 'jam_per_minggu' => 4, 'is_praktik' => true],
                ['kode' => 'BDP-DES', 'nama' => 'Desain Produk Digital', 'jenis' => 'kejuruan', 'jam_per_minggu' => 3, 'is_praktik' => true],
                ['kode' => 'BDP-LOG', 'nama' => 'Logistik dan Distribusi', 'jenis' => 'kejuruan', 'jam_per_minggu' => 3],
            ],
        ];

        $departments = Department::with('competencySkills')->get();

        foreach ($kejuruan as $kodeDept => $mapels) {
            $dept = $departments->firstWhere('kode', $kodeDept);
            if (!$dept) continue;

            $firstSkillId = $dept->competencySkills->first()?->id;

            foreach ($mapels as $mapel) {
                Subject::create([
                    'department_id' => $dept->id,
                    'competency_skill_id' => $firstSkillId,
                    'kode' => $mapel['kode'],
                    'nama' => $mapel['nama'],
                    'jenis' => $mapel['jenis'],
                    'jam_per_minggu' => $mapel['jam_per_minggu'],
                    'is_praktik' => $mapel['is_praktik'] ?? false,
                ]);
            }
        }
    }
}
