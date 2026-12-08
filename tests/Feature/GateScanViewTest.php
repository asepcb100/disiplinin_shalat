<?php

namespace Tests\Feature;

use App\Models\AttendanceRule;
use App\Models\SchoolProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class GateScanViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_gate_scan_desktop_view_renders_successfully(): void
    {
        // Travel to Wednesday morning (regular school day)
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

        $response = $this->get(route('public.gate-scan'));

        $response->assertOk();
        $response->assertSee('Scan Kartu RFID – Disiplin.in');
        $response->assertSee('SMK Negeri 1 Gunung Jati');
        $response->assertSee('Terminal Gerbang Aktif (RFID)');
        $response->assertSee('Tempelkan Kartu RFID Anda');
        $response->assertSee('MASUK HARI INI');
        $response->assertSee('TERLAMBAT HARI INI');
        $response->assertSee('ARUS LOG PRESENSI');
        $response->assertSee('Layar Penuh');
        $response->assertSee('Rabu, 28 Oktober 2026');
        $response->assertDontSee('28282828');
        $response->assertDontSee('OktoberOktoberOktober');
    }
}
