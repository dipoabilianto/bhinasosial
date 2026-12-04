<?php

declare(strict_types=1);

namespace Database\Factories\MasterData;

use App\Models\MasterData\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    protected $model = Student::class;

    public function definition(): array
    {
        return [
            'nis' => fake()->unique()->numerify('#########'),
            'nisn' => fake()->unique()->numerify('##########'),
            'nik' => fake()->unique()->numerify('################'),
            'nama_lengkap' => fake()->name(),
            'panggilan' => fake()->firstName(),
            'tempat_lahir' => fake()->city(),
            'tanggal_lahir' => fake()->date(max: '-12 years'),
            'jenis_kelamin' => fake()->randomElement(['L', 'P']),
            'agama' => fake()->randomElement(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Budha']),
            'alamat' => fake()->address(),
            'telepon' => fake()->phoneNumber(),
            'status' => 'aktif',
        ];
    }
}
