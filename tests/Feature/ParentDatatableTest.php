<?php

namespace Tests\Feature;

use App\Models\ClassRoom;
use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParentDatatableTest extends TestCase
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

    public function test_authenticated_user_can_view_parents_index_page(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('parents.index'));

        $response->assertOk();
        $response->assertSee('Data Orang Tua');
        $response->assertSee('parentsTable');
    }

    public function test_authenticated_user_can_fetch_serverside_parents_datatable_data(): void
    {
        $class = ClassRoom::factory()->create(['name' => 'X TKJ 1']);
        Student::factory()->create([
            'class_id' => $class->id,
            'full_name' => 'Ananda Pratama',
            'parent_name' => 'Bapak Joko Supriadi',
            'parent_phone' => '081234567890',
        ]);

        $response = $this->actingAs($this->adminUser)->getJson(route('parents.data', [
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
        $this->assertStringContainsString('Bapak Joko Supriadi', json_encode($responseData['data']));
        $this->assertStringContainsString('Ananda Pratama', json_encode($responseData['data']));
        $this->assertStringContainsString('X TKJ 1', json_encode($responseData['data']));
    }
}
