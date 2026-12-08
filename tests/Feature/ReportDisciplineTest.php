<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\Role;
use App\Models\Sanction;
use App\Models\Student;
use App\Models\User;
use App\Models\Violation;
use App\Models\ViolationCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ReportDisciplineTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private AcademicYear $academicYear;

    private AcademicPeriod $academicPeriod;

    private ClassRoom $classRoom;

    private Student $student;

    protected function setUp(): void
    {
        parent::setUp();

        $roleId = Str::uuid()->toString();
        Role::create([
            'id' => $roleId,
            'name' => 'admin',
            'display_name' => 'Administrator',
        ]);

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'role_id' => $roleId,
        ]);
        $this->admin->roles()->sync([$roleId]);

        $this->academicYear = AcademicYear::factory()->create([
            'is_active' => true,
            'year_label' => '2026/2027',
        ]);

        $this->academicPeriod = AcademicPeriod::factory()->current()->create([
            'academic_year_id' => $this->academicYear->id,
            'start_date' => now()->startOfYear(),
            'end_date' => now()->endOfYear(),
        ]);

        $this->classRoom = ClassRoom::factory()->create([
            'academic_period_id' => $this->academicPeriod->id,
            'name' => 'X-MIPA-1',
        ]);

        $this->student = Student::factory()->create([
            'class_id' => $this->classRoom->id,
            'full_name' => 'Bambang Pamungkas',
        ]);
    }

    public function test_discipline_report_renders_violations_tab_with_metrics(): void
    {
        $category = ViolationCategory::create([
            'name' => 'Meninggalkan Kelas Tanpa Izin',
            'code' => 'M01',
            'point_value' => 10,
            'severity' => 'sedang',
        ]);

        $violation = Violation::create([
            'student_id' => $this->student->id,
            'violation_category_id' => $category->id,
            'academic_period_id' => $this->academicPeriod->id,
            'date' => today(),
            'point_deducted' => 10,
            'reported_by' => $this->admin->id,
            'description' => 'Keluar ke kantin saat jam pelajaran matematika.',
            'status' => 'belum_ditindaklanjuti',
        ]);

        $response = $this->actingAs($this->admin)->get(route('reports.discipline', ['tab' => 'pelanggaran']));

        $response->assertOk();
        $response->assertSee('Laporan Kedisiplinan');
        $response->assertSee('Data Pelanggaran');
        $response->assertSee('TOTAL PELANGGARAN');
        $response->assertSee('KATEGORI SEDANG');
        $response->assertSee('Bambang Pamungkas');
        $response->assertSee('Meninggalkan Kelas Tanpa Izin');
        $response->assertSee('-10 pts');
        $response->assertSee('Export Excel');
    }

    public function test_discipline_report_switches_to_sanctions_tab_properly(): void
    {
        $category = ViolationCategory::create([
            'name' => 'Merokok di Lingkungan Sekolah',
            'code' => 'R01',
            'point_value' => 25,
            'severity' => 'berat',
        ]);

        $violation = Violation::create([
            'student_id' => $this->student->id,
            'violation_category_id' => $category->id,
            'academic_period_id' => $this->academicPeriod->id,
            'date' => today(),
            'point_deducted' => 25,
            'reported_by' => $this->admin->id,
        ]);

        $sanction = Sanction::create([
            'student_id' => $this->student->id,
            'violation_id' => $violation->id,
            'sanction_type' => 'panggilan_ortu',
            'sanction_date' => today(),
            'handled_by' => $this->admin->id,
            'notes' => 'Pemanggilan orang tua tahap 1 ke ruang BK.',
            'status' => 'diproses',
        ]);

        $response = $this->actingAs($this->admin)->get(route('reports.discipline', ['tab' => 'sanksi']));

        $response->assertOk();
        $response->assertSee('Data Pembinaan & Sanksi', false);
        $response->assertSee('TOTAL TINDAKAN');
        $response->assertSee('PANGGILAN ORTU');
        $response->assertSee('Bambang Pamungkas');
        $response->assertSee('Merokok di Lingkungan Sekolah');
        $response->assertSee('Diproses');
    }

    public function test_discipline_report_filters_by_class_and_date(): void
    {
        $otherClass = ClassRoom::factory()->create([
            'academic_period_id' => $this->academicPeriod->id,
            'name' => 'XI-IPS-2',
        ]);

        $otherStudent = Student::factory()->create([
            'class_id' => $otherClass->id,
            'full_name' => 'Siti Aminah',
        ]);

        $category = ViolationCategory::create([
            'name' => 'Atribut Tidak Lengkap',
            'code' => 'A01',
            'point_value' => 5,
            'severity' => 'ringan',
        ]);

        Violation::create([
            'student_id' => $this->student->id,
            'violation_category_id' => $category->id,
            'academic_period_id' => $this->academicPeriod->id,
            'date' => today(),
            'point_deducted' => 5,
            'reported_by' => $this->admin->id,
        ]);

        Violation::create([
            'student_id' => $otherStudent->id,
            'violation_category_id' => $category->id,
            'academic_period_id' => $this->academicPeriod->id,
            'date' => today(),
            'point_deducted' => 5,
            'reported_by' => $this->admin->id,
        ]);

        // Filter only this->classRoom
        $response = $this->actingAs($this->admin)->get(route('reports.discipline', [
            'tab' => 'pelanggaran',
            'class_id' => $this->classRoom->id,
        ]));

        $response->assertOk();
        $response->assertSee('Bambang Pamungkas');
        $response->assertDontSee('Siti Aminah');
    }
}
