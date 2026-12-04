<?php

declare(strict_types=1);

namespace Database\Factories\Academic;

use App\Models\Academic\Attendance;
use App\Models\MasterData\AcademicYear;
use App\Models\MasterData\Student;
use App\Models\MasterData\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

class AttendanceFactory extends Factory
{
    protected $model = Attendance::class;

    public function definition(): array
    {
        return [
            'academic_year_id' => AcademicYear::factory(),
            'schedule_id' => \App\Models\Academic\Schedule::factory(),
            'student_id' => Student::factory(),
            'teacher_id' => Teacher::factory(),
            'tanggal' => fake()->date(),
            'jam_masuk' => fake()->time('H:i'),
            'status' => fake()->randomElement(['hadir', 'izin', 'sakit', 'alpha']),
        ];
    }
}
