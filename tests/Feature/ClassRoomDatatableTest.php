<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClassRoomDatatableTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;

    protected AcademicPeriod $academicPeriod;

    protected function setUp(): void
    {
        parent::setUp();

        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Administrator']);
        $this->adminUser = User::factory()->create();
        $this->adminUser->roles()->attach($adminRole);

        $academicYear = AcademicYear::create([
            'year_label' => '2026/2027',
            'start_date' => '2026-07-01',
            'end_date' => '2027-06-30',
            'is_active' => true,
        ]);

        $this->academicPeriod = AcademicPeriod::create([
            'academic_year_id' => $academicYear->id,
            'name' => 'Ganjil 2026/2027',
            'semester' => 'ganjil',
            'start_date' => '2026-07-01',
            'end_date' => '2026-12-31',
            'is_active' => true,
        ]);
    }

    public function test_authenticated_user_can_view_class_room_index_page(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('class-rooms.index'));

        $response->assertOk();
        $response->assertSee('Data Kelas');
        $response->assertSee('Tambah Kelas');
        $response->assertSee('classesTable');
    }

    public function test_authenticated_user_can_fetch_serverside_class_room_datatable_data_with_student_counts(): void
    {
        $class1 = ClassRoom::create([
            'academic_period_id' => $this->academicPeriod->id,
            'name' => 'X RPL 1',
            'grade' => 10,
            'major' => 'RPL',
            'capacity' => 36,
            'shift' => 'full',
        ]);

        $class2 = ClassRoom::create([
            'academic_period_id' => $this->academicPeriod->id,
            'name' => 'XI TKJ 2',
            'grade' => 11,
            'major' => 'TKJ',
            'capacity' => 36,
            'shift' => 'pagi',
        ]);

        // Buat 3 siswa di class1 dan 1 siswa di class2
        Student::factory()->count(3)->create(['class_id' => $class1->id]);
        Student::factory()->count(1)->create(['class_id' => $class2->id]);

        $response = $this->actingAs($this->adminUser)->getJson(route('class-rooms.data', [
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
        $this->assertEquals(2, $responseData['recordsTotal']);
        $this->assertEquals(2, $responseData['recordsFiltered']);
        $this->assertCount(2, $responseData['data']);

        $jsonContent = json_encode($responseData['data']);
        $this->assertStringContainsString('3 Siswa', $jsonContent);
        $this->assertStringContainsString('1 Siswa', $jsonContent);
        $this->assertStringContainsString('X RPL 1', $jsonContent);
        $this->assertStringContainsString('XI TKJ 2', $jsonContent);
    }

    public function test_class_room_datatable_can_filter_by_grade_and_shift(): void
    {
        ClassRoom::create([
            'academic_period_id' => $this->academicPeriod->id,
            'name' => 'X RPL 1',
            'grade' => 10,
            'capacity' => 36,
            'shift' => 'full',
        ]);

        ClassRoom::create([
            'academic_period_id' => $this->academicPeriod->id,
            'name' => 'XI TKJ 2',
            'grade' => 11,
            'capacity' => 36,
            'shift' => 'pagi',
        ]);

        $response = $this->actingAs($this->adminUser)->getJson(route('class-rooms.data', [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
            'grade' => 10,
        ]));

        $response->assertOk();
        $responseData = $response->json();
        $this->assertEquals(1, $responseData['recordsFiltered']);
        $this->assertStringContainsString('X RPL 1', json_encode($responseData['data']));
        $this->assertStringNotContainsString('XI TKJ 2', json_encode($responseData['data']));
    }
}
