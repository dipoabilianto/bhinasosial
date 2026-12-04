<?php

declare(strict_types=1);

namespace Database\Factories\Academic;

use App\Models\Academic\Score;
use App\Models\MasterData\AcademicYear;
use App\Models\MasterData\Semester;
use App\Models\MasterData\Student;
use App\Models\MasterData\StudyGroup;
use App\Models\MasterData\Subject;
use App\Models\MasterData\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

class ScoreFactory extends Factory
{
    protected $model = Score::class;

    public function definition(): array
    {
        return [
            'academic_year_id' => AcademicYear::factory(),
            'semester_id' => Semester::factory(),
            'study_group_id' => StudyGroup::factory(),
            'subject_id' => Subject::factory(),
            'student_id' => Student::factory(),
            'teacher_id' => Teacher::factory(),
            'nilai' => fake()->numberBetween(50, 100),
            'tipe' => fake()->randomElement(['tugas', 'uts', 'uas', 'praktik', 'sikap']),
        ];
    }
}
