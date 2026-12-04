<?php

declare(strict_types=1);

namespace Database\Factories\MasterData;

use App\Models\MasterData\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

class RoomFactory extends Factory
{
    protected $model = Room::class;

    public function definition(): array
    {
        return [
            'kode' => fake()->unique()->bothify('RM-####'),
            'nama' => fake()->unique()->word(),
        ];
    }
}
