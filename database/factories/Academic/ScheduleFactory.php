<?php

declare(strict_types=1);

namespace Database\Factories\Academic;

use App\Models\Academic\Schedule;
use App\Models\MasterData\AcademicYear;
use App\Models\MasterData\LessonHour;
use App\Models\MasterData\Room;
use App\Models\MasterData\SchoolDay;
use App\Models\MasterData\Semester;
use App\Models\MasterData\StudyGroup;
use App\Models\MasterData\Subject;
use App\Models\MasterData\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

class ScheduleFactory extends Factory
{
    protected $model = Schedule::class;

    public function definition(): array
    {
        return [
            'academic_year_id' => AcademicYear::factory(),
            'semester_id' => Semester::factory(),
            'study_group_id' => StudyGroup::factory(),
            'subject_id' => Subject::factory(),
            'teacher_id' => Teacher::factory(),
            'room_id' => Room::factory(),
            'school_day_id' => SchoolDay::factory(),
            'lesson_hour_id' => LessonHour::factory(),
        ];
    }
}
