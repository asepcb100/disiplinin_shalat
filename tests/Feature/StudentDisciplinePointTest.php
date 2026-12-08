<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\Student;
use App\Models\StudentPoint;
use App\Models\User;
use App\Models\Violation;
use App\Models\ViolationCategory;
use App\Services\StudentPointService;
use Database\Seeders\DisciplineStageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentDisciplinePointTest extends TestCase
{
    use RefreshDatabase;

    protected AcademicYear $year;

    protected AcademicPeriod $period;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DisciplineStageSeeder::class);

        $this->year = AcademicYear::factory()->create([
            'year_label' => '2026/2027',
            'ganjil_start' => now()->startOfYear(),
            'ganjil_end' => now()->endOfYear(),
            'is_active' => true,
        ]);

        $this->period = AcademicPeriod::factory()->create([
            'academic_year_id' => $this->year->id,
            'start_date' => now()->startOfYear(),
            'end_date' => now()->endOfYear(),
            'is_current' => true,
        ]);

        $this->admin = User::factory()->create(['role' => 'admin']);
    }

    public function test_student_automatically_gets_100_points_on_creation(): void
    {
        $class = ClassRoom::factory()->create(['academic_period_id' => $this->period->id]);

        $response = $this->actingAs($this->admin)->post(route('students.store'), [
            'class_id' => $class->id,
            'nis' => '12345678',
            'full_name' => 'Budi Santoso',
            'gender' => 'male',
        ]);

        $response->assertRedirect(route('students.index'));

        $student = Student::where('nis', '12345678')->firstOrFail();

        $point = StudentPoint::where('student_id', $student->id)
            ->where('academic_year_id', $this->year->id)
            ->first();

        $this->assertNotNull($point);
        $this->assertSame(100, $point->starting_point);
        $this->assertSame(0, $point->points_deducted);
        $this->assertSame(100, $point->remaining_point);
        $this->assertSame('kategori_1', $point->stage_code);
    }

    public function test_student_point_calculation_stage_1_between_0_and_30(): void
    {
        $student = Student::factory()->create();
        app(StudentPointService::class)->initializeForStudent($student, $this->year);

        $category = ViolationCategory::create([
            'code' => 'KAT-1',
            'name' => 'Terlambat Masuk',
            'severity' => 'ringan',
            'point_value' => 15,
            'is_active' => true,
        ]);

        Violation::create([
            'student_id' => $student->id,
            'violation_category_id' => $category->id,
            'reported_by' => $this->admin->id,
            'academic_period_id' => $this->period->id,
            'date' => now()->toDateString(),
            'point_deducted' => 15,
            'status' => 'tercatat',
        ]);

        $point = StudentPoint::where('student_id', $student->id)
            ->where('academic_year_id', $this->year->id)
            ->first();

        $this->assertSame(100, $point->starting_point);
        $this->assertSame(15, $point->points_deducted);
        $this->assertSame(85, $point->remaining_point);
        $this->assertSame('kategori_1', $point->stage_code);
        $this->assertFalse($point->isCritical());
    }

    public function test_student_point_calculation_stage_2_between_31_and_60(): void
    {
        $student = Student::factory()->create();
        app(StudentPointService::class)->initializeForStudent($student, $this->year);

        $category = ViolationCategory::create([
            'code' => 'KAT-2',
            'name' => 'Merokok di Belakang Sekolah',
            'severity' => 'sedang',
            'point_value' => 40,
            'is_active' => true,
        ]);

        Violation::create([
            'student_id' => $student->id,
            'violation_category_id' => $category->id,
            'reported_by' => $this->admin->id,
            'academic_period_id' => $this->period->id,
            'date' => now()->toDateString(),
            'point_deducted' => 40,
            'status' => 'tercatat',
        ]);

        $point = StudentPoint::where('student_id', $student->id)
            ->where('academic_year_id', $this->year->id)
            ->first();

        $this->assertSame(40, $point->points_deducted);
        $this->assertSame(60, $point->remaining_point);
        $this->assertSame('kategori_2', $point->stage_code);
    }

    public function test_student_point_calculation_stage_3_between_61_and_99(): void
    {
        $student = Student::factory()->create();
        app(StudentPointService::class)->initializeForStudent($student, $this->year);

        $category = ViolationCategory::create([
            'code' => 'KAT-3',
            'name' => 'Perkelahian / Tawuran',
            'severity' => 'berat',
            'point_value' => 75,
            'is_active' => true,
        ]);

        Violation::create([
            'student_id' => $student->id,
            'violation_category_id' => $category->id,
            'reported_by' => $this->admin->id,
            'academic_period_id' => $this->period->id,
            'date' => now()->toDateString(),
            'point_deducted' => 75,
            'status' => 'tercatat',
        ]);

        $point = StudentPoint::where('student_id', $student->id)
            ->where('academic_year_id', $this->year->id)
            ->first();

        $this->assertSame(75, $point->points_deducted);
        $this->assertSame(25, $point->remaining_point);
        $this->assertSame('kategori_3', $point->stage_code);
    }

    public function test_student_point_calculation_can_reach_negative_minus_100(): void
    {
        $student = Student::factory()->create();
        app(StudentPointService::class)->initializeForStudent($student, $this->year);

        $category = ViolationCategory::create([
            'code' => 'KAT-DO',
            'name' => 'Tindak Kriminal Berat',
            'severity' => 'berat',
            'point_value' => 200,
            'is_active' => true,
        ]);

        Violation::create([
            'student_id' => $student->id,
            'violation_category_id' => $category->id,
            'reported_by' => $this->admin->id,
            'academic_period_id' => $this->period->id,
            'date' => now()->toDateString(),
            'point_deducted' => 200,
            'status' => 'tercatat',
        ]);

        $point = StudentPoint::where('student_id', $student->id)
            ->where('academic_year_id', $this->year->id)
            ->first();

        $this->assertSame(100, $point->starting_point);
        $this->assertSame(200, $point->points_deducted);
        $this->assertSame(-100, $point->remaining_point);
        $this->assertSame('kritis_do', $point->stage_code);
        $this->assertTrue($point->isCritical());
    }

    public function test_reset_annual_points_service(): void
    {
        $student1 = Student::factory()->create();
        $student2 = Student::factory()->create();

        $newYear = AcademicYear::factory()->create([
            'year_label' => '2028/2029',
            'is_active' => false,
        ]);

        $service = app(StudentPointService::class);
        $count = $service->resetAnnualPoints($newYear);

        $this->assertGreaterThanOrEqual(2, $count);

        $point1 = StudentPoint::where('student_id', $student1->id)
            ->where('academic_year_id', $newYear->id)
            ->first();

        $this->assertNotNull($point1);
        $this->assertSame(100, $point1->starting_point);
        $this->assertSame(0, $point1->points_deducted);
        $this->assertSame(100, $point1->remaining_point);
        $this->assertSame('kategori_1', $point1->stage_code);
    }

    public function test_students_show_page_renders_points_and_stage_information(): void
    {
        $student = Student::factory()->create();
        app(StudentPointService::class)->initializeForStudent($student, $this->year);

        $response = $this->actingAs($this->admin)->get(route('students.show', $student));

        $response->assertOk();
        $response->assertSee('Modal Poin Awal');
        $response->assertSee('Sisa Poin Siswa');
        $response->assertSee('Kategori I (Ringan)');
    }

    public function test_students_show_page_renders_critical_minus_points_properly(): void
    {
        $student = Student::factory()->create();
        app(StudentPointService::class)->initializeForStudent($student, $this->year);

        $category = ViolationCategory::create([
            'code' => 'KAT-CRIT',
            'name' => 'Pelanggaran Sangat Berat',
            'severity' => 'berat',
            'point_value' => 150,
            'is_active' => true,
        ]);

        Violation::create([
            'student_id' => $student->id,
            'violation_category_id' => $category->id,
            'reported_by' => $this->admin->id,
            'academic_period_id' => $this->period->id,
            'date' => now()->toDateString(),
            'point_deducted' => 150,
            'status' => 'tercatat',
        ]);

        $response = $this->actingAs($this->admin)->get(route('students.show', $student));

        $response->assertOk();
        $response->assertSee('-50');
        $response->assertSee('KRITIS');
    }
}
