<?php

declare(strict_types=1);

namespace Tests\Feature\Academic;

use App\Models\Academic\Attendance;
use App\Models\Academic\Schedule;
use App\Models\MasterData\AcademicYear;
use App\Models\MasterData\Student;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PermissionSeeder::class);
        AcademicYear::factory()->create(['is_active' => true]);
        $this->admin = User::factory()->create();
        $this->admin->assignRole('super_admin');
    }

    public function test_can_list_attendances(): void
    {
        Attendance::factory()->count(3)->create();

        $response = $this->actingAs($this->admin)->get('/academic/attendances');

        $response->assertStatus(200);
    }

    public function test_can_create_attendance(): void
    {
        $schedule = Schedule::factory()->create();

        $data = [
            'schedule_id' => $schedule->id,
            'student_id' => Student::factory()->create()->id,
            'tanggal' => '2026-07-19',
            'status' => 'hadir',
        ];

        $response = $this->actingAs($this->admin)->post('/academic/attendances', $data);

        $response->assertSessionHas('success');
    }

    public function test_can_delete_attendance(): void
    {
        $attendance = Attendance::factory()->create();

        $response = $this->actingAs($this->admin)->delete("/academic/attendances/{$attendance->id}");

        $response->assertSessionHas('success');
        $this->assertSoftDeleted($attendance);
    }
}
