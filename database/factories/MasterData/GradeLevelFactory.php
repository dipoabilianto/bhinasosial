<?php

declare(strict_types=1);

namespace Database\Factories\MasterData;

use App\Models\MasterData\GradeLevel;
use Illuminate\Database\Eloquent\Factories\Factory;

class GradeLevelFactory extends Factory
{
    protected $model = GradeLevel::class;

    public function definition(): array
    {
        return [
            'tingkat' => fake()->unique()->numberBetween(1, 12),
            'nama' => fake()->unique()->word(),
        ];
    }
}
