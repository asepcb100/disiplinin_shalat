<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\AttendanceLocation;
use App\Models\ClassRoom;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LiveMonitoringTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function makeClassRoom(): ClassRoom
    {
        $academicYear = AcademicYear::factory()->create(['is_active' => true]);

        return ClassRoom::factory()->create([
            'academic_year_id' => $academicYear->id,
            'name' => 'X-TO 1',
        ]);
    }

    public function test_guest_can_view_live_monitoring_page(): void
    {
        $classRoom = $this->makeClassRoom();
        Student::factory()->create(['class_id' => $classRoom->id]);

        $response = $this->get(route('live-monitoring.index'));

        $response->assertOk();
        $response->assertSee('Live Monitoring');
        $response->assertSee('Matrix Kehadiran per Kelas');
        $response->assertSee('Log Presensi Realtime');
    }

    public function test_live_monitoring_data_is_public(): void
    {
        $admin = $this->admin();
        $classRoom = $this->makeClassRoom();

        Student::factory()->count(2)->create(['class_id' => $classRoom->id]);
        $lateStudent = Student::factory()->create(['class_id' => $classRoom->id]);

        Attendance::create([
            'student_id' => $lateStudent->id,
            'class_id' => $classRoom->id,
            'academic_year_id' => $classRoom->academic_year_id,
            'date' => today(),
            'status' => 'terlambat',
            'check_in_time' => '07:30:00',
            'source' => 'gps',
            'recorded_by' => $admin->id,
        ]);

        $response = $this->getJson(route('live-monitoring.data'));

        $response->assertOk()
            ->assertJsonPath('stats.total', 3)
            ->assertJsonPath('stats.hadir', 1)
            ->assertJsonPath('stats.terlambat', 1)
            ->assertJsonPath('stats.belum', 2)
            ->assertJsonPath('stats.by_source.gps', 1)
            ->assertJsonCount(1, 'logs')
            ->assertJsonCount(1, 'classMatrix')
            ->assertJsonPath('classMatrix.0.total', 3)
            ->assertJsonPath('classMatrix.0.hadir', 1);
    }

    public function test_live_monitoring_data_counts_qr_source(): void
    {
        $admin = $this->admin();
        $classRoom = $this->makeClassRoom();

        $student = Student::factory()->create(['class_id' => $classRoom->id]);

        Attendance::create([
            'student_id' => $student->id,
            'class_id' => $classRoom->id,
            'academic_year_id' => $classRoom->academic_year_id,
            'date' => today(),
            'status' => 'hadir',
            'check_in_time' => '07:00:00',
            'source' => 'qr',
            'recorded_by' => $admin->id,
        ]);

        $this->getJson(route('live-monitoring.data'))
            ->assertOk()
            ->assertJsonPath('stats.by_source.qr', 1)
            ->assertJsonPath('logs.0.source', 'qr')
            ->assertJsonPath('logs.0.source_label', 'QR Code');
    }

    public function test_live_monitoring_class_matrix_sorted_by_last_activity(): void
    {
        $admin = $this->admin();
        $academicYear = AcademicYear::factory()->create(['is_active' => true]);

        $classA = ClassRoom::factory()->create(['academic_year_id' => $academicYear->id, 'name' => 'X-A']);
        $classB = ClassRoom::factory()->create(['academic_year_id' => $academicYear->id, 'name' => 'X-B']);

        $studentA = Student::factory()->create(['class_id' => $classA->id]);
        $studentB = Student::factory()->create(['class_id' => $classB->id]);

        $attendanceA = Attendance::create([
            'student_id' => $studentA->id,
            'class_id' => $classA->id,
            'academic_year_id' => $academicYear->id,
            'date' => today(),
            'status' => 'hadir',
            'check_in_time' => '07:00:00',
            'source' => 'rfid',
            'recorded_by' => $admin->id,
        ]);
        $attendanceA->timestamps = false;
        $attendanceA->forceFill(['updated_at' => now()->subHour()])->save();

        $attendanceB = Attendance::create([
            'student_id' => $studentB->id,
            'class_id' => $classB->id,
            'academic_year_id' => $academicYear->id,
            'date' => today(),
            'status' => 'hadir',
            'check_in_time' => '07:00:00',
            'source' => 'gps',
            'recorded_by' => $admin->id,
        ]);
        $attendanceB->timestamps = false;
        $attendanceB->forceFill(['updated_at' => now()])->save();

        $this->getJson(route('live-monitoring.data'))
            ->assertOk()
            ->assertJsonPath('classMatrix.0.class_name', 'X-B')
            ->assertJsonPath('classMatrix.1.class_name', 'X-A')
            ->assertJsonPath('classMatrix.0.last_activity', now()->format('Y-m-d H:i:s'));
    }

    public function test_live_monitoring_maps_page_is_public(): void
    {
        AttendanceLocation::factory()->create([
            'name' => 'Sekolah',
            'address' => 'Jl. Sekolah No. 1',
            'latitude' => '-6.7006273',
            'longitude' => '108.5340457',
            'radius_meters' => 100,
            'is_active' => true,
        ]);

        $response = $this->get(route('live-monitoring.maps'));

        $response->assertOk();
        $response->assertSee('Monitoring Maps');
        $response->assertSee('lm-map');
    }

    public function test_live_monitoring_maps_data_is_public(): void
    {
        AttendanceLocation::factory()->create([
            'name' => 'Sekolah',
            'address' => 'Jl. Sekolah No. 1',
            'latitude' => '-6.7006273',
            'longitude' => '108.5340457',
            'radius_meters' => 100,
            'is_active' => true,
        ]);

        $this->getJson(route('live-monitoring.maps-data'))
            ->assertOk()
            ->assertJsonCount(1, 'locations');
    }
}
