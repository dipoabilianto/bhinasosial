<?php

declare(strict_types=1);

namespace Database\Factories\MasterData;

use App\Models\MasterData\SchoolDay;
use Illuminate\Database\Eloquent\Factories\Factory;

class SchoolDayFactory extends Factory
{
    protected $model = SchoolDay::class;

    public function definition(): array
    {
        return [
            'hari' => fake()->unique()->randomElement(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']),
            'is_active' => true,
        ];
    }
}
