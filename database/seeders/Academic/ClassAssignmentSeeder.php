<?php

declare(strict_types=1);

namespace Database\Seeders\Academic;

use App\Models\Academic\ClassAssignment;
use App\Models\MasterData\StudyGroup;
use App\Models\MasterData\AcademicYear;
use App\Models\MasterData\GradeLevel;
use App\Models\MasterData\Student;
use App\Models\MasterData\SchoolClass;
use Illuminate\Database\Seeder;

class ClassAssignmentSeeder extends Seeder
{
    public function run(): void
    {
        $academicYear = AcademicYear::where('is_active', true)->first();
        if (!$academicYear) return;

        $students = Student::all();
        $studyGroups = StudyGroup::all();

        // Assign only ~60% of students, leave the rest unassigned
        // so the "Atur Rombel" manage page has demo data to work with
        $studentsToAssign = $students->take(25);

        $studentIndex = 0;
        $studentsPerGroup = max(1, intdiv($studentsToAssign->count(), $studyGroups->count()));

        foreach ($studyGroups as $group) {
            $schoolClass = SchoolClass::find($group->school_class_id);
            if (!$schoolClass) continue;

            for ($i = 0; $i < $studentsPerGroup && $studentIndex < $studentsToAssign->count(); $i++) {
                $student = $studentsToAssign->get($studentIndex);

                ClassAssignment::create([
                    'study_group_id' => $group->id,
                    'student_id' => $student->id,
                    'tanggal_masuk' => now()->subMonths(rand(1, 6)),
                ]);

                $studentIndex++;
            }
        }
    }
}
