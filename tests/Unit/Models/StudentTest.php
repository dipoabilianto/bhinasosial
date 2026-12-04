<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Models\Academic\Attendance;
use App\Models\Academic\ClassAssignment;
use App\Models\Academic\Score;
use App\Models\MasterData\ParentModel;
use App\Models\MasterData\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_belongs_to_parent(): void
    {
        $parent = ParentModel::factory()->create();
        $student = Student::factory()->create(['parent_id' => $parent->id]);

        $this->assertInstanceOf(ParentModel::class, $student->parent);
        $this->assertEquals($parent->id, $student->parent->id);
    }

    public function test_it_has_many_attendances(): void
    {
        $student = Student::factory()->create();
        Attendance::factory()->count(3)->create(['student_id' => $student->id]);

        $this->assertCount(3, $student->attendances);
    }

    public function test_it_has_many_scores(): void
    {
        $student = Student::factory()->create();
        Score::factory()->count(2)->create(['student_id' => $student->id]);

        $this->assertCount(2, $student->scores);
    }

    public function test_it_has_many_class_assignments(): void
    {
        $student = Student::factory()->create();
        ClassAssignment::factory()->count(2)->create(['student_id' => $student->id]);

        $this->assertCount(2, $student->classAssignments);
    }

    public function test_it_has_morph_one_user(): void
    {
        $student = Student::factory()->create();
        $user = User::factory()->create([
            'userable_id' => $student->id,
            'userable_type' => Student::class,
        ]);

        $this->assertInstanceOf(User::class, $student->user);
        $this->assertEquals($user->id, $student->user->id);
    }
}
