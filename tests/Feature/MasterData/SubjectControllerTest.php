<?php

declare(strict_types=1);

namespace Tests\Feature\MasterData;

use App\Models\MasterData\Subject;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubjectControllerTest extends TestCase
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

    public function test_can_list_subjects(): void
    {
        Subject::factory()->count(3)->create();

        $response = $this->actingAs($this->admin)->get('/subjects');

        $response->assertStatus(200);
    }

    public function test_can_create_subject(): void
    {
        $data = Subject::factory()->make()->toArray();

        $response = $this->actingAs($this->admin)->post('/subjects', $data);

        $response->assertSessionHas('success');
    }

    public function test_can_update_subject(): void
    {
        $subject = Subject::factory()->create();
        $data = Subject::factory()->make()->toArray();
        $data['nama'] = 'Updated Subject';

        $response = $this->actingAs($this->admin)->put("/subjects/{$subject->id}", $data);

        $response->assertSessionHas('success');
        $this->assertEquals('Updated Subject', $subject->fresh()->nama);
    }

    public function test_can_delete_subject(): void
    {
        $subject = Subject::factory()->create();

        $response = $this->actingAs($this->admin)->delete("/subjects/{$subject->id}");

        $response->assertSessionHas('success');
        $this->assertSoftDeleted($subject);
    }
}
