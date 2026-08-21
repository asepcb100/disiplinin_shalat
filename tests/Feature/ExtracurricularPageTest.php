<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExtracurricularPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminRole = Role::create(['name' => 'admin']);
        $this->admin = User::factory()->create(['role_id' => $this->adminRole->id, 'role' => 'admin']);
        AcademicYear::factory()->create(['is_active' => true]);
    }

    public function test_admin_can_view_extracurriculars_index_page()
    {
        $response = $this->actingAs($this->admin)->get(route('extracurriculars.index'));

        $response->assertStatus(200);
        $response->assertSee('Data Ekstrakurikuler');
        $response->assertViewHas('teachers');
    }
}
