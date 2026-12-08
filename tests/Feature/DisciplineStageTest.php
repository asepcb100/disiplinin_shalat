<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\DisciplineStage;
use App\Models\Student;
use App\Models\StudentPoint;
use App\Models\User;
use Database\Seeders\DisciplineStageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DisciplineStageTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected AcademicYear $year;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DisciplineStageSeeder::class);

        $this->admin = User::factory()->create(['role' => 'admin']);

        $this->year = AcademicYear::factory()->create([
            'year_label' => '2029/2030',
            'is_active' => true,
        ]);
    }

    public function test_guest_cannot_access_discipline_stages(): void
    {
        $response = $this->get(route('discipline-stages.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_admin_can_view_discipline_stages_index(): void
    {
        $response = $this->actingAs($this->admin)->get(route('discipline-stages.index'));

        $response->assertOk();
        $response->assertSee('Tahapan Kategori Pembinaan');
        $response->assertSee('Kategori I (Ringan)');
        $response->assertSee('kategori_1');
        $response->assertSee('Kritis / Batas Toleransi Terlampaui');
    }

    public function test_admin_can_view_create_page(): void
    {
        $response = $this->actingAs($this->admin)->get(route('discipline-stages.create'));

        $response->assertOk();
        $response->assertSee('Tambah Tahapan Pembinaan Baru');
    }

    public function test_admin_can_store_new_discipline_stage(): void
    {
        $payload = [
            'stage_code' => 'kategori_khusus',
            'name' => 'Kategori Khusus Remedial',
            'min_points' => 25,
            'max_points' => 35,
            'handler_role' => 'Guru BK Khusus',
            'counseling_action' => 'Konseling remedial pembiasaan positif',
            'sanction_recommendation' => 'Tugas Sosial Sekolah',
            'badge_color' => 'blue',
            'order' => 5,
        ];

        $response = $this->actingAs($this->admin)->post(route('discipline-stages.store'), $payload);

        $response->assertRedirect(route('discipline-stages.index'));
        $this->assertDatabaseHas('discipline_stages', [
            'stage_code' => 'kategori_khusus',
            'name' => 'Kategori Khusus Remedial',
        ]);
    }

    public function test_admin_can_view_stage_show_with_students(): void
    {
        $stage = DisciplineStage::where('stage_code', 'kategori_1')->firstOrFail();

        $student = Student::factory()->create(['full_name' => 'Budi Sanjaya']);

        StudentPoint::create([
            'student_id' => $student->id,
            'academic_year_id' => $this->year->id,
            'starting_point' => 100,
            'points_deducted' => 10,
            'remaining_point' => 90,
            'stage_code' => 'kategori_1',
            'level' => 'ringan',
        ]);

        $response = $this->actingAs($this->admin)->get(route('discipline-stages.show', $stage));

        $response->assertOk();
        $response->assertSee('Budi Sanjaya');
        $response->assertSee('90 Pts');
    }

    public function test_admin_can_update_discipline_stage(): void
    {
        $stage = DisciplineStage::where('stage_code', 'kategori_1')->firstOrFail();

        $payload = [
            'stage_code' => 'kategori_1',
            'name' => 'Kategori I (Teguran Ringan)',
            'min_points' => 0,
            'max_points' => 30,
            'handler_role' => 'Wali Kelas, Guru Piket & BK',
            'counseling_action' => 'Teguran lisan dan refleksi sikap.',
            'sanction_recommendation' => 'Peringatan Lisan',
            'badge_color' => 'emerald',
            'order' => 1,
        ];

        $response = $this->actingAs($this->admin)->put(route('discipline-stages.update', $stage), $payload);

        $response->assertRedirect(route('discipline-stages.index'));
        $this->assertDatabaseHas('discipline_stages', [
            'id' => $stage->id,
            'name' => 'Kategori I (Teguran Ringan)',
            'handler_role' => 'Wali Kelas, Guru Piket & BK',
        ]);
    }

    public function test_admin_can_delete_unused_discipline_stage(): void
    {
        $stage = DisciplineStage::create([
            'stage_code' => 'temporary_stage',
            'name' => 'Temporary Test',
            'min_points' => 150,
            'max_points' => 200,
            'handler_role' => 'Admin',
            'counseling_action' => 'Test',
            'badge_color' => 'slate',
            'order' => 99,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('discipline-stages.destroy', $stage));

        $response->assertRedirect(route('discipline-stages.index'));
        $this->assertDatabaseMissing('discipline_stages', ['id' => $stage->id]);
    }

    public function test_admin_cannot_delete_discipline_stage_with_assigned_students(): void
    {
        $stage = DisciplineStage::where('stage_code', 'kategori_1')->firstOrFail();

        $student = Student::factory()->create();

        StudentPoint::create([
            'student_id' => $student->id,
            'academic_year_id' => $this->year->id,
            'starting_point' => 100,
            'points_deducted' => 0,
            'remaining_point' => 100,
            'stage_code' => 'kategori_1',
            'level' => 'aman',
        ]);

        $response = $this->actingAs($this->admin)->delete(route('discipline-stages.destroy', $stage));

        $response->assertRedirect(route('discipline-stages.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('discipline_stages', ['id' => $stage->id]);
    }
}
