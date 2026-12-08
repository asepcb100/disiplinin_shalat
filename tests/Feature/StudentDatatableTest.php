<?php

namespace Tests\Feature;

use App\Models\ClassRoom;
use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentDatatableTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;

    protected ClassRoom $classA;

    protected ClassRoom $classB;

    protected function setUp(): void
    {
        parent::setUp();

        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Administrator']);
        $this->adminUser = User::factory()->create();
        $this->adminUser->roles()->attach($adminRole);

        $this->classA = ClassRoom::factory()->create(['name' => 'X RPL 1', 'grade' => '10']);
        $this->classB = ClassRoom::factory()->create(['name' => 'XI TKJ 2', 'grade' => '11']);
    }

    public function test_authenticated_user_can_view_student_index_page(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('students.index'));

        $response->assertOk();
        $response->assertSee('Data Siswa');
        $response->assertSee('Semua Kelas');
        $response->assertSee('studentsTable');
    }

    public function test_authenticated_user_can_fetch_serverside_student_datatable_data(): void
    {
        $student1 = Student::factory()->create([
            'class_id' => $this->classA->id,
            'full_name' => 'Ahmad Dahlan',
            'nis' => '1001',
        ]);
        $student2 = Student::factory()->create([
            'class_id' => $this->classB->id,
            'full_name' => 'Budi Santoso',
            'nis' => '1002',
        ]);

        $response = $this->actingAs($this->adminUser)->getJson(route('students.data', [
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
        $this->assertEquals(1, $responseData['draw']);
        $this->assertEquals(2, $responseData['recordsTotal']);
        $this->assertEquals(2, $responseData['recordsFiltered']);
        $this->assertCount(2, $responseData['data']);
    }

    public function test_student_datatable_can_filter_by_class(): void
    {
        $studentA = Student::factory()->create([
            'class_id' => $this->classA->id,
            'full_name' => 'Siswa Kelas A',
            'nis' => '2001',
        ]);
        $studentB = Student::factory()->create([
            'class_id' => $this->classB->id,
            'full_name' => 'Siswa Kelas B',
            'nis' => '2002',
        ]);

        $response = $this->actingAs($this->adminUser)->getJson(route('students.data', [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
            'class_id' => $this->classA->id,
        ]));

        $response->assertOk();
        $responseData = $response->json();
        $this->assertEquals(2, $responseData['recordsTotal']);
        $this->assertEquals(1, $responseData['recordsFiltered']);
        $this->assertCount(1, $responseData['data']);
        $this->assertStringContainsString('Siswa Kelas A', json_encode($responseData['data']));
        $this->assertStringNotContainsString('Siswa Kelas B', json_encode($responseData['data']));
    }

    public function test_student_datatable_can_search_by_name_or_nis(): void
    {
        $student1 = Student::factory()->create([
            'class_id' => $this->classA->id,
            'full_name' => 'Citra Lestari',
            'nis' => '3001',
        ]);
        $student2 = Student::factory()->create([
            'class_id' => $this->classB->id,
            'full_name' => 'Dewi Anggraini',
            'nis' => '3002',
        ]);

        $response = $this->actingAs($this->adminUser)->getJson(route('students.data', [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
            'search' => ['value' => 'Citra'],
        ]));

        $response->assertOk();
        $responseData = $response->json();
        $this->assertEquals(1, $responseData['recordsFiltered']);
        $this->assertStringContainsString('Citra Lestari', json_encode($responseData['data']));
        $this->assertStringNotContainsString('Dewi Anggraini', json_encode($responseData['data']));
    }
}
