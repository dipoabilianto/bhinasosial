<?php

declare(strict_types=1);

namespace Database\Factories\MasterData;

use App\Models\MasterData\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubjectFactory extends Factory
{
    protected $model = Subject::class;

    public function definition(): array
    {
        return [
            'kode' => fake()->unique()->bothify('MP-####'),
            'nama' => fake()->unique()->word(),
            'jenis' => fake()->randomElement(['nasional', 'lokal', 'peminatan']),
            'jam_per_minggu' => fake()->numberBetween(2, 6),
            'is_praktik' => fake()->boolean(),
        ];
    }
}
