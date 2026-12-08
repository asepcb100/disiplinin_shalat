<?php

namespace Tests\Feature;

use App\Models\AttendanceRule;
use App\Models\Holiday;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Tests\TestCase;

class ScanClosedPageTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        $adminRole = Role::create([
            'id' => Str::uuid(),
            'name' => 'admin',
            'display_name' => 'Administrator',
        ]);

        return User::factory()->create([
            'role' => 'admin',
            'role_id' => $adminRole->id,
        ]);
    }

    public function test_public_scan_shows_weekend_message_on_saturday(): void
    {
        $this->travelTo(Carbon::parse('2026-09-19 08:00:00'));

        $response = $this->get(route('public.gate-scan'));

        $response->assertOk();
        $response->assertSee('Selamat Berakhir Pekan');
        $response->assertSee('Absensi siswa ditutup hari ini');
        $response->assertSee('Sabtu, 19 September 2026');
    }

    public function test_public_qr_scan_shows_weekend_message_on_sunday(): void
    {
        $this->travelTo(Carbon::parse('2026-09-20 08:00:00'));

        $response = $this->get(route('public.qr-scan'));

        $response->assertOk();
        $response->assertSee('Selamat Berakhir Pekan');
    }

    public function test_public_scan_shows_holiday_message_with_holiday_name(): void
    {
        $this->travelTo(Carbon::parse('2026-08-17 08:00:00'));

        Holiday::factory()->create([
            'name' => 'Hari Kemerdekaan Republik Indonesia',
            'date' => '2026-08-17',
            'end_date' => null,
        ]);

        $response = $this->get(route('public.gate-scan'));

        $response->assertOk();
        $response->assertSee('Selamat Hari Libur');
        $response->assertSee('Hari Kemerdekaan Republik Indonesia');
    }

    public function test_public_scan_shows_holiday_message_for_range_holiday(): void
    {
        $this->travelTo(Carbon::parse('2026-03-22 08:00:00'));

        Holiday::factory()->create([
            'name' => 'Hari Raya Idulfitri 1447 H',
            'date' => '2026-03-21',
            'end_date' => '2026-03-22',
        ]);

        $response = $this->get(route('public.gate-scan'));

        $response->assertOk();
        $response->assertSee('Selamat Hari Libur');
        $response->assertSee('Hari Raya Idulfitri 1447 H');
    }

    public function test_public_scan_shows_not_effective_message_on_inactive_weekday(): void
    {
        $this->travelTo(Carbon::parse('2026-09-17 08:00:00'));

        AttendanceRule::create([
            'day_name' => 'Kamis',
            'shift' => 'full',
            'checkin_start_time' => '05:30:00',
            'late_threshold_time' => '07:15:00',
            'late_tolerance_minutes' => 0,
            'checkout_start_time' => '14:00:00',
            'checkout_end_time' => '18:00:00',
            'is_active' => false,
        ]);

        $response = $this->get(route('public.gate-scan'));

        $response->assertOk();
        $response->assertSee('Hari Ini Bukan Hari Efektif Belajar');
    }

    public function test_public_scan_renders_scan_page_on_active_weekday(): void
    {
        $this->travelTo(Carbon::parse('2026-09-18 08:00:00'));

        AttendanceRule::create([
            'day_name' => 'Jumat',
            'shift' => 'full',
            'checkin_start_time' => '05:30:00',
            'late_threshold_time' => '07:15:00',
            'late_tolerance_minutes' => 0,
            'checkout_start_time' => '14:00:00',
            'checkout_end_time' => '18:00:00',
            'is_active' => true,
        ]);

        $response = $this->get(route('public.gate-scan'));

        $response->assertOk();
        $response->assertSee('Scan Kartu RFID');
        $response->assertDontSee('Absensi siswa ditutup hari ini');
    }

    public function test_auth_gate_scan_shows_closed_page_on_weekend(): void
    {
        $this->travelTo(Carbon::parse('2026-09-19 08:00:00'));

        $response = $this->actingAs($this->adminUser())->get(route('gate-scan.index'));

        $response->assertOk();
        $response->assertSee('Selamat Berakhir Pekan');
    }

    public function test_auth_qr_scan_shows_closed_page_on_holiday(): void
    {
        $this->travelTo(Carbon::parse('2026-08-17 08:00:00'));

        Holiday::factory()->create([
            'name' => 'Hari Kemerdekaan Republik Indonesia',
            'date' => '2026-08-17',
            'end_date' => null,
        ]);

        $response = $this->actingAs($this->adminUser())->get(route('qr-scan.index'));

        $response->assertOk();
        $response->assertSee('Selamat Hari Libur');
        $response->assertSee('Hari Kemerdekaan Republik Indonesia');
    }

    public function test_auth_gate_scan_renders_scan_page_on_active_weekday(): void
    {
        $this->travelTo(Carbon::parse('2026-09-18 08:00:00'));

        AttendanceRule::create([
            'day_name' => 'Jumat',
            'shift' => 'full',
            'checkin_start_time' => '05:30:00',
            'late_threshold_time' => '07:15:00',
            'late_tolerance_minutes' => 0,
            'checkout_start_time' => '14:00:00',
            'checkout_end_time' => '18:00:00',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->adminUser())->get(route('gate-scan.index'));

        $response->assertOk();
        $response->assertDontSee('Absensi siswa ditutup hari ini');
    }
}
