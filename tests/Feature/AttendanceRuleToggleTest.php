<?php

namespace Tests\Feature;

use App\Models\AttendanceRule;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class AttendanceRuleToggleTest extends TestCase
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

    public function test_admin_can_view_attendance_rules(): void
    {
        $response = $this->actingAs($this->adminUser())->get(route('attendance-rules.index'));

        $response->assertOk();
        $response->assertSee('Pengaturan Absensi');
        $response->assertSee('rules[full][Senin][is_active]');
        $response->assertSee('rules[full][Minggu][is_active]');
    }

    public function test_admin_can_toggle_effective_days(): void
    {
        $response = $this->actingAs($this->adminUser())->post(route('attendance-rules.store'), [
            'rules' => [
                'full' => [
                    'Senin' => [
                        'checkin_start_time' => '05:30',
                        'late_threshold_time' => '07:15',
                        'late_tolerance_minutes' => 0,
                        'checkout_start_time' => '14:00',
                        'checkout_end_time' => '18:00',
                        'is_active' => '1',
                    ],
                    'Minggu' => [
                        'checkin_start_time' => '05:30',
                        'late_threshold_time' => '07:15',
                        'late_tolerance_minutes' => 0,
                        'checkout_start_time' => '14:00',
                        'checkout_end_time' => '18:00',
                    ],
                ],
            ],
        ]);

        $response->assertRedirect(route('attendance-rules.index'));
        $this->assertDatabaseHas('attendance_rules', [
            'day_name' => 'Senin',
            'shift' => 'full',
            'is_active' => 1,
        ]);
        $this->assertDatabaseHas('attendance_rules', [
            'day_name' => 'Minggu',
            'shift' => 'full',
            'is_active' => 0,
        ]);
    }

    public function test_auto_created_defaults_keep_weekdays_active_and_weekends_inactive(): void
    {
        $this->actingAs($this->adminUser())->get(route('attendance-rules.index'));

        $this->assertDatabaseHas('attendance_rules', [
            'day_name' => 'Jumat',
            'shift' => 'full',
            'is_active' => 1,
        ]);
        $this->assertDatabaseHas('attendance_rules', [
            'day_name' => 'Sabtu',
            'shift' => 'full',
            'is_active' => 0,
        ]);
        $this->assertDatabaseHas('attendance_rules', [
            'day_name' => 'Minggu',
            'shift' => 'full',
            'is_active' => 0,
        ]);
    }

    public function test_inactive_day_returns_no_rule_for_today_scan(): void
    {
        $todayName = Carbon::now()->locale('id')->translatedFormat('l');

        AttendanceRule::create([
            'day_name' => $todayName,
            'shift' => 'full',
            'checkin_start_time' => '05:30:00',
            'late_threshold_time' => '07:15:00',
            'late_tolerance_minutes' => 0,
            'checkout_start_time' => '14:00:00',
            'checkout_end_time' => '18:00:00',
            'is_active' => false,
        ]);

        $this->assertNull(AttendanceRule::getTodayRule('full'));
    }

    public function test_non_admin_cannot_access_attendance_rules(): void
    {
        $user = User::factory()->create(['role' => 'teacher']);

        $response = $this->actingAs($user)->get(route('attendance-rules.index'));

        $response->assertForbidden();
    }
}
