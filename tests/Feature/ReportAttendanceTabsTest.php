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

class ReportAttendanceTabsTest extends TestCase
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
            'name' => 'X-TEST',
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
            'date' => today(),
            'status' => $status,
            'check_in_time' => $status === 'terlambat' ? '07:30:00' : '06:55:00',
            'source' => $source,
            'location_id' => $location?->id,
            'check_in_latitude' => $location?->latitude,
            'check_in_longitude' => $location?->longitude,
            'recorded_by' => $this->admin()->id,
        ]);
    }

    public function test_manual_tab_only_shows_manual_source_records(): void
    {
        $admin = $this->admin();
        $classRoom = $this->makeClassRoom();

        $manualStudent = Student::factory()->create(['class_id' => $classRoom->id, 'full_name' => 'Manual Karyawan']);
        $rfidStudent = Student::factory()->create(['class_id' => $classRoom->id, 'full_name' => 'RFID Karyawan']);
        $qrStudent = Student::factory()->create(['class_id' => $classRoom->id, 'full_name' => 'QR Karyawan']);
        $gpsStudent = Student::factory()->create(['class_id' => $classRoom->id, 'full_name' => 'GPS Karyawan']);

        $this->createAttendance($manualStudent, $classRoom, 'manual');
        $this->createAttendance($rfidStudent, $classRoom, 'rfid');
        $this->createAttendance($qrStudent, $classRoom, 'qr');
        $this->createAttendance($gpsStudent, $classRoom, 'gps');

        $response = $this->actingAs($admin)->get(route('reports.attendance', ['tab' => 'manual']));

        $response->assertOk();
        $response->assertSee('Manual Karyawan');
        $response->assertDontSee('RFID Karyawan');
        $response->assertDontSee('QR Karyawan');
        $response->assertDontSee('GPS Karyawan');
    }

    public function test_default_tab_is_global_matrix(): void
    {
        $admin = $this->admin();
        $classRoom = $this->makeClassRoom();

        $manualStudent = Student::factory()->create(['class_id' => $classRoom->id, 'full_name' => 'Manual Karyawan']);
        $gpsStudent = Student::factory()->create(['class_id' => $classRoom->id, 'full_name' => 'GPS Karyawan']);

        $this->createAttendance($manualStudent, $classRoom, 'manual', 'sakit');
        $this->createAttendance($gpsStudent, $classRoom, 'gps');

        $response = $this->actingAs($admin)->get(route('reports.attendance'));

        $response->assertOk();
        $response->assertSee('Rekap Gabungan');
        $response->assertSee('Manual Karyawan');
        $response->assertSee('GPS Karyawan');
    }

    public function test_qr_tab_shows_scan_qr_records_only(): void
    {
        $admin = $this->admin();
        $classRoom = $this->makeClassRoom();

        $qrStudent = Student::factory()->create(['class_id' => $classRoom->id, 'full_name' => 'QR Karyawan']);
        $rfidStudent = Student::factory()->create(['class_id' => $classRoom->id, 'full_name' => 'RFID Karyawan']);

        $this->createAttendance($qrStudent, $classRoom, 'qr');
        $this->createAttendance($rfidStudent, $classRoom, 'rfid');

        $response = $this->actingAs($admin)->get(route('reports.attendance', ['tab' => 'qr']));

        $response->assertOk();
        $response->assertSee('QR Karyawan');
        $response->assertDontSee('RFID Karyawan');
        $response->assertSee('Data Rekap Scan QR');
    }

    public function test_gps_tab_shows_gps_records_with_location(): void
    {
        $admin = $this->admin();
        $classRoom = $this->makeClassRoom();

        $location = AttendanceLocation::factory()->create([
            'name' => 'Gerbang Utama',
            'address' => 'Jl. Sekolah No. 1',
            'latitude' => -8.1234567,
            'longitude' => 115.1234567,
            'is_active' => true,
        ]);

        $gpsStudent = Student::factory()->create(['class_id' => $classRoom->id, 'full_name' => 'GPS Karyawan']);
        $manualStudent = Student::factory()->create(['class_id' => $classRoom->id, 'full_name' => 'Manual Karyawan']);

        $this->createAttendance($gpsStudent, $classRoom, 'gps', 'terlambat', $location);
        $this->createAttendance($manualStudent, $classRoom, 'manual');

        $response = $this->actingAs($admin)->get(route('reports.attendance', ['tab' => 'gps']));

        $response->assertOk();
        $response->assertSee('GPS Karyawan');
        $response->assertDontSee('Manual Karyawan');
        $response->assertSee('Gerbang Utama');
        $response->assertSee('Data Rekap Presensi GPS');
    }

    public function test_gps_tab_shows_location_coordinates(): void
    {
        $admin = $this->admin();
        $classRoom = $this->makeClassRoom();

        $location = AttendanceLocation::factory()->create([
            'name' => 'Gerbang Utama',
            'address' => 'Jl. Sekolah No. 1',
            'latitude' => -8.1234567,
            'longitude' => 115.1234567,
            'is_active' => true,
        ]);

        $gpsStudent = Student::factory()->create(['class_id' => $classRoom->id, 'full_name' => 'GPS Karyawan']);

        $this->createAttendance($gpsStudent, $classRoom, 'gps', 'hadir', $location);

        $response = $this->actingAs($admin)->get(route('reports.attendance', ['tab' => 'gps']));

        $response->assertOk();
        $response->assertSee('-8.123457');
        $response->assertSee('115.123457');
    }

    public function test_qr_tab_does_not_include_manual_or_gps_records_in_stats(): void
    {
        $admin = $this->admin();
        $classRoom = $this->makeClassRoom();

        $qrStudent = Student::factory()->create(['class_id' => $classRoom->id]);
        $manualStudent = Student::factory()->create(['class_id' => $classRoom->id]);
        $gpsStudent = Student::factory()->create(['class_id' => $classRoom->id]);

        $this->createAttendance($qrStudent, $classRoom, 'qr');
        $this->createAttendance($manualStudent, $classRoom, 'manual');
        $this->createAttendance($gpsStudent, $classRoom, 'gps', 'terlambat');

        $response = $this->actingAs($admin)->get(route('reports.attendance', ['tab' => 'qr']));

        $response->assertOk();
        $response->assertSee('Total Scan');
        $response->assertSee('<p class="text-xl font-black text-gray-900 mt-1">1</p>', false);
    }

    public function test_qr_export_returns_excel_download(): void
    {
        $admin = $this->admin();
        $classRoom = $this->makeClassRoom();

        $qrStudent = Student::factory()->create(['class_id' => $classRoom->id]);

        $this->createAttendance($qrStudent, $classRoom, 'qr');

        $response = $this->actingAs($admin)->get(route('reports.export.qr', ['start_date' => today()->format('Y-m-d'), 'end_date' => today()->format('Y-m-d')]));

        $response->assertOk();
        $this->assertStringContainsString('laporan_absensi_qr', $response->headers->get('content-disposition'));
    }

    public function test_gps_export_returns_excel_download(): void
    {
        $admin = $this->admin();
        $classRoom = $this->makeClassRoom();

        $gpsStudent = Student::factory()->create(['class_id' => $classRoom->id]);

        $this->createAttendance($gpsStudent, $classRoom, 'gps');

        $response = $this->actingAs($admin)->get(route('reports.export.gps', ['start_date' => today()->format('Y-m-d'), 'end_date' => today()->format('Y-m-d')]));

        $response->assertOk();
        $this->assertStringContainsString('laporan_absensi_gps', $response->headers->get('content-disposition'));
    }

    public function test_attendance_tabs_render_all_source_tab_links(): void
    {
        $admin = $this->admin();
        $classRoom = $this->makeClassRoom();

        Student::factory()->create(['class_id' => $classRoom->id]);

        $response = $this->actingAs($admin)->get(route('reports.attendance', ['tab' => 'manual']));

        $response->assertOk();
        $response->assertSee('Scan QR');
        $response->assertSee('GPS');
        $response->assertSee('RFID (Gerbang)');
        $response->assertSee('Ekstrakurikuler');
    }
}
