<?php

declare(strict_types=1);

namespace Tests\Feature\Academic;

use App\Models\Academic\Schedule;
use App\Models\MasterData\AcademicYear;
use App\Models\MasterData\LessonHour;
use App\Models\MasterData\Room;
use App\Models\MasterData\SchoolDay;
use App\Models\MasterData\Semester;
use App\Models\MasterData\StudyGroup;
use App\Models\MasterData\Subject;
use App\Models\MasterData\Teacher;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScheduleControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PermissionSeeder::class);
        $this->admin = User::factory()->create();
        $this->admin->assignRole('super_admin');
    }

    public function test_can_list_schedules(): void
    {
        Schedule::factory()->count(3)->create();

        $response = $this->actingAs($this->admin)->get('/schedules');

        $response->assertStatus(200);
    }

    public function test_can_create_schedule(): void
    {
        $data = [
            'academic_year_id' => AcademicYear::factory()->create()->id,
            'semester_id' => Semester::factory()->create()->id,
            'study_group_id' => StudyGroup::factory()->create()->id,
            'subject_id' => Subject::factory()->create()->id,
            'teacher_id' => Teacher::factory()->create()->id,
            'room_id' => Room::factory()->create()->id,
            'school_day_id' => SchoolDay::factory()->create()->id,
            'lesson_hour_id' => LessonHour::factory()->create()->id,
        ];

        $response = $this->actingAs($this->admin)->post('/schedules', $data);

        $response->assertSessionHas('success');
    }

    public function test_can_delete_schedule(): void
    {
        $schedule = Schedule::factory()->create();

        $response = $this->actingAs($this->admin)->delete("/schedules/{$schedule->id}");

        $response->assertSessionHas('success');
        $this->assertSoftDeleted($schedule);
    }
}
