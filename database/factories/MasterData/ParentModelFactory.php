<?php

declare(strict_types=1);

namespace Database\Factories\MasterData;

use App\Models\MasterData\ParentModel;
use Illuminate\Database\Eloquent\Factories\Factory;

class ParentModelFactory extends Factory
{
    protected $model = ParentModel::class;

    public function definition(): array
    {
        return [
            'nik_ayah' => fake()->nik(),
            'nama_ayah' => fake()->name('male'),
            'pekerjaan_ayah' => fake()->jobTitle(),
            'nik_ibu' => fake()->nik(),
            'nama_ibu' => fake()->name('female'),
            'pekerjaan_ibu' => fake()->jobTitle(),
            'alamat' => fake()->address(),
            'telepon' => fake()->phoneNumber(),
            'email' => fake()->safeEmail(),
        ];
    }
}
