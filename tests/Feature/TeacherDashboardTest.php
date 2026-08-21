<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\TeacherAttendance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class TeacherDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_dashboard_shows_today_attendance_and_kinerja(): void
    {
        $roleId = Str::uuid()->toString();
        $role = Role::create([
            'id' => $roleId,
            'name' => 'teacher',
            'display_name' => 'Guru',
        ]);
        $user = User::factory()->create(['role' => 'teacher', 'role_id' => $roleId]);
        $user->roles()->sync([$roleId]);

        TeacherAttendance::create([
            'teacher_user_id' => $user->id,
            'date' => today(),
            'status' => 'hadir',
            'check_in_time' => Carbon::parse('08:00:00'),
            'check_out_time' => Carbon::parse('10:30:00'),
            'source' => 'gps',
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('id="kinerja-jam-datang"', false);
        $response->assertSee('08:00:00', false);
        $response->assertSee('10:30:00', false);
        $response->assertSee('id="kinerja-menit">150</span>', false);
        $response->assertSee('id="kinerja-pct">50</span>', false);
    }

    public function test_teacher_dashboard_without_attendance_shows_placeholders(): void
    {
        $roleId = Str::uuid()->toString();
        $role = Role::create([
            'id' => $roleId,
            'name' => 'teacher',
            'display_name' => 'Guru',
        ]);
        $user = User::factory()->create(['role' => 'teacher', 'role_id' => $roleId]);
        $user->roles()->sync([$roleId]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('--:--:--', false);
        $response->assertSee('id="kinerja-menit">0</span>', false);
        $response->assertSee('id="kinerja-pct">0</span>', false);
    }
}
