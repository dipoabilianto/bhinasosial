<?php

declare(strict_types=1);

namespace Database\Factories\MasterData;

use App\Models\MasterData\AcademicYear;
use Illuminate\Database\Eloquent\Factories\Factory;

class AcademicYearFactory extends Factory
{
    protected $model = AcademicYear::class;

    public function definition(): array
    {
        $year = fake()->numberBetween(2022, 2026);

        return [
            'tahun_awal' => $year,
            'tahun_akhir' => $year + 1,
            'nama' => $year . '/' . ($year + 1),
            'is_active' => false,
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attrs) => ['is_active' => true]);
    }
}
