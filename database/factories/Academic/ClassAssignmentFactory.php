<?php

declare(strict_types=1);

namespace Database\Factories\Academic;

use App\Models\Academic\ClassAssignment;
use App\Models\MasterData\Student;
use App\Models\MasterData\StudyGroup;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClassAssignmentFactory extends Factory
{
    protected $model = ClassAssignment::class;

    public function definition(): array
    {
        return [
            'study_group_id' => StudyGroup::factory(),
            'student_id' => Student::factory(),
            'tanggal_masuk' => fake()->date(),
        ];
    }
}
