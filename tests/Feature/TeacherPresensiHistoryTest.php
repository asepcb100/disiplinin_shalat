<?php

namespace Tests\Feature;

use App\Models\AttendanceLocation;
use App\Models\Role;
use App\Models\TeacherAttendance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class TeacherPresensiHistoryTest extends TestCase
{
    use RefreshDatabase;

    private function teacherUser(): User
    {
        $role = Role::firstOrCreate(
            ['name' => 'teacher'],
            ['id' => Str::uuid()->toString(), 'display_name' => 'Guru']
        );
        $user = User::factory()->create(['role' => 'teacher', 'role_id' => $role->id]);
        $user->roles()->sync([$role->id]);

        return $user;
    }

    public function test_history_page_shows_records_and_stats(): void
    {
        $user = $this->teacherUser();
        $location = AttendanceLocation::factory()->create([
            'name' => 'Sekolah',
            'address' => 'Jl. Sekolah No. 1',
            'latitude' => '-6.7006273',
            'longitude' => '108.5340457',
            'radius_meters' => 100,
            'is_active' => true,
        ]);

        TeacherAttendance::create([
            'teacher_user_id' => $user->id,
            'date' => today(),
            'status' => 'hadir',
            'check_in_time' => Carbon::parse('08:00:00'),
            'check_out_time' => Carbon::parse('11:30:00'),
            'location_id' => $location->id,
            'source' => 'gps',
        ]);

        TeacherAttendance::create([
            'teacher_user_id' => $user->id,
            'date' => today()->subDay(),
            'status' => 'hadir',
            'check_in_time' => Carbon::parse('08:10:00'),
            'check_out_time' => Carbon::parse('12:10:00'),
            'source' => 'gps',
        ]);

        $response = $this->actingAs($user)->get(route('teacher.presensi-history'));

        $response->assertOk();
        $response->assertSee('Total Hari', false);
        $response->assertSee('08:00', false);
        $response->assertSee('11:30', false);
        $response->assertSee('12:10', false);
        $response->assertSee('Sekolah', false);
        $response->assertSee('7j 30m', false);
    }

    public function test_history_page_isolates_records_per_teacher(): void
    {
        $user = $this->teacherUser();
        $other = $this->teacherUser();

        TeacherAttendance::create([
            'teacher_user_id' => $user->id,
            'date' => today(),
            'status' => 'hadir',
            'check_in_time' => Carbon::parse('08:00:00'),
            'check_out_time' => Carbon::parse('11:30:00'),
            'source' => 'gps',
        ]);

        TeacherAttendance::create([
            'teacher_user_id' => $other->id,
            'date' => today(),
            'status' => 'hadir',
            'check_in_time' => Carbon::parse('07:00:00'),
            'check_out_time' => Carbon::parse('15:00:00'),
            'source' => 'gps',
        ]);

        $response = $this->actingAs($user)->get(route('teacher.presensi-history'));

        $response->assertOk();
        $response->assertSee('08:00', false);
        $response->assertDontSee('07:00', false);
        $response->assertSee('3j 30m', false);
    }

    public function test_history_page_empty_state(): void
    {
        $user = $this->teacherUser();

        $response = $this->actingAs($user)->get(route('teacher.presensi-history'));

        $response->assertOk();
        $response->assertSee('Belum ada riwayat presensi', false);
        $response->assertSee('0', false);
    }
}
