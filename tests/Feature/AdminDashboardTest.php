<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\Attendance;
use App\Models\ClassRoom;
use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use App\Models\Violation;
use App\Models\ViolationCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_renders_hero_metrics_and_quick_actions(): void
    {
        $roleId = Str::uuid()->toString();
        Role::create([
            'id' => $roleId,
            'name' => 'admin',
            'display_name' => 'Administrator',
        ]);

        $admin = User::factory()->create([
            'name' => 'Budi Administrator',
            'role' => 'admin',
            'role_id' => $roleId,
        ]);
        $admin->roles()->sync([$roleId]);

        $period = AcademicPeriod::factory()->current()->create([
            'start_date' => now()->startOfYear(),
            'end_date' => now()->endOfYear(),
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Dashboard Ringkasan Kedisiplinan');
        $response->assertSee('Input Pelanggaran Baru');
        $response->assertSee('Rekap Presensi Harian');
        $response->assertSee('Cek Pembinaan Siswa');
        $response->assertSee('Pusat Laporan & Master', false);
        $response->assertSee('PRESENSI HARI INI');
        $response->assertSee('PELANGGARAN BULAN INI');
        $response->assertSee('TOTAL SISA PEMBINAAN');
        $response->assertSee('SISWA TERDAFTAR');
        $response->assertSee('Daftar Siswa Perlu Pembinaan & Pelanggaran Kritis', false);
        $response->assertSee('ARUS LOG PRESENSI');
    }

    public function test_admin_dashboard_displays_recent_attendance_and_violations(): void
    {
        $roleId = Str::uuid()->toString();
        Role::create([
            'id' => $roleId,
            'name' => 'admin',
            'display_name' => 'Administrator',
        ]);

        $admin = User::factory()->create([
            'role' => 'admin',
            'role_id' => $roleId,
        ]);
        $admin->roles()->sync([$roleId]);

        $period = AcademicPeriod::factory()->current()->create([
            'start_date' => now()->startOfYear(),
            'end_date' => now()->endOfYear(),
        ]);
        $classRoom = ClassRoom::factory()->create(['academic_period_id' => $period->id]);
        $student = Student::factory()->create(['class_id' => $classRoom->id]);

        $category = ViolationCategory::create([
            'name' => 'Terlambat Datang ke Sekolah',
            'code' => 'T01',
            'point_value' => 5,
            'severity' => 'ringan',
        ]);

        Violation::create([
            'student_id' => $student->id,
            'violation_category_id' => $category->id,
            'academic_period_id' => $period->id,
            'date' => today(),
            'point_deducted' => 5,
            'reported_by' => $admin->id,
        ]);

        Attendance::create([
            'student_id' => $student->id,
            'class_id' => $classRoom->id,
            'academic_period_id' => $period->id,
            'date' => today()->toDateString(),
            'status' => 'hadir',
            'device_type' => 'rfid',
            'recorded_by' => $admin->id,
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee($student->full_name);
        $response->assertSee('Terlambat Datang ke Sekolah');
        $response->assertSee('-5 pts');
        $response->assertSee('hadir');
    }

    public function test_admin_dashboard_shows_empty_state_when_zero_violations(): void
    {
        $roleId = Str::uuid()->toString();
        Role::create([
            'id' => $roleId,
            'name' => 'admin',
            'display_name' => 'Administrator',
        ]);

        $admin = User::factory()->create([
            'role' => 'admin',
            'role_id' => $roleId,
        ]);
        $admin->roles()->sync([$roleId]);

        $period = AcademicPeriod::factory()->current()->create([
            'start_date' => now()->startOfYear(),
            'end_date' => now()->endOfYear(),
        ]);
        $classRoom = ClassRoom::factory()->create(['academic_period_id' => $period->id]);
        $student = Student::factory()->create(['class_id' => $classRoom->id]);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Tidak Ada Pelanggaran Aktif');
        $response->assertSee('Alhamdulillah, saat ini belum ada data pelanggaran');
        $response->assertDontSee('Tertib &bull; 0 Poin', false);
    }
}
