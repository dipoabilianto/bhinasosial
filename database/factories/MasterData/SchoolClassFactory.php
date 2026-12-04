<?php

declare(strict_types=1);

namespace Database\Factories\MasterData;

use App\Models\MasterData\GradeLevel;
use App\Models\MasterData\SchoolClass;
use Illuminate\Database\Eloquent\Factories\Factory;

class SchoolClassFactory extends Factory
{
    protected $model = SchoolClass::class;

    public function definition(): array
    {
        return [
            'grade_level_id' => GradeLevel::factory(),
            'nama' => fake()->unique()->word(),
        ];
    }
}
