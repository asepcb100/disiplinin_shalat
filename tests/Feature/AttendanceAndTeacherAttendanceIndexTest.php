<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\Attendance;
use App\Models\ClassRoom;
use App\Models\Role;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\TeacherAttendance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceAndTeacherAttendanceIndexTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin'], ['display_name' => 'Administrator']);
        $user = User::factory()->create([
            'role' => 'admin',
            'role_id' => $adminRole->id,
        ]);
        $user->roles()->attach($adminRole);

        return $user;
    }

    public function test_admin_can_view_student_attendances_index_page(): void
    {
        $admin = $this->createAdmin();

        $period = AcademicPeriod::factory()->current()->create();
        $class = ClassRoom::factory()->create(['academic_period_id' => $period->id]);
        $student = Student::factory()->create(['class_id' => $class->id]);

        Attendance::create([
            'student_id' => $student->id,
            'class_id' => $class->id,
            'academic_period_id' => $period->id,
            'date' => Carbon::today()->toDateString(),
            'status' => 'hadir',
            'recorded_by' => $admin->id,
        ]);

        $response = $this->actingAs($admin)->get(route('attendances.index'));

        $response->assertOk();
        $response->assertSee('Absensi Siswa');
        $response->assertSee('Daftar Kehadiran Harian Siswa');
        $response->assertSee('Rekap Kehadiran');
    }

    public function test_student_attendances_data_endpoint_returns_json(): void
    {
        $admin = $this->createAdmin();

        $period = AcademicPeriod::factory()->current()->create();
        $class = ClassRoom::factory()->create(['academic_period_id' => $period->id]);
        $student = Student::factory()->create(['class_id' => $class->id]);

        Attendance::create([
            'student_id' => $student->id,
            'class_id' => $class->id,
            'academic_period_id' => $period->id,
            'date' => Carbon::today()->toDateString(),
            'status' => 'hadir',
            'recorded_by' => $admin->id,
        ]);

        $response = $this->actingAs($admin)->getJson(route('attendances.data', [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
        ]));

        $response->assertOk();
        $response->assertJsonStructure([
            'draw',
            'recordsTotal',
            'recordsFiltered',
            'data' => [
                '*' => ['id', 'checkbox', 'student', 'class', 'date', 'status', 'recorder', 'aksi'],
            ],
        ]);
        $this->assertEquals(1, $response->json('recordsTotal'));
    }

    public function test_admin_can_view_teacher_attendances_index_page(): void
    {
        $admin = $this->createAdmin();

        $teacher = Teacher::factory()->create();

        TeacherAttendance::create([
            'teacher_user_id' => $teacher->user_id,
            'date' => Carbon::today()->toDateString(),
            'check_in_time' => Carbon::now()->subHours(2),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.teacher-attendances.index'));

        $response->assertOk();
        $response->assertSee('Rekap Presensi Guru');
        $response->assertSee('Rekapitulasi Kehadiran GPS Guru');
        $response->assertSee('Lokasi GPS');
    }

    public function test_teacher_attendances_data_endpoint_returns_json(): void
    {
        $admin = $this->createAdmin();

        $teacher = Teacher::factory()->create();

        TeacherAttendance::create([
            'teacher_user_id' => $teacher->user_id,
            'date' => Carbon::today()->toDateString(),
            'check_in_time' => Carbon::now()->subHours(2),
        ]);

        $response = $this->actingAs($admin)->getJson(route('admin.teacher-attendances.data', [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
        ]));

        $response->assertOk();
        $response->assertJsonStructure([
            'draw',
            'recordsTotal',
            'recordsFiltered',
            'data' => [
                '*' => ['id', 'name', 'nip', 'date', 'check_in', 'check_out', 'location', 'radius', 'status'],
            ],
        ]);
    }
}
