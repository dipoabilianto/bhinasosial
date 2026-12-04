<?php

declare(strict_types=1);

namespace Database\Factories\MasterData;

use App\Models\MasterData\SchoolProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

class SchoolProfileFactory extends Factory
{
    protected $model = SchoolProfile::class;

    public function definition(): array
    {
        return [
            'nama_sekolah' => 'SMK ' . fake()->company(),
            'npsn' => fake()->unique()->numerify('########'),
            'nss' => fake()->unique()->numerify('###########'),
            'akreditasi' => fake()->randomElement(['A', 'B', 'C']),
            'alamat' => fake()->address(),
            'kelurahan' => fake()->streetName(),
            'kecamatan' => fake()->city(),
            'kota' => fake()->city(),
            'provinsi' => fake()->state(),
            'kode_pos' => fake()->postcode(),
            'email' => fake()->unique()->companyEmail(),
            'telepon' => fake()->phoneNumber(),
            'kepala_sekolah' => fake()->name(),
            'status' => true,
        ];
    }
}
