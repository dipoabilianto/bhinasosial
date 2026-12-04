<?php

declare(strict_types=1);

namespace Tests\Feature\MasterData;

use App\Models\MasterData\Teacher;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherControllerTest extends TestCase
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

    public function test_can_list_teachers(): void
    {
        Teacher::factory()->count(3)->create();

        $response = $this->actingAs($this->admin)->get('/teachers');

        $response->assertStatus(200);
    }

    public function test_can_create_teacher(): void
    {
        $data = Teacher::factory()->make()->toArray();

        $response = $this->actingAs($this->admin)->post('/teachers', $data);

        $response->assertSessionHas('success');
    }

    public function test_can_update_teacher(): void
    {
        $teacher = Teacher::factory()->create();
        $data = ['nama_lengkap' => 'Updated Name'];

        $response = $this->actingAs($this->admin)->put("/teachers/{$teacher->id}", $data);

        $response->assertSessionHas('success');
        $this->assertEquals('Updated Name', $teacher->fresh()->nama_lengkap);
    }

    public function test_can_delete_teacher(): void
    {
        $teacher = Teacher::factory()->create();

        $response = $this->actingAs($this->admin)->delete("/teachers/{$teacher->id}");

        $response->assertSessionHas('success');
        $this->assertSoftDeleted($teacher);
    }
}
