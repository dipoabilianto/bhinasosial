<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Enums\ScoreType;
use App\Models\Academic\Score;
use App\Models\MasterData\Student;
use App\Models\MasterData\Subject;
use App\Models\MasterData\AcademicYear;
use App\Models\MasterData\Semester;
use App\Services\Academic\ScoreCalculationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScoreCalculationServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_calculates_final_score(): void
    {
        $student = Student::factory()->create();
        $subject = Subject::factory()->create();
        $semester = Semester::factory()->create();
        $academicYear = AcademicYear::factory()->create();

        Score::factory()->count(3)->create([
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'semester_id' => $semester->id,
            'tipe' => ScoreType::Tugas->value,
            'nilai' => 80,
        ]);

        Score::factory()->create([
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'semester_id' => $semester->id,
            'tipe' => ScoreType::UTS->value,
            'nilai' => 85,
        ]);

        Score::factory()->create([
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'semester_id' => $semester->id,
            'tipe' => ScoreType::UAS->value,
            'nilai' => 90,
        ]);

        $service = app(ScoreCalculationService::class);

        $finalScore = $service->calculateFinalScore(
            $student->id,
            $subject->id,
            $semester->id,
            $academicYear->id
        );

        $this->assertNotNull($finalScore);
        $this->assertEquals($student->id, $finalScore->student_id);
        $this->assertEquals($subject->id, $finalScore->subject_id);
    }
}
