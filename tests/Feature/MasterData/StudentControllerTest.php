<?php

declare(strict_types=1);

namespace Tests\Feature\MasterData;

use App\Models\MasterData\Student;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentControllerTest extends TestCase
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

    public function test_can_list_students(): void
    {
        Student::factory()->count(3)->create();

        $response = $this->actingAs($this->admin)->get('/students');

        $response->assertStatus(200);
    }

    public function test_can_create_student(): void
    {
        $data = Student::factory()->make()->toArray();

        $response = $this->actingAs($this->admin)->post('/students', $data);

        $response->assertSessionHas('success');
    }

    public function test_can_update_student(): void
    {
        $student = Student::factory()->create();
        $data = Student::factory()->make()->toArray();
        $data['nama_lengkap'] = 'Updated Student';

        $response = $this->actingAs($this->admin)->put("/students/{$student->id}", $data);

        $response->assertSessionHas('success');
        $this->assertEquals('Updated Student', $student->fresh()->nama_lengkap);
    }

    public function test_can_delete_student(): void
    {
        $student = Student::factory()->create();

        $response = $this->actingAs($this->admin)->delete("/students/{$student->id}");

        $response->assertSessionHas('success');
        $this->assertSoftDeleted($student);
    }
}
