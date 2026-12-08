<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\AttendanceLocation;
use App\Models\ClassRoom;
use App\Models\SchoolProfile;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class PublicAttendanceViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_absensi_page_renders_with_locations_and_map(): void
    {
        $this->travelTo(Carbon::parse('2026-10-28 08:00:00'));

        $academicYear = AcademicYear::create([
            'year_label' => '2026/2027',
            'start_date' => '2026-07-01',
            'end_date' => '2027-06-30',
            'is_active' => true,
        ]);

        $period = AcademicPeriod::create([
            'academic_year_id' => $academicYear->id,
            'semester' => 1,
            'start_date' => '2026-07-01',
            'end_date' => '2026-12-31',
            'is_current' => true,
        ]);

        SchoolProfile::create([
            'name' => 'SMK Negeri 1 Contoh',
            'npsn' => '12345678',
        ]);

        $class = ClassRoom::create([
            'academic_period_id' => $period->id,
            'name' => 'XII RPL 1',
            'grade' => '12',
        ]);

        $user = User::factory()->create();

        $student = Student::create([
            'user_id' => $user->id,
            'full_name' => 'Ahmad Fajar',
            'nisn' => '0012345678',
            'nis' => '12001',
            'gender' => 'male',
        ]);

        AttendanceLocation::create([
            'name' => 'Gerbang Utama Barat',
            'address' => 'Jl. Pendidikan No. 12',
            'latitude' => '-6.7011470',
            'longitude' => '108.5340350',
            'radius_meters' => 25,
            'is_active' => true,
        ]);

        AttendanceLocation::create([
            'name' => 'Gerbang Belakang Nonaktif',
            'address' => 'Jl. Belakang No. 99',
            'latitude' => '-6.7020000',
            'longitude' => '108.5350000',
            'radius_meters' => 15,
            'is_active' => false,
        ]);

        Attendance::create([
            'student_id' => $student->id,
            'class_id' => $class->id,
            'academic_period_id' => $period->id,
            'date' => '2026-10-28',
            'status' => 'hadir',
            'check_in_time' => Carbon::parse('2026-10-28 06:45:00'),
            'source' => 'rfid',
            'recorded_by' => $user->id,
        ]);

        $response = $this->get(route('public.absensi', [
            'class_id' => $class->id,
            'date' => '2026-10-28',
        ]));

        $response->assertOk();
        $response->assertSee('Rekap Absensi Siswa', false);
        $response->assertSee('SMK Negeri 1 Contoh');
        $response->assertSee('Peta Titik Presensi GPS');
        $response->assertSee('public-gps-map');
        $response->assertSee('Gerbang Utama Barat');
        $response->assertSee('Jl. Pendidikan No. 12');
        $response->assertSee('Radius: 25m');
        $response->assertDontSee('Gerbang Belakang Nonaktif');
        $response->assertSee('Ahmad Fajar');
        $response->assertSee('0012345678');
        $response->assertSee('Hadir');
        $response->assertSee('06:45 WIB');
        $response->assertSee('RFID');
        $response->assertSee('Daftar Rekap Siswa');
    }

    public function test_public_absensi_page_empty_attendance_shows_empty_state(): void
    {
        $this->travelTo(Carbon::parse('2026-10-28 08:00:00'));

        $academicYear = AcademicYear::create([
            'year_label' => '2026/2027',
            'start_date' => '2026-07-01',
            'end_date' => '2027-06-30',
            'is_active' => true,
        ]);

        $period = AcademicPeriod::create([
            'academic_year_id' => $academicYear->id,
            'semester' => 1,
            'start_date' => '2026-07-01',
            'end_date' => '2026-12-31',
            'is_current' => true,
        ]);

        $class = ClassRoom::create([
            'academic_period_id' => $period->id,
            'name' => 'X TKJ 1',
            'grade' => '10',
        ]);

        $response = $this->get(route('public.absensi', [
            'class_id' => $class->id,
            'date' => '2026-10-28',
        ]));

        $response->assertOk();
        $response->assertSee('Belum Ada Catatan Presensi');
    }
}
