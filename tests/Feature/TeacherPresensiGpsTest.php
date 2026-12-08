<?php

namespace Tests\Feature;

use App\Models\AttendanceLocation;
use App\Models\TeacherAttendance;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherPresensiGpsTest extends TestCase
{
    use RefreshDatabase;

    public function test_presensi_gps_page_renders_with_valid_javascript_data(): void
    {
        $user = User::factory()->create(['name' => 'Jhon "Amperes" & Co']);
        AttendanceLocation::factory()->create([
            'name' => 'Sekolah',
            'address' => 'Jl. Sekolah No. 1',
            'latitude' => '-6.7006273',
            'longitude' => '108.5340457',
            'radius_meters' => 100,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get(route('teacher.presensi-gps'));

        $response->assertOk();
        $response->assertSee('const LOCATIONS = [{"id":"', false);
        $response->assertDontSee('const name = &quot;', false);
    }

    public function test_process_gps_accepts_realistic_accuracy_and_rejects_weak_signal(): void
    {
        $user = User::factory()->create(['role' => 'teacher']);
        $location = AttendanceLocation::factory()->create([
            'name' => 'Sekolah',
            'address' => 'Jl. Sekolah No. 1',
            'latitude' => '-6.7006273',
            'longitude' => '108.5340457',
            'radius_meters' => 100,
            'is_active' => true,
        ]);

        $base = [
            'latitude' => '-6.7006273',
            'longitude' => '108.5340457',
            'accuracy' => 220,
            'location_id' => $location->id,
        ];

        // Check-in with accuracy 220m (above the old 150m limit) is accepted.
        $this->actingAs($user)
            ->postJson(route('teacher.presensi-gps.process'), $base + ['type' => 'in'])
            ->assertOk()
            ->assertJson(['success' => true, 'type' => 'in']);

        // A very weak signal (500m) is still rejected.
        $this->actingAs($user)
            ->postJson(route('teacher.presensi-gps.process'), array_merge($base, ['accuracy' => 500, 'type' => 'out']))
            ->assertStatus(422)
            ->assertJson(['success' => false]);

        // Check-out with accuracy 220m succeeds.
        $this->actingAs($user)
            ->postJson(route('teacher.presensi-gps.process'), $base + ['type' => 'out'])
            ->assertOk()
            ->assertJson(['success' => true, 'type' => 'out']);

        $record = TeacherAttendance::where('teacher_user_id', $user->id)
            ->whereDate('date', today())
            ->first();

        $this->assertNotNull($record);
        $this->assertNotNull($record->check_in_time);
        $this->assertNotNull($record->check_out_time);
    }
}
