<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\ClassRoom;
use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use App\Models\Violation;
use App\Models\ViolationCategory;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class StudentDashboardTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Student $student;

    private ClassRoom $classRoom;

    private AcademicYear $academicYear;

    private AcademicPeriod $academicPeriod;

    protected function setUp(): void
    {
        parent::setUp();

        $roleId = Str::uuid()->toString();
        Role::create([
            'id' => $roleId,
            'name' => 'student',
            'display_name' => 'Siswa',
        ]);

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

        $this->user = User::factory()->create([
            'name' => 'Ahmad Fauzi',
            'role' => 'student',
            'role_id' => $roleId,
        ]);
        $this->user->roles()->sync([$roleId]);

        $this->student = Student::factory()->create([
            'user_id' => $this->user->id,
            'class_id' => $this->classRoom->id,
            'full_name' => 'Ahmad Fauzi',
            'nis' => '24251001',
            'nisn' => '0081234567',
        ]);
    }

    public function test_student_dashboard_renders_hero_points_and_quick_menus(): void
    {
        $response = $this->actingAs($this->user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Halo, Ahmad Fauzi!', false);
        $response->assertSee('24251001');
        $response->assertSee('0081234567');
        $response->assertSee('X-MIPA-1');
        $response->assertDontSee('Presensi GPS Hari Ini');
        $response->assertSee('Reward');
        $response->assertSee('Beasiswa');
        $response->assertSee('Kartu Digital');
        $response->assertSee('Presensi & Kedisiplinan', false);
        $response->assertSee('Presensi GPS Sekarang');
        $response->assertSee('Layanan Lainnya');
        $response->assertSee('Presensi GPS');
        $response->assertSee('Jadwal');
        $response->assertSee('Absensi');
        $response->assertSee('Pelanggaran');
        $response->assertSee('Pembinaan');
        $response->assertSee('Kartu Pelajar');
        $response->assertSee('Jadwal Pelajaran Hari Ini');
        $response->assertSee('Presensi Semester Ini');
    }

    public function test_student_dashboard_displays_today_attendance_details(): void
    {
        Attendance::create([
            'student_id' => $this->student->id,
            'class_id' => $this->classRoom->id,
            'academic_period_id' => $this->academicPeriod->id,
            'date' => today(),
            'status' => 'hadir',
            'check_in_time' => Carbon::parse('06:55:00'),
            'check_out_time' => Carbon::parse('14:00:00'),
            'source' => 'gps',
            'recorded_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('id="kinerja-jam-datang"', false);
        $response->assertSee('06:55:00', false);
        $response->assertSee('14:00:00', false);
        $response->assertSee('id="kinerja-pct"', false);
        $response->assertSee('id="kinerja-menit"', false);
        $response->assertSee('Hadir');
    }

    public function test_student_dashboard_displays_violations_and_deducted_points(): void
    {
        $category = ViolationCategory::create([
            'name' => 'Terlambat Masuk Sekolah',
            'code' => 'T01',
            'point_value' => 5,
            'severity' => 'ringan',
        ]);

        Violation::create([
            'student_id' => $this->student->id,
            'violation_category_id' => $category->id,
            'academic_period_id' => $this->academicPeriod->id,
            'date' => today(),
            'point_deducted' => 5,
            'reported_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('-5');
        $response->assertSee('95');
        $response->assertSee('Terlambat Masuk Sekolah');
    }

    public function test_sidebar_includes_portal_siswa_and_gps_for_student(): void
    {
        $response = $this->actingAs($this->user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Portal Siswa');
        $response->assertSee('Presensi GPS');
        $response->assertSee('Riwayat Presensi');
        $response->assertSee('Jadwal Pelajaran');
        $response->assertSee('Poin &amp; Pelanggaran', false);
        $response->assertSee('Bimbingan &amp; Sanksi', false);
        $response->assertSee('Kartu Pelajar Digital');
    }
}
