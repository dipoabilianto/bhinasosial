<?php

declare(strict_types=1);

namespace Database\Factories\MasterData;

use App\Models\MasterData\LessonHour;
use Illuminate\Database\Eloquent\Factories\Factory;

class LessonHourFactory extends Factory
{
    protected $model = LessonHour::class;

    public function definition(): array
    {
        return [
            'jam_ke' => fake()->unique()->numberBetween(1, 10),
            'waktu_mulai' => fake()->time('H:i'),
            'waktu_selesai' => fake()->time('H:i'),
            'durasi_menit' => 45,
        ];
    }
}
