<?php

declare(strict_types=1);

namespace Database\Seeders\MasterData;

use App\Models\MasterData\SchoolDay;
use Illuminate\Database\Seeder;

class SchoolDaySeeder extends Seeder
{
    public function run(): void
    {
        $days = [
            ['hari' => 'Senin', 'is_active' => true],
            ['hari' => 'Selasa', 'is_active' => true],
            ['hari' => 'Rabu', 'is_active' => true],
            ['hari' => 'Kamis', 'is_active' => true],
            ['hari' => 'Jumat', 'is_active' => true],
            ['hari' => 'Sabtu', 'is_active' => false],
            ['hari' => 'Minggu', 'is_active' => false],
        ];

        foreach ($days as $day) {
            SchoolDay::create($day);
        }
    }
}
