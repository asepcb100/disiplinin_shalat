<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\AttendanceLocation;
use App\Models\AttendanceRule;
use App\Models\ClassRoom;
use App\Models\Role;
use App\Models\Student;
use App\Models\StudentCard;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class GlobalAttendanceMatrixTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function makeClassRoom(string $name = 'X-GLOBAL'): ClassRoom
    {
        $academicYear = AcademicYear::factory()->create(['is_active' => true]);

        return ClassRoom::factory()->create([
            'academic_year_id' => $academicYear->id,
            'name' => $name,
        ]);
    }

    private function createAttendance(
        Student $student,
        ClassRoom $classRoom,
        string $source,
        string $status = 'hadir',
        ?AttendanceLocation $location = null
    ): Attendance {
        return Attendance::create([
            'student_id' => $student->id,
            'class_id' => $classRoom->id,
            'academic_year_id' => $classRoom->academic_year_id,
            'date' => today()->format('Y-m-d'),
            'status' => $status,
            'check_in_time' => in_array($status, ['sakit', 'izin', 'alpa']) ? null : '06:55:00',
            'source' => $source,
            'location_id' => $location?->id,
            'check_in_latitude' => $location?->latitude,
            'check_in_longitude' => $location?->longitude,
            'recorded_by' => $this->admin()->id,
        ]);
    }

    // ─── Report matrix ─────────────────────────────────────────

    public function test_global_matrix_shows_monthly_attendance_roster_and_columns(): void
    {
        $admin = $this->admin();
        $classRoom = $this->makeClassRoom();

        $attended = Student::factory()->create(['class_id' => $classRoom->id, 'full_name' => 'Siswa Absen', 'nis' => '1001', 'nisn' => '001001']);
        $otherStudent = Student::factory()->create(['class_id' => $classRoom->id, 'full_name' => 'Siswa Lain', 'nis' => '1002', 'nisn' => '001002']);

        $this->createAttendance($attended, $classRoom, 'rfid');

        $response = $this->actingAs($admin)->get(route('reports.attendance', ['tab' => 'global', 'month' => today()->month, 'year' => today()->year]));

        $response->assertOk();
        $response->assertSee('Siswa Absen');
        $response->assertSee('Siswa Lain');
        $response->assertSee('Presensi : Bulan');
        $response->assertSee('Rekap');
        $response->assertSee('NISN');
        $response->assertSee('NIS');
        $response->assertSee('Export Excel');
    }

    public function test_global_matrix_records_status_and_recap_counts(): void
    {
        $admin = $this->admin();
        $classRoom = $this->makeClassRoom();

        $student = Student::factory()->create(['class_id' => $classRoom->id, 'full_name' => 'Siswa Sakit']);

        $this->createAttendance($student, $classRoom, 'manual', 'sakit');

        $response = $this->actingAs($admin)->get(route('reports.attendance', [
            'tab' => 'global',
            'month' => today()->month,
            'year' => today()->year,
        ]));

        $response->assertOk();
        $response->assertSee('Siswa Sakit');
        $response->assertSee('title="Sakit"', false);
    }

    public function test_global_matrix_terlambat_recap(): void
    {
        $admin = $this->admin();
        $classRoom = $this->makeClassRoom();

        $student = Student::factory()->create(['class_id' => $classRoom->id, 'full_name' => 'Siswa Terlambat']);

        $this->createAttendance($student, $classRoom, 'qr', 'terlambat');

        $response = $this->actingAs($admin)->get(route('reports.attendance', [
            'tab' => 'global',
            'month' => today()->month,
            'year' => today()->year,
        ]));

        $response->assertOk();
        $response->assertSee('Siswa Terlambat');
        $response->assertSee('title="Terlambat"', false);
    }

    public function test_global_matrix_filters_by_class(): void
    {
        $admin = $this->admin();
        $classA = $this->makeClassRoom('X-A');
        $classB = $this->makeClassRoom('X-B');

        $studentA = Student::factory()->create(['class_id' => $classA->id, 'full_name' => 'Siswa Kali A']);
        $studentB = Student::factory()->create(['class_id' => $classB->id, 'full_name' => 'Siswa Kali B']);

        $this->createAttendance($studentA, $classA, 'manual');
        $this->createAttendance($studentB, $classB, 'manual');

        $response = $this->actingAs($admin)->get(route('reports.attendance', ['tab' => 'global', 'class_id' => $classA->id]));

        $response->assertOk();
        $response->assertSee('Siswa Kali A');
        $response->assertDontSee('Siswa Kali B');
    }

    public function test_export_monthly_attendance_excel(): void
    {
        $admin = $this->admin();
        $classRoom = $this->makeClassRoom();

        $student = Student::factory()->create(['class_id' => $classRoom->id, 'full_name' => 'Siswa Ekspor']);
        $this->createAttendance($student, $classRoom, 'manual', 'hadir');

        $response = $this->actingAs($admin)->get(route('reports.export.attendance', [
            'month' => today()->month,
            'year' => today()->year,
            'class_id' => $classRoom->id,
        ]));

        $response->assertOk();
        $response->assertHeader('content-disposition');
    }

    // ─── Enforcement: manual / S-I-A blocks other presensi ─────

    private function makeFullDayStudentWithCard(): array
    {
        $year = AcademicYear::factory()->create(['is_active' => true]);
        $classRoom = ClassRoom::factory()->create([
            'academic_year_id' => $year->id,
            'shift' => 'full',
            'name' => 'X-FULL',
        ]);

        $student = Student::factory()->create(['class_id' => $classRoom->id]);
        $card = StudentCard::factory()->create([
            'student_id' => $student->id,
            'academic_year_id' => $year->id,
            'rfid_uid' => 'GLOBAL0001',
            'status' => 'aktif',
        ]);

        AttendanceRule::create([
            'day_name' => Carbon::now()->locale('id')->translatedFormat('l'),
            'shift' => 'full',
            'checkin_start_time' => '05:30:00',
            'late_threshold_time' => '07:15:00',
            'late_tolerance_minutes' => 0,
            'checkout_start_time' => '14:00:00',
            'checkout_end_time' => '18:00:00',
            'is_active' => true,
        ]);

        return [$student, $classRoom, $card];
    }

    public function test_gate_scan_blocks_student_already_recorded_manually(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-09-25 08:00:00'));
        [$student, $classRoom, $card] = $this->makeFullDayStudentWithCard();

        Attendance::create([
            'student_id' => $student->id,
            'class_id' => $classRoom->id,
            'academic_year_id' => $classRoom->academic_year_id,
            'date' => today()->format('Y-m-d'),
            'status' => 'sakit',
            'source' => 'manual',
            'recorded_by' => $this->admin()->id,
        ]);

        $response = $this->postJson('/gate-scan/process', [
            'uid' => $card->rfid_uid,
            'source' => 'rfid',
        ]);

        $response->assertStatus(400)
            ->assertJson([
                'success' => false,
                'status' => 'warning',
            ]);

        $this->assertStringContainsString('dicatat manual', $response->json('message'));

        Carbon::setTestNow();
    }

    public function test_gate_scan_blocks_student_already_recorded_manually_via_qr(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-09-25 08:00:00'));
        [$student, $classRoom, $card] = $this->makeFullDayStudentWithCard();

        Attendance::create([
            'student_id' => $student->id,
            'class_id' => $classRoom->id,
            'academic_year_id' => $classRoom->academic_year_id,
            'date' => today()->format('Y-m-d'),
            'status' => 'alpa',
            'source' => 'manual',
            'recorded_by' => $this->admin()->id,
        ]);

        $response = $this->postJson('/gate-scan/process', [
            'uid' => $card->rfid_uid,
            'source' => 'qr',
        ]);

        $response->assertStatus(400)
            ->assertJson([
                'success' => false,
                'status' => 'warning',
            ]);

        $this->assertStringContainsString('dicatat manual', $response->json('message'));

        Carbon::setTestNow();
    }

    public function test_gate_scan_still_allows_checkout_after_scan_checkin(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-09-25 08:00:00'));
        [$student, $classRoom, $card] = $this->makeFullDayStudentWithCard();

        Attendance::create([
            'student_id' => $student->id,
            'class_id' => $classRoom->id,
            'academic_year_id' => $classRoom->academic_year_id,
            'date' => today()->format('Y-m-d'),
            'status' => 'hadir',
            'check_in_time' => '07:00:00',
            'source' => 'rfid',
            'recorded_by' => $this->admin()->id,
        ]);

        Carbon::setTestNow(Carbon::parse('2026-09-25 15:00:00'));

        $response = $this->postJson('/gate-scan/process', [
            'uid' => $card->rfid_uid,
            'source' => 'rfid',
        ]);

        $response->assertStatus(200);

        Carbon::setTestNow();
    }

    public function test_gps_checkin_blocked_when_student_recorded_manually(): void
    {
        $this->travelTo(Carbon::parse('2026-08-01 08:00:00'));

        $role = Role::firstOrCreate(
            ['name' => 'student'],
            ['id' => Str::uuid()->toString(), 'display_name' => 'Siswa']
        );

        $year = AcademicYear::factory()->create(['is_active' => true]);
        $classRoom = ClassRoom::factory()->create(['academic_year_id' => $year->id]);

        $student = Student::factory()->create(['class_id' => $classRoom->id]);
        $student->user()->update(['role' => 'student', 'role_id' => $role->id]);
        $student->user->roles()->sync([$role->id]);

        $location = AttendanceLocation::factory()->create([
            'name' => 'Sekolah',
            'address' => 'Jl. Sekolah No. 1',
            'latitude' => '-6.7006273',
            'longitude' => '108.5340457',
            'radius_meters' => 100,
            'is_active' => true,
        ]);

        Attendance::create([
            'student_id' => $student->id,
            'class_id' => $classRoom->id,
            'academic_year_id' => $year->id,
            'date' => today()->format('Y-m-d'),
            'status' => 'izin',
            'source' => 'manual',
            'recorded_by' => $this->admin()->id,
        ]);

        $response = $this->actingAs($student->user)->postJson(route('student.gps.process'), [
            'latitude' => '-6.7006273',
            'longitude' => '108.5340457',
            'accuracy' => 10,
            'location_id' => $location->id,
            'type' => 'in',
        ]);

        $response->assertStatus(400)
            ->assertJson([
                'success' => false,
                'status' => 'warning',
            ]);

        $this->assertStringContainsString('dicatat manual', $response->json('message'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }
}
