<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Academic\ClassAssignment;
use App\Models\Academic\FinalScore;
use App\Models\Academic\Kkm;
use App\Models\Academic\Score;
use App\Models\Academic\TeacherSubject;
use App\Models\MasterData\AcademicYear;
use App\Models\MasterData\GradeLevel;
use App\Models\MasterData\Semester;
use App\Models\MasterData\Student;
use App\Models\MasterData\Subject;
use App\Models\MasterData\Teacher;
use App\Services\Academic\ScoreCalculationService;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $activeYear = AcademicYear::where('is_active', true)->firstOrFail();
        $semesters = Semester::where('academic_year_id', $activeYear->id)->get();
        $ganjil = $semesters->firstWhere('nama', 'Ganjil');
        $genap = $semesters->firstWhere('nama', 'Genap');
        $gradeLevels = GradeLevel::all();
        $subjects = Subject::all();
        $teachers = Teacher::all();
        $students = Student::all();

        $this->seedKkm($subjects, $gradeLevels);
        $this->seedTeacherSubjects($activeYear, $subjects, $teachers);

        foreach ([$ganjil, $genap] as $semester) {
            if (!$semester) continue;
            $this->seedScores($activeYear, $semester, $subjects, $students);
            $this->seedFinalScores($activeYear, $semester, $subjects, $students);
        }

        $this->command->info('Dummy data seeded successfully!');
    }

    private function seedKkm($subjects, $gradeLevels): void
    {
        $count = 0;
        foreach ($subjects as $subject) {
            foreach ($gradeLevels as $gradeLevel) {
                Kkm::firstOrCreate([
                    'subject_id' => $subject->id,
                    'grade_level_id' => $gradeLevel->id,
                ], [
                    'nilai' => rand(70, 78),
                ]);
                $count++;
            }
        }
        $this->command->info("KKM: {$count} entries created.");
    }

    private function seedTeacherSubjects($activeYear, $subjects, $teachers): void
    {
        $count = 0;
        foreach ($subjects as $subject) {
            $teacher = $teachers->random();
            TeacherSubject::firstOrCreate([
                'academic_year_id' => $activeYear->id,
                'teacher_id' => $teacher->id,
                'subject_id' => $subject->id,
            ]);
            $count++;
        }
        $this->command->info("TeacherSubject: {$count} entries created.");
    }

    private function seedScores($activeYear, $semester, $subjects, $students): void
    {
        $scoreTypes = ['Tugas' => [4, 6], 'UTS' => [1, 1], 'UAS' => [1, 1], 'Praktik' => [2, 3]];
        $studentStudyGroups = ClassAssignment::pluck('study_group_id', 'student_id');

        $count = 0;
        foreach ($subjects as $subject) {
            foreach ($students as $student) {
                $studyGroupId = $studentStudyGroups->get($student->id);
                if (!$studyGroupId) continue;

                foreach ($scoreTypes as $tipe => [$min, $max]) {
                    for ($i = 0; $i < rand($min, $max); $i++) {
                        $nilai = match ($tipe) {
                            'Tugas' => rand(50, 100),
                            'UTS' => rand(45, 98),
                            'UAS' => rand(50, 100),
                            'Praktik' => rand(55, 100),
                            default => rand(50, 100),
                        };

                        Score::create([
                            'academic_year_id' => $activeYear->id,
                            'semester_id' => $semester->id,
                            'study_group_id' => $studyGroupId,
                            'subject_id' => $subject->id,
                            'student_id' => $student->id,
                            'tipe' => $tipe,
                            'nilai' => $nilai,
                            'bobot' => 100,
                            'tanggal' => now()->subDays(rand(1, 90)),
                        ]);
                        $count++;
                    }
                }
            }
        }
        $this->command->info("Scores {$semester->nama}: {$count} entries created.");
    }

    private function seedFinalScores($activeYear, $semester, $subjects, $students): void
    {
        $calculationService = app(ScoreCalculationService::class);
        $count = 0;

        foreach ($subjects as $subject) {
            foreach ($students as $student) {
                try {
                    $calculationService->calculateFinalScore(
                        $student->id,
                        $subject->id,
                        $semester->id,
                        $activeYear->id,
                    );
                    $count++;
                } catch (\Exception $e) {
                    // skip if calculation fails
                }
            }
        }
        $this->command->info("FinalScores {$semester->nama}: {$count} entries created.");
    }
}
