<?php

declare(strict_types=1);

namespace Database\Seeders\Academic;

use App\Models\MasterData\StudyGroup;
use App\Models\MasterData\AcademicYear;
use App\Models\MasterData\SchoolClass;
use App\Models\MasterData\Teacher;
use Illuminate\Database\Seeder;

class StudyGroupSeeder extends Seeder
{
    public function run(): void
    {
        $academicYear = AcademicYear::where('is_active', true)->first();
        if (!$academicYear) return;

        $teachers = Teacher::all();
        $schoolClasses = SchoolClass::all();

        foreach ($schoolClasses as $class) {
            $teacher = $teachers->random();

            StudyGroup::create([
                'academic_year_id' => $academicYear->id,
                'school_class_id' => $class->id,
                'teacher_id' => $teacher->id,
                'kode' => $class->nama,
                'nama' => $class->nama,
                'kapasitas' => 36,
            ]);
        }
    }
}
