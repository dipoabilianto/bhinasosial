<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\MasterData\AcademicYear;
use App\Models\MasterData\Semester;
use Illuminate\Database\Seeder;

class AcademicYearSeeder extends Seeder
{
    public function run(): void
    {
        $year = AcademicYear::create([
            'tahun_awal' => now()->year,
            'tahun_akhir' => now()->addYear()->year,
            'nama' => now()->year . '/' . now()->addYear()->year,
            'is_active' => true,
        ]);

        Semester::create([
            'academic_year_id' => $year->id,
            'nama' => 'Ganjil',
            'is_active' => true,
            'tanggal_mulai' => now()->startOfYear(),
            'tanggal_selesai' => now()->startOfYear()->addMonths(5),
        ]);

        Semester::create([
            'academic_year_id' => $year->id,
            'nama' => 'Genap',
            'is_active' => false,
            'tanggal_mulai' => now()->startOfYear()->addMonths(6),
            'tanggal_selesai' => now()->startOfYear()->addMonths(11),
        ]);
    }
}
