<?php

namespace Tests\Feature;

use App\Models\Holiday;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Tests\TestCase;

class HolidayCrudTest extends TestCase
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

    public function test_admin_can_view_holidays_index(): void
    {
        $holiday = Holiday::factory()->create();

        $response = $this->actingAs($this->adminUser())->get(route('holidays.index'));

        $response->assertOk();
        $response->assertViewHas('holidays');
        $response->assertSee($holiday->name);
    }

    public function test_admin_can_create_holiday(): void
    {
        $response = $this->actingAs($this->adminUser())->post(route('holidays.store'), [
            'name' => 'Libur karena Tahun Baru',
            'date' => '2027-01-01',
            'description' => 'Tahun baru nasional',
        ]);

        $response->assertRedirect(route('holidays.index'));
        $this->assertDatabaseHas('holidays', [
            'name' => 'Libur karena Tahun Baru',
            'date' => Carbon::parse('2027-01-01'),
        ]);
    }

    public function test_admin_can_create_multi_day_holiday(): void
    {
        $response = $this->actingAs($this->adminUser())->post(route('holidays.store'), [
            'name' => 'Libur karena Hari Raya',
            'date' => '2027-03-01',
            'end_date' => '2027-03-03',
        ]);

        $response->assertRedirect(route('holidays.index'));
        $this->assertDatabaseHas('holidays', [
            'name' => 'Libur karena Hari Raya',
            'end_date' => Carbon::parse('2027-03-03'),
        ]);
    }

    public function test_admin_can_update_holiday(): void
    {
        $holiday = Holiday::factory()->create();

        $response = $this->actingAs($this->adminUser())->put(route('holidays.update', $holiday), [
            'name' => 'Libur karena Cuti Bersama',
            'date' => '2027-05-01',
            'description' => 'Cuti bersama pemerintah',
        ]);

        $response->assertRedirect(route('holidays.index'));
        $this->assertDatabaseHas('holidays', [
            'id' => $holiday->id,
            'name' => 'Libur karena Cuti Bersama',
            'date' => Carbon::parse('2027-05-01'),
        ]);
    }

    public function test_admin_can_delete_holiday(): void
    {
        $holiday = Holiday::factory()->create();

        $response = $this->actingAs($this->adminUser())->delete(route('holidays.destroy', $holiday));

        $response->assertRedirect(route('holidays.index'));
        $this->assertDatabaseMissing('holidays', ['id' => $holiday->id]);
    }

    public function test_holiday_validation_rejects_end_date_before_start_date(): void
    {
        $response = $this->actingAs($this->adminUser())->post(route('holidays.store'), [
            'name' => 'Libur Invalid',
            'date' => '2027-05-10',
            'end_date' => '2027-05-01',
        ]);

        $response->assertSessionHasErrors('end_date');
        $this->assertDatabaseCount('holidays', 0);
    }

    public function test_non_admin_cannot_access_holidays(): void
    {
        $user = User::factory()->create(['role' => 'teacher']);

        $response = $this->actingAs($user)->get(route('holidays.index'));

        $response->assertForbidden();
    }

    public function test_holidays_index_supports_ajax_search(): void
    {
        $holiday = Holiday::factory()->create([
            'name' => 'Libur karena Hari Kemerdekaan',
        ]);

        Holiday::factory()->create([
            'name' => 'Libur karena Tahun Baru',
        ]);

        $response = $this->actingAs($this->adminUser())
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->get(route('holidays.index', ['search' => 'Kemerdekaan']));

        $response->assertOk();
        $response->assertSee('Libur karena Hari Kemerdekaan');
        $response->assertDontSee('Libur karena Tahun Baru');
    }
}
