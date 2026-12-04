<?php

declare(strict_types=1);

namespace Database\Factories\MasterData;

use App\Models\MasterData\AcademicYear;
use App\Models\MasterData\Semester;
use Illuminate\Database\Eloquent\Factories\Factory;

class SemesterFactory extends Factory
{
    protected $model = Semester::class;

    public function definition(): array
    {
        return [
            'academic_year_id' => AcademicYear::factory(),
            'nama' => fake()->randomElement(['Ganjil', 'Genap']),
            'is_active' => true,
            'tanggal_mulai' => fake()->date(),
            'tanggal_selesai' => fake()->date(),
        ];
    }
}
