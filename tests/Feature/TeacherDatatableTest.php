<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherDatatableTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();

        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Administrator']);
        $this->adminUser = User::factory()->create();
        $this->adminUser->roles()->attach($adminRole);
    }

    public function test_authenticated_user_can_view_teacher_index_page(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('teachers.index'));

        $response->assertOk();
        $response->assertSee('Data Guru');
        $response->assertSee('Tambah Guru');
        $response->assertSee('Import Excel');
        $response->assertSee('teachersTable');
    }

    public function test_authenticated_user_can_fetch_serverside_teacher_datatable_data(): void
    {
        $teacherUser = User::factory()->create(['name' => 'Pak Budi Hartono']);
        Teacher::factory()->create([
            'user_id' => $teacherUser->id,
            'employee_number' => '198001012005011001',
            'specialization' => 'Matematika',
        ]);

        $response = $this->actingAs($this->adminUser)->getJson(route('teachers.data', [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
        ]));

        $response->assertOk();
        $response->assertJsonStructure([
            'draw',
            'recordsTotal',
            'recordsFiltered',
            'data',
        ]);

        $responseData = $response->json();
        $this->assertEquals(1, $responseData['recordsTotal']);
        $this->assertStringContainsString('Pak Budi Hartono', json_encode($responseData['data']));
    }
}
