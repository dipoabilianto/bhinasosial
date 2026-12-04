<?php

declare(strict_types=1);

namespace Database\Factories\MasterData;

use App\Models\MasterData\AcademicYear;
use App\Models\MasterData\SchoolClass;
use App\Models\MasterData\StudyGroup;
use App\Models\MasterData\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudyGroupFactory extends Factory
{
    protected $model = StudyGroup::class;

    public function definition(): array
    {
        return [
            'academic_year_id' => AcademicYear::factory(),
            'school_class_id' => SchoolClass::factory(),
            'teacher_id' => Teacher::factory(),
            'kode' => fake()->unique()->bothify('KLS-####'),
            'nama' => fake()->unique()->word(),
            'kapasitas' => fake()->numberBetween(20, 36),
        ];
    }
}
