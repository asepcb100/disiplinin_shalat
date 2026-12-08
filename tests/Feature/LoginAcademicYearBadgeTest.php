<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginAcademicYearBadgeTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin'], ['display_name' => 'Administrator']);
        $user = User::factory()->create();
        $user->roles()->attach($adminRole);

        return $user;
    }

    public function test_staff_login_shows_the_active_year(): void
    {
        $year = AcademicYear::factory()->forYear('2026/2027')->create(['is_active' => true]);
        $period = AcademicPeriod::factory()->forYear($year, 1)->create([
            'start_date' => '2026-07-13',
            'end_date' => '2026-12-18',
            'is_current' => true,
        ]);
        AcademicPeriod::factory()->forYear($year, 2)->create();

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Tahun Pelajaran Aktif')
            ->assertSee('2026/2027 &mdash; Semester Ganjil', false)
            ->assertSee('13 Jul 2026 &ndash; 18 Dec 2026', false);
    }

    public function test_student_login_shows_the_active_year(): void
    {
        $year = AcademicYear::factory()->forYear('2026/2027')->create(['is_active' => true]);
        $period = AcademicPeriod::factory()->forYear($year, 2)->create([
            'start_date' => '2027-01-05',
            'end_date' => '2027-06-25',
            'is_current' => true,
        ]);
        AcademicPeriod::factory()->forYear($year, 1)->create();

        $this->get(route('login.student'))
            ->assertOk()
            ->assertSee('Tahun Pelajaran Aktif')
            ->assertSee('2026/2027 &mdash; Semester Genap', false)
            ->assertSee('05 Jan 2027 &ndash; 25 Jun 2027', false);
    }

    public function test_login_warns_when_no_year_is_active(): void
    {
        $year = AcademicYear::factory()->forYear('2026/2027')->create(['is_active' => false]);
        AcademicPeriod::factory()->forYear($year, 1)->create(['is_current' => false]);
        AcademicPeriod::factory()->forYear($year, 2)->create(['is_current' => false]);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Tahun Pelajaran Aktif')
            ->assertSee('Belum Diaktifkan')
            ->assertDontSee('Semester Ganjil');
    }

    public function test_student_login_warns_when_no_year_is_active(): void
    {
        $this->get(route('login.student'))
            ->assertOk()
            ->assertSee('Belum Diaktifkan');
    }

    public function test_badge_picks_the_active_year_not_the_newest_one(): void
    {
        $year1 = AcademicYear::factory()->forYear('2027/2028')->create(['is_active' => false]);
        AcademicPeriod::factory()->forYear($year1, 1)->create(['is_current' => false]);
        AcademicPeriod::factory()->forYear($year1, 2)->create(['is_current' => false]);

        $year2 = AcademicYear::factory()->forYear('2026/2027')->create(['is_active' => true]);
        AcademicPeriod::factory()->forYear($year2, 1)->create(['is_current' => true]);
        AcademicPeriod::factory()->forYear($year2, 2)->create(['is_current' => false]);

        $this->get(route('login'))
            ->assertSee('2026/2027 &mdash; Semester Ganjil', false)
            ->assertDontSee('2027/2028', false);
    }

    public function test_guests_still_see_the_badge(): void
    {
        $year = AcademicYear::factory()->forYear('2026/2027')->create(['is_active' => true]);
        AcademicPeriod::factory()->forYear($year, 1)->create(['is_current' => true]);
        AcademicPeriod::factory()->forYear($year, 2)->create(['is_current' => false]);

        $this->assertGuest();

        $this->get(route('login'))->assertOk()->assertSee('Tahun Pelajaran Aktif');
    }
}
