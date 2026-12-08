<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DisciplineModulesIndexPagesTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected AcademicPeriod $period;

    protected function setUp(): void
    {
        parent::setUp();

        $adminRole = Role::create(['name' => 'admin']);
        $this->admin = User::factory()->create([
            'role_id' => $adminRole->id,
            'role' => 'admin',
        ]);
        $this->period = AcademicPeriod::factory()->current()->create();
    }

    public function test_admin_can_view_violations_index(): void
    {
        $response = $this->actingAs($this->admin)->get(route('violations.index'));

        $response->assertStatus(200);
        $response->assertSee('Pelanggaran Siswa');
        $response->assertSee('Tambah Catatan');
        $response->assertDontSee('colspan="');
    }

    public function test_admin_can_view_violation_categories_index(): void
    {
        $response = $this->actingAs($this->admin)->get(route('violation-categories.index'));

        $response->assertStatus(200);
        $response->assertSee('Kategori Pelanggaran');
        $response->assertSee('Tambah Kategori');
        $response->assertDontSee('colspan="');
    }

    public function test_admin_can_view_sanctions_index(): void
    {
        $response = $this->actingAs($this->admin)->get(route('sanctions.index'));

        $response->assertStatus(200);
        $response->assertSee('Pembinaan Siswa');
        $response->assertSee('Tambah Pembinaan');
        $response->assertDontSee('colspan="');
    }

    public function test_admin_can_view_home_visits_index(): void
    {
        $response = $this->actingAs($this->admin)->get(route('home-visits.index'));

        $response->assertStatus(200);
        $response->assertSee('Kunjungan Rumah');
        $response->assertSee('Jadwalkan Kunjungan');
        $response->assertDontSee('colspan="');
    }

    public function test_admin_can_view_duty_schedules_index(): void
    {
        $response = $this->actingAs($this->admin)->get(route('duty-schedules.index'));

        $response->assertStatus(200);
        $response->assertSee('Piket Guru');
        $response->assertSee('Atur Jadwal Piket');
    }
}
