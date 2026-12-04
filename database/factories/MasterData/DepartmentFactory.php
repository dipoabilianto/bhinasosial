<?php

declare(strict_types=1);

namespace Database\Factories\MasterData;

use App\Models\MasterData\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

class DepartmentFactory extends Factory
{
    protected $model = Department::class;

    public function definition(): array
    {
        return [
            'kode' => fake()->unique()->bothify('JRS-####'),
            'nama' => fake()->unique()->word(),
            'deskripsi' => fake()->optional()->sentence(),
        ];
    }
}
