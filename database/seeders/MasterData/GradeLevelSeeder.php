<?php

declare(strict_types=1);

namespace Database\Seeders\MasterData;

use App\Models\MasterData\GradeLevel;
use Illuminate\Database\Seeder;

class GradeLevelSeeder extends Seeder
{
    public function run(): void
    {
        $levels = [
            ['tingkat' => 10, 'nama' => 'X'],
            ['tingkat' => 11, 'nama' => 'XI'],
            ['tingkat' => 12, 'nama' => 'XII'],
        ];

        foreach ($levels as $level) {
            GradeLevel::create($level);
        }
    }
}
