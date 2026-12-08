<?php

namespace Tests\Feature;

use App\Models\AttendanceRule;
use App\Models\SchoolProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class QrScanViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_qr_scan_desktop_view_renders_successfully(): void
    {
        // Travel to Wednesday morning
        $this->travelTo(Carbon::parse('2026-10-28 07:00:00'));

        AttendanceRule::create([
            'day_name' => 'Rabu',
            'shift' => 'pagi',
            'checkin_start_time' => '06:30:00',
            'checkin_end_time' => '08:00:00',
            'late_threshold_time' => '07:15:00',
            'late_tolerance_minutes' => 15,
            'checkout_start_time' => '15:00:00',
            'checkout_end_time' => '17:00:00',
            'is_active' => true,
        ]);

        SchoolProfile::create([
            'name' => 'SMK Negeri 1 Gunung Jati',
            'npsn' => '20253891',
        ]);

        $response = $this->get(route('public.qr-scan'));

        $response->assertOk();
        $response->assertSee('Scan QR Code Absensi – Disiplin.in');
        $response->assertSee('SMK Negeri 1 Gunung Jati');
        $response->assertSee('Terminal Gerbang Aktif (QR Code)');
        $response->assertSee('Layar Penuh');
        $response->assertSee('JADWAL OPERASIONAL:');
        $response->assertSee('MASUK HARI INI');
        $response->assertSee('TERLAMBAT HARI INI');
        $response->assertSee('ARUS LOG PRESENSI (QR)');
        $response->assertSee('Rabu, 28 Oktober 2026');
        $response->assertDontSee('28282828');
        $response->assertDontSee('OktoberOktoberOktober');
    }
}
