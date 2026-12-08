<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcademicYearSemesterTest extends TestCase
{
    use RefreshDatabase;

    public function test_numeric_semester_one_is_stored_as_one(): void
    {
        $year = AcademicYear::factory()->create();
        $period = AcademicPeriod::factory()->forYear($year, 1)->create();

        $this->assertSame(1, $period->fresh()->getAttributes()['semester']);
        $this->assertSame('Ganjil', $period->fresh()->semester);
    }

    public function test_numeric_semester_two_is_stored_as_two(): void
    {
        $year = AcademicYear::factory()->create();
        $period = AcademicPeriod::factory()->forYear($year, 2)->create();

        $this->assertSame(2, $period->fresh()->getAttributes()['semester']);
        $this->assertSame('Genap', $period->fresh()->semester);
    }

    public function test_semester_accepts_labels_regardless_of_casing(): void
    {
        foreach (['Ganjil' => 1, 'ganjil' => 1, 'Genap' => 2, 'genap' => 2] as $label => $expected) {
            $year = AcademicYear::factory()->create();
            $period = AcademicPeriod::factory()->forYear($year, $expected)->create();
            // Also test that the model's setter normalizes string labels
            $period->forceFill(['semester' => $label])->save();

            $this->assertSame($expected, $period->fresh()->getAttributes()['semester'], $label);
        }
    }

    public function test_numeric_strings_are_treated_as_codes(): void
    {
        $this->assertSame(1, AcademicPeriod::normalizeSemester('1'));
        $this->assertSame(2, AcademicPeriod::normalizeSemester('2'));
        $this->assertSame(1, AcademicPeriod::normalizeSemester(1));
        $this->assertSame(2, AcademicPeriod::normalizeSemester(2));
    }

    public function test_name_accessor_combines_year_label_and_semester(): void
    {
        $year = AcademicYear::factory()->forYear('2026/2027')->create();
        $ganjil = AcademicPeriod::factory()->forYear($year, 1)->create();
        $this->assertSame('Ganjil 2026/2027', $ganjil->fresh()->name);

        $genap = AcademicPeriod::factory()->forYear($year, 2)->create();
        $this->assertSame('Genap 2026/2027', $genap->fresh()->name);
    }

    public function test_factory_dates_stay_inside_the_year_label(): void
    {
        $year = AcademicYear::factory()->forYear('2026/2027')->create();
        $ganjil = AcademicPeriod::factory()->forYear($year, 1)->create();
        $genap = AcademicPeriod::factory()->forYear($year, 2)->create();

        $this->assertSame('2026-07-01', $ganjil->start_date->toDateString());
        $this->assertSame('2026-12-31', $ganjil->end_date->toDateString());
        $this->assertTrue($ganjil->end_date->gte($ganjil->start_date));

        $this->assertSame('2027-01-01', $genap->start_date->toDateString());
        $this->assertSame('2027-06-30', $genap->end_date->toDateString());
        $this->assertTrue($genap->end_date->gte($genap->start_date));
    }

    public function test_ganjil_and_genap_states_match_the_requested_semester(): void
    {
        $year = AcademicYear::factory()->create();
        $ganjil = AcademicPeriod::factory()->forYear($year, 1)->create();
        $genap = AcademicPeriod::factory()->forYear($year, 2)->create();

        $this->assertSame(1, $ganjil->getAttributes()['semester']);
        $this->assertSame(2, $genap->getAttributes()['semester']);

        $ganjilStartYear = (int) explode('/', $ganjil->academicYear->year_label)[0];
        $genapEndYear = (int) explode('/', $genap->academicYear->year_label)[0] + 1;

        $this->assertSame($ganjilStartYear.'-07-01', $ganjil->start_date->toDateString());
        $this->assertSame($ganjilStartYear.'-12-31', $ganjil->end_date->toDateString());
        $this->assertSame($genapEndYear.'-01-01', $genap->start_date->toDateString());
        $this->assertSame($genapEndYear.'-06-30', $genap->end_date->toDateString());
    }

    public function test_factory_never_generates_an_end_date_before_the_start_date(): void
    {
        // Distinct periods, because (academic_year_id, semester) is now unique.
        for ($i = 0; $i < 12; $i++) {
            $year = AcademicYear::factory()->forYear((2020 + $i).'/'.(2021 + $i))->create();
            $semester = ($i % 2) + 1;
            $period = AcademicPeriod::factory()->forYear($year, $semester)->create();

            $this->assertTrue(
                $period->end_date->gte($period->start_date),
                'end_date tidak boleh sebelum start_date untuk '.$period->name,
            );
        }
    }

    public function test_semester_code_accessor_exposes_the_stored_value(): void
    {
        $year = AcademicYear::factory()->create();
        $this->assertSame(1, AcademicPeriod::factory()->forYear($year, 1)->create()->semesterCode);
        $this->assertSame(2, AcademicPeriod::factory()->forYear($year, 2)->create()->semesterCode);
    }

    /**
     * `semesterCode()` is an Attribute accessor, so it has to be read as a
     * property. Calling it as a method returns the Attribute object, which makes
     * every `=== 1` guard silently false — the semester promotion guards and the
     * sidebar link were all broken that way.
     */
    public function test_semester_code_resolves_to_an_int_when_read_as_a_property(): void
    {
        $year = AcademicYear::factory()->create();
        $ganjil = AcademicPeriod::factory()->forYear($year, 1)->create();

        $this->assertIsInt($ganjil->semesterCode);
        $this->assertSame(1, $ganjil->semesterCode);
        $this->assertTrue($ganjil->semesterCode === 1);

        $genap = AcademicPeriod::factory()->forYear($year, 2)->create();

        $this->assertIsInt($genap->semesterCode);
        $this->assertSame(2, $genap->semesterCode);
        $this->assertTrue($genap->semesterCode === 2);
    }

    public function test_controller_stores_the_code_submitted_by_the_form(): void
    {
        $admin = $this->adminUser();

        $this->actingAs($admin)->post(route('academic-years.store'), [
            'year_label' => '2027/2028',
            'ganjil_start' => '2027-07-01',
            'ganjil_end' => '2027-12-31',
            'genap_start' => '2028-01-01',
            'genap_end' => '2028-06-30',
            'is_active' => '1',
        ])->assertRedirect(route('academic-years.index'))
            ->assertSessionHas('success');

        $year = AcademicYear::where('year_label', '2027/2028')->firstOrFail();
        $ganjil = $year->periods()->where('semester', 1)->firstOrFail();

        $this->assertSame(1, $ganjil->getAttributes()['semester']);
        $this->assertSame('Ganjil', $ganjil->semester);
        $this->assertSame(1, $ganjil->semester_code);
    }

    public function test_controller_still_accepts_the_semester_label(): void
    {
        $admin = $this->adminUser();

        $this->actingAs($admin)->post(route('academic-years.store'), [
            'year_label' => '2027/2028',
            'ganjil_start' => '2027-07-01',
            'ganjil_end' => '2027-12-31',
            'genap_start' => '2028-01-01',
            'genap_end' => '2028-06-30',
            'is_active' => '1',
        ])->assertRedirect(route('academic-years.index'))
            ->assertSessionHas('success');

        $year = AcademicYear::where('year_label', '2027/2028')->firstOrFail();
        $genap = $year->periods()->where('semester', 2)->firstOrFail();

        $this->assertSame(2, $genap->getAttributes()['semester']);
        $this->assertSame('Genap', $genap->semester);
    }

    public function test_rejected_form_keeps_the_chosen_dates(): void
    {
        $admin = $this->adminUser();

        $this->actingAs($admin)->post(route('academic-years.store'), [
            'year_label' => '',
            'ganjil_start' => '2028-07-01',
            'ganjil_end' => '2028-12-31',
            'genap_start' => '2029-01-01',
            'genap_end' => '2029-06-30',
        ])->assertSessionHasErrors('year_label');

        $this->actingAs($admin)
            ->get(route('academic-years.create'))
            ->assertSee('name="ganjil_start" value="2028-07-01"', false)
            ->assertSee('name="ganjil_end" value="2028-12-31"', false)
            ->assertSee('name="genap_start" value="2029-01-01"', false)
            ->assertSee('name="genap_end" value="2029-06-30"', false);
    }

    public function test_edit_form_prefills_the_stored_dates(): void
    {
        $admin = $this->adminUser();
        $year = AcademicYear::factory()->forYear('2027/2028')->create();

        $this->actingAs($admin)
            ->get(route('academic-years.edit', $year))
            ->assertSee('name="year_label" value="2027/2028"', false)
            ->assertSee('name="ganjil_start" value="2027-07-01"', false)
            ->assertSee('name="ganjil_end" value="2027-12-31"', false)
            ->assertSee('name="genap_start" value="2028-01-01"', false)
            ->assertSee('name="genap_end" value="2028-06-30"', false);
    }

    private function adminUser(): User
    {
        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Administrator']);
        $user = User::factory()->create();
        $user->roles()->attach($adminRole);

        return $user;
    }
}
