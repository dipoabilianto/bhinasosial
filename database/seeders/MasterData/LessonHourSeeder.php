<?php

declare(strict_types=1);

namespace Database\Seeders\MasterData;

use App\Models\MasterData\LessonHour;
use Illuminate\Database\Seeder;

class LessonHourSeeder extends Seeder
{
    public function run(): void
    {
        $hours = [
            ['jam_ke' => 1, 'waktu_mulai' => '07:00', 'waktu_selesai' => '07:45', 'durasi_menit' => 45],
            ['jam_ke' => 2, 'waktu_mulai' => '07:45', 'waktu_selesai' => '08:30', 'durasi_menit' => 45],
            ['jam_ke' => 3, 'waktu_mulai' => '08:30', 'waktu_selesai' => '09:15', 'durasi_menit' => 45],
            ['jam_ke' => 4, 'waktu_mulai' => '09:15', 'waktu_selesai' => '10:00', 'durasi_menit' => 45],
            ['jam_ke' => 5, 'waktu_mulai' => '10:15', 'waktu_selesai' => '11:00', 'durasi_menit' => 45],
            ['jam_ke' => 6, 'waktu_mulai' => '11:00', 'waktu_selesai' => '11:45', 'durasi_menit' => 45],
            ['jam_ke' => 7, 'waktu_mulai' => '11:45', 'waktu_selesai' => '12:30', 'durasi_menit' => 45],
            ['jam_ke' => 8, 'waktu_mulai' => '13:00', 'waktu_selesai' => '13:45', 'durasi_menit' => 45],
            ['jam_ke' => 9, 'waktu_mulai' => '13:45', 'waktu_selesai' => '14:30', 'durasi_menit' => 45],
            ['jam_ke' => 10, 'waktu_mulai' => '14:30', 'waktu_selesai' => '15:15', 'durasi_menit' => 45],
        ];

        foreach ($hours as $hour) {
            LessonHour::create($hour);
        }
    }
}
