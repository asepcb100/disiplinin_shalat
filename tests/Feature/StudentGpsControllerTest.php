<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\AttendanceLocation;
use App\Models\AttendanceRule;
use App\Models\Role;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class StudentGpsControllerTest extends TestCase
{
    use RefreshDatabase;

    private function studentUser(): Student
    {
        $role = Role::firstOrCreate(
            ['name' => 'student'],
            ['id' => Str::uuid()->toString(), 'display_name' => 'Siswa']
        );

        $student = Student::factory()->create();
        $student->user()->update(['role' => 'student', 'role_id' => $role->id]);
        $student->user->roles()->sync([$role->id]);

        return $student;
    }

    private function makeLocation(): AttendanceLocation
    {
        return AttendanceLocation::factory()->create([
            'name' => 'Sekolah',
            'address' => 'Jl. Sekolah No. 1',
            'latitude' => '-6.7006273',
            'longitude' => '108.5340457',
            'radius_meters' => 100,
            'is_active' => true,
        ]);
    }

    public function test_student_gps_show_page_loads_successfully(): void
    {
        $student = $this->studentUser();
        $this->makeLocation();

        $response = $this->actingAs($student->user)
            ->get(route('student.gps'));

        $response->assertOk();
        $response->assertSee('Lokasi Absen');
        $response->assertSee('Jam Masuk');
        $response->assertSee('Absen Masuk');
    }

    public function test_student_gps_show_displays_today_rule_from_attendance_rules(): void
    {
        $student = $this->studentUser();
        $this->makeLocation();

        AttendanceRule::create([
            'day_name' => now()->locale('id')->translatedFormat('l'),
            'shift' => 'full',
            'checkin_start_time' => '05:30:00',
            'late_threshold_time' => '07:15:00',
            'late_tolerance_minutes' => 5,
            'checkout_start_time' => '14:00:00',
            'checkout_end_time' => '18:00:00',
            'is_active' => true,
        ]);

        $response = $this->actingAs($student->user)
            ->get(route('student.gps'));

        $response->assertOk();
        $response->assertSee('Aturan Absensi Hari Ini');
        $response->assertSee('07:15');
        $response->assertSee('5 mnt');
        $response->assertSee('14:00');
        $response->assertSee('18:00');
    }

    public function test_student_gps_checkin_success_when_within_location(): void
    {
        $this->travelTo(Carbon::parse('2026-08-01 08:00:00'));
        AcademicYear::factory()->create(['is_active' => true]);

        $student = $this->studentUser();
        $location = $this->makeLocation();

        $response = $this->actingAs($student->user)
            ->post(route('student.gps.process'), [
                'latitude' => '-6.7006273',
                'longitude' => '108.5340457',
                'accuracy' => 10,
                'location_id' => $location->id,
                'type' => 'in',
            ]);

        $response->assertOk();
        $response->assertJson(['success' => true]);
        $response->assertJsonFragment(['message' => 'Berhasil Absen Masuk GPS.']);

        $this->assertDatabaseHas('attendances', [
            'student_id' => $student->id,
            'source' => 'gps',
            'check_in_time' => '2026-08-01 08:00:00',
        ]);
    }

    public function test_student_gps_checkout_success_after_checkin(): void
    {
        $this->travelTo(Carbon::parse('2026-08-01 15:00:00'));
        AcademicYear::factory()->create(['is_active' => true]);

        $student = $this->studentUser();
        $location = $this->makeLocation();

        Attendance::create([
            'student_id' => $student->id,
            'class_id' => $student->class_id,
            'academic_year_id' => AcademicYear::where('is_active', true)->first()->id,
            'date' => '2026-08-01',
            'status' => 'hadir',
            'check_in_time' => '08:00:00',
            'source' => 'gps',
            'recorded_by' => $student->user_id,
        ]);

        $response = $this->actingAs($student->user)
            ->post(route('student.gps.process'), [
                'latitude' => '-6.7006273',
                'longitude' => '108.5340457',
                'accuracy' => 10,
                'location_id' => $location->id,
                'type' => 'out',
            ]);

        $response->assertOk();
        $response->assertJson(['success' => true]);
        $response->assertJsonFragment(['message' => 'Berhasil Absen Pulang GPS.']);

        $this->assertDatabaseHas('attendances', [
            'student_id' => $student->id,
            'check_out_time' => '2026-08-01 15:00:00',
        ]);
    }

    public function test_student_gps_submission_fails_when_outside_location(): void
    {
        $student = $this->studentUser();
        $location = $this->makeLocation();

        $response = $this->actingAs($student->user)
            ->post(route('student.gps.process'), [
                'latitude' => '51.5074',
                'longitude' => '-0.1278',
                'accuracy' => 10,
                'location_id' => $location->id,
                'type' => 'in',
            ]);

        $response->assertStatus(422);
        $response->assertJson(['success' => false]);
    }

    public function test_student_gps_submission_fails_when_accuracy_too_weak(): void
    {
        $student = $this->studentUser();
        $location = $this->makeLocation();

        $response = $this->actingAs($student->user)
            ->post(route('student.gps.process'), [
                'latitude' => '-6.7006273',
                'longitude' => '108.5340457',
                'accuracy' => 500,
                'location_id' => $location->id,
                'type' => 'in',
            ]);

        $response->assertStatus(422);
        $response->assertJson(['success' => false]);
        $response->assertJsonFragment(['message' => 'Sinyal GPS terlalu lemah (akurasi: 500m). Pindah ke area terbuka lalu coba lagi.']);
    }

    public function test_student_gps_submission_fails_when_already_checked_in(): void
    {
        $this->travelTo(Carbon::parse('2026-08-01 08:00:00'));
        AcademicYear::factory()->create(['is_active' => true]);

        $student = $this->studentUser();
        $location = $this->makeLocation();

        Attendance::create([
            'student_id' => $student->id,
            'class_id' => $student->class_id,
            'academic_year_id' => AcademicYear::where('is_active', true)->first()->id,
            'date' => '2026-08-01',
            'status' => 'hadir',
            'check_in_time' => '08:00:00',
            'source' => 'gps',
            'recorded_by' => $student->user_id,
        ]);

        $response = $this->actingAs($student->user)
            ->post(route('student.gps.process'), [
                'latitude' => '-6.7006273',
                'longitude' => '108.5340457',
                'accuracy' => 10,
                'location_id' => $location->id,
                'type' => 'in',
            ]);

        $response->assertStatus(400);
        $response->assertJson(['success' => false]);
        $response->assertJsonFragment(['message' => 'Anda sudah melakukan absen masuk hari ini.']);
    }

    private function createFullDayRule(int $lateTolerance = 0, string $lateThreshold = '06:30:00'): AttendanceRule
    {
        return AttendanceRule::create([
            'day_name' => now()->locale('id')->translatedFormat('l'),
            'shift' => 'full',
            'checkin_start_time' => '05:30:00',
            'late_threshold_time' => $lateThreshold,
            'late_tolerance_minutes' => $lateTolerance,
            'checkout_start_time' => '14:00:00',
            'checkout_end_time' => '18:00:00',
            'is_active' => true,
        ]);
    }

    public function test_checkin_before_late_threshold_is_not_late(): void
    {
        $this->travelTo(Carbon::parse('2026-08-01 06:21:00'));
        $this->createFullDayRule();
        $location = $this->makeLocation();
        AcademicYear::factory()->create(['is_active' => true]);

        $student = $this->studentUser();

        $response = $this->actingAs($student->user)
            ->post(route('student.gps.process'), [
                'latitude' => '-6.7006273',
                'longitude' => '108.5340457',
                'accuracy' => 10,
                'location_id' => $location->id,
                'type' => 'in',
            ]);

        $response->assertOk();
        $response->assertJson(['success' => true, 'status' => 'present']);
        $this->assertDatabaseHas('attendances', [
            'student_id' => $student->id,
            'status' => 'hadir',
        ]);
    }

    public function test_checkin_on_the_exact_late_threshold_minute_is_not_late(): void
    {
        $this->travelTo(Carbon::parse('2026-08-01 06:30:59'));
        $this->createFullDayRule();
        $location = $this->makeLocation();
        AcademicYear::factory()->create(['is_active' => true]);

        $student = $this->studentUser();

        $response = $this->actingAs($student->user)
            ->post(route('student.gps.process'), [
                'latitude' => '-6.7006273',
                'longitude' => '108.5340457',
                'accuracy' => 10,
                'location_id' => $location->id,
                'type' => 'in',
            ]);

        $response->assertOk();
        $response->assertJson(['success' => true, 'status' => 'present']);
        $this->assertDatabaseHas('attendances', [
            'student_id' => $student->id,
            'status' => 'hadir',
        ]);
    }

    public function test_checkin_right_after_late_threshold_is_late(): void
    {
        $this->travelTo(Carbon::parse('2026-08-01 06:31:00'));
        $this->createFullDayRule();
        $location = $this->makeLocation();
        AcademicYear::factory()->create(['is_active' => true]);

        $student = $this->studentUser();

        $response = $this->actingAs($student->user)
            ->post(route('student.gps.process'), [
                'latitude' => '-6.7006273',
                'longitude' => '108.5340457',
                'accuracy' => 10,
                'location_id' => $location->id,
                'type' => 'in',
            ]);

        $response->assertOk();
        $response->assertJson(['success' => true, 'status' => 'late']);
        $this->assertDatabaseHas('attendances', [
            'student_id' => $student->id,
            'status' => 'terlambat',
        ]);
    }

    public function test_checkin_within_late_tolerance_is_not_late(): void
    {
        $this->travelTo(Carbon::parse('2026-08-01 06:35:59'));
        $this->createFullDayRule(5);
        $location = $this->makeLocation();
        AcademicYear::factory()->create(['is_active' => true]);

        $student = $this->studentUser();

        $response = $this->actingAs($student->user)
            ->post(route('student.gps.process'), [
                'latitude' => '-6.7006273',
                'longitude' => '108.5340457',
                'accuracy' => 10,
                'location_id' => $location->id,
                'type' => 'in',
            ]);

        $response->assertOk();
        $response->assertJson(['success' => true, 'status' => 'present']);
        $this->assertDatabaseHas('attendances', [
            'student_id' => $student->id,
            'status' => 'hadir',
        ]);
    }

    public function test_checkin_past_late_tolerance_is_late(): void
    {
        $this->travelTo(Carbon::parse('2026-08-01 06:36:00'));
        $this->createFullDayRule(5);
        $location = $this->makeLocation();
        AcademicYear::factory()->create(['is_active' => true]);

        $student = $this->studentUser();

        $response = $this->actingAs($student->user)
            ->post(route('student.gps.process'), [
                'latitude' => '-6.7006273',
                'longitude' => '108.5340457',
                'accuracy' => 10,
                'location_id' => $location->id,
                'type' => 'in',
            ]);

        $response->assertOk();
        $response->assertJson(['success' => true, 'status' => 'late']);
        $this->assertDatabaseHas('attendances', [
            'student_id' => $student->id,
            'status' => 'terlambat',
        ]);
    }
}
