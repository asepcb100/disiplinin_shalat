<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

class AcademicYearActivationTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Administrator']);
        $user = User::factory()->create();
        $user->roles()->attach($adminRole);

        return $user;
    }

    public function test_creating_an_active_year_deactivates_the_previous_one(): void
    {
        $admin = $this->adminUser();
        $year1 = AcademicYear::factory()->forYear('2025/2026')->create(['is_active' => true]);
        AcademicPeriod::factory()->forYear($year1, 1)->create(['is_current' => true]);
        AcademicPeriod::factory()->forYear($year1, 2)->create();

        $this->actingAs($admin)->post(route('academic-years.store'), [
            'year_label' => '2026/2027',
            'ganjil_start' => '2026-07-01',
            'ganjil_end' => '2026-12-31',
            'genap_start' => '2027-01-01',
            'genap_end' => '2027-06-30',
            'is_active' => '1',
        ])->assertRedirect(route('academic-years.index'));

        $this->assertFalse($year1->fresh()->is_active);
        $this->assertSame(1, AcademicYear::where('is_active', true)->count());
        $this->assertSame('2026/2027', AcademicYear::where('is_active', true)->first()->year_label);
    }

    public function test_creating_an_inactive_year_leaves_the_active_one_untouched(): void
    {
        $admin = $this->adminUser();
        $year1 = AcademicYear::factory()->forYear('2025/2026')->create(['is_active' => true]);
        AcademicPeriod::factory()->forYear($year1, 1)->create(['is_current' => true]);
        AcademicPeriod::factory()->forYear($year1, 2)->create();

        $this->actingAs($admin)->post(route('academic-years.store'), [
            'year_label' => '2026/2027',
            'ganjil_start' => '2026-07-01',
            'ganjil_end' => '2026-12-31',
            'genap_start' => '2027-01-01',
            'genap_end' => '2027-06-30',
        ])->assertRedirect(route('academic-years.index'));

        $this->assertTrue($year1->fresh()->is_active);
        $this->assertSame(1, AcademicYear::where('is_active', true)->count());
    }

    public function test_activating_a_year_deactivates_every_other_year(): void
    {
        $admin = $this->adminUser();
        $year1 = AcademicYear::factory()->forYear('2025/2026')->create(['is_active' => false]);
        $targetPeriod = AcademicPeriod::factory()->forYear($year1, 2)->create(['is_current' => false]);

        $year2 = AcademicYear::factory()->forYear('2024/2025')->create(['is_active' => true]);
        AcademicPeriod::factory()->forYear($year2, 1)->create(['is_current' => true]);
        AcademicPeriod::factory()->forYear($year2, 2)->create();

        $year3 = AcademicYear::factory()->forYear('2023/2024')->create(['is_active' => true]);
        AcademicPeriod::factory()->forYear($year3, 1)->create(['is_current' => true]);
        AcademicPeriod::factory()->forYear($year3, 2)->create();

        $this->actingAs($admin)->put(route('academic-years.update', $year1), [
            'year_label' => $year1->year_label,
            'ganjil_start' => $year1->ganjil_start->toDateString(),
            'ganjil_end' => $year1->ganjil_end->toDateString(),
            'genap_start' => $year1->genap_start->toDateString(),
            'genap_end' => $year1->genap_end->toDateString(),
            'is_active' => '1',
        ])->assertRedirect(route('academic-years.index'));

        $this->assertTrue($year1->fresh()->is_active);
        $this->assertFalse($year2->fresh()->is_active);
        $this->assertFalse($year3->fresh()->is_active);
        $this->assertSame(1, AcademicYear::where('is_active', true)->count());
    }

    public function test_deactivating_a_year_is_persisted(): void
    {
        $admin = $this->adminUser();
        $year = AcademicYear::factory()->forYear('2025/2026')->create(['is_active' => true]);
        AcademicPeriod::factory()->forYear($year, 1)->create(['is_current' => true]);
        AcademicPeriod::factory()->forYear($year, 2)->create();

        $this->actingAs($admin)->put(route('academic-years.update', $year), [
            'year_label' => $year->year_label,
            'ganjil_start' => $year->ganjil_start->toDateString(),
            'ganjil_end' => $year->ganjil_end->toDateString(),
            'genap_start' => $year->genap_start->toDateString(),
            'genap_end' => $year->genap_end->toDateString(),
        ])->assertRedirect(route('academic-years.index'));

        $this->assertFalse($year->fresh()->is_active);
        $this->assertSame(0, AcademicYear::where('is_active', true)->count());
    }

    public function test_failed_activation_rolls_back_and_keeps_the_previous_year_active(): void
    {
        $admin = $this->adminUser();
        $original = AcademicYear::factory()->forYear('2025/2026')->create(['is_active' => true]);
        AcademicPeriod::factory()->forYear($original, 1)->create(['is_current' => true]);
        AcademicPeriod::factory()->forYear($original, 2)->create();

        $before = AcademicYear::count();

        // Force a write failure after the deactivation statement has run.
        DB::listen(function ($query): void {
            if (str_contains($query->sql, 'insert into "academic_years"')) {
                throw new RuntimeException('simulated insert failure');
            }
        });

        $response = $this->actingAs($admin)->post(route('academic-years.store'), [
            'year_label' => '2026/2027',
            'ganjil_start' => '2026-07-01',
            'ganjil_end' => '2026-12-31',
            'genap_start' => '2027-01-01',
            'genap_end' => '2027-06-30',
            'is_active' => '1',
        ]);

        $response->assertServerError();

        $this->assertSame($before, AcademicYear::count(), 'Tidak boleh ada tahun pelajaran yang tersimpan');
        $this->assertTrue($original->fresh()->is_active, 'Tahun pelajaran aktif sebelumnya harus tetap aktif');
        $this->assertSame(1, AcademicYear::where('is_active', true)->count());
    }

    public function test_creating_a_year_creates_both_semesters(): void
    {
        $admin = $this->adminUser();

        $this->actingAs($admin)->post(route('academic-years.store'), [
            'year_label' => '2099/2100',
            'ganjil_start' => '2099-07-01',
            'ganjil_end' => '2099-12-31',
            'genap_start' => '2100-01-01',
            'genap_end' => '2100-06-30',
        ])->assertRedirect(route('academic-years.index'))
            ->assertSessionMissing('errors');

        $year = AcademicYear::where('year_label', '2099/2100')->firstOrFail();
        $this->assertSame(2, AcademicPeriod::where('academic_year_id', $year->id)->count());
        $this->assertSame(1, AcademicPeriod::where('academic_year_id', $year->id)->where('semester', 1)->count());
        $this->assertSame(1, AcademicPeriod::where('academic_year_id', $year->id)->where('semester', 2)->count());
    }

    public function test_controller_rejects_duplicate_year_label(): void
    {
        $admin = $this->adminUser();
        AcademicYear::factory()->forYear('2099/2100')->create();

        $this->actingAs($admin)->post(route('academic-years.store'), [
            'year_label' => '2099/2100',
            'ganjil_start' => '2099-07-01',
            'ganjil_end' => '2099-12-31',
            'genap_start' => '2100-01-01',
            'genap_end' => '2100-06-30',
        ])->assertSessionHasErrors('year_label');

        $this->assertSame(1, AcademicYear::where('year_label', '2099/2100')->count());
    }

    public function test_controller_allows_updating_a_period_without_changing_it(): void
    {
        $admin = $this->adminUser();
        $year = AcademicYear::factory()->forYear('2099/2100')->create();

        $response = $this->actingAs($admin)->put(route('academic-years.update', $year), [
            'year_label' => '2099/2100',
            'ganjil_start' => '2099-07-05',
            'ganjil_end' => '2099-12-20',
            'genap_start' => '2100-01-01',
            'genap_end' => '2100-06-30',
        ]);

        $response->assertRedirect(route('academic-years.index'));
        $response->assertSessionMissing('errors');

        $this->assertSame('2099-07-05', $year->fresh()->ganjil_start->toDateString());
    }

    public function test_ganjil_and_genap_of_the_same_year_can_both_exist(): void
    {
        $year = AcademicYear::factory()->forYear('2099/2100')->create();
        $ganjil = AcademicPeriod::factory()->forYear($year, 1)->create();
        $genap = AcademicPeriod::factory()->forYear($year, 2)->create(['is_current' => true]);

        $this->assertSame(2, AcademicPeriod::where('academic_year_id', $year->id)->count());
        $this->assertTrue($genap->fresh()->is_current);
        $this->assertFalse($ganjil->fresh()->is_current);
    }

    public function test_is_active_zero_does_not_activate_the_year(): void
    {
        $admin = $this->adminUser();
        $original = AcademicYear::factory()->forYear('2025/2026')->create(['is_active' => true]);
        AcademicPeriod::factory()->forYear($original, 1)->create(['is_current' => true]);
        AcademicPeriod::factory()->forYear($original, 2)->create();

        // A crafted payload: the key is present but explicitly false.
        $this->actingAs($admin)->post(route('academic-years.store'), [
            'year_label' => '2026/2027',
            'ganjil_start' => '2026-07-01',
            'ganjil_end' => '2026-12-31',
            'genap_start' => '2027-01-01',
            'genap_end' => '2027-06-30',
            'is_active' => '0',
        ])->assertRedirect(route('academic-years.index'));

        $this->assertTrue($original->fresh()->is_active, 'is_active=0 tidak boleh mengaktifkan tahun baru');
        $this->assertSame(1, AcademicYear::where('is_active', true)->count());
        $this->assertFalse(AcademicYear::where('year_label', '2026/2027')->firstOrFail()->is_active);
    }
}
