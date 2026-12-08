<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AcademicYearViewsTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin'], ['display_name' => 'Administrator']);
        $user = User::factory()->create();
        $user->roles()->attach($adminRole);

        return $user;
    }

    /**
     * @return array{0: AcademicYear, 1: AcademicPeriod, 2: AcademicPeriod}
     */
    private function schoolYear(string $label = '2026/2027', ?int $currentSemester = 1): array
    {
        $year = AcademicYear::factory()->forYear($label)->create();

        $ganjil = AcademicPeriod::factory()->forYear($year, 1)->create();
        $genap = AcademicPeriod::factory()->forYear($year, 2)->create();

        if ($currentSemester !== null) {
            $ganjil->forceFill(['is_current' => $currentSemester === 1])->save();
            $genap->forceFill(['is_current' => $currentSemester === 2])->save();
        }

        return [$year, $ganjil, $genap];
    }

    public function test_the_year_table_no_longer_carries_a_semester_column(): void
    {
        $this->assertFalse(Schema::hasColumn('academic_years', 'semester'));
    }

    public function test_index_shows_both_semesters_of_every_year(): void
    {
        Carbon::setTestNow('2026-08-10 08:00:00');

        [, $ganjil, $genap] = $this->schoolYear();

        $this->actingAs($this->adminUser())
            ->get(route('academic-years.index'))
            ->assertOk()
            ->assertSee('Ganjil 2026/2027')
            ->assertSee('Genap 2026/2027')
            ->assertSee('Aktif: Ganjil 2026/2027');

        $this->actingAs($this->adminUser())
            ->get(route('academic-years.index'))
            ->assertSee(route('academic-years.promotion.index', $ganjil), false);

        $this->actingAs($this->adminUser())
            ->get(route('academic-years.index'))
            ->assertDontSee(route('academic-years.promotion.index', $genap), false);
    }

    public function test_index_marks_the_running_semester_with_a_badge(): void
    {
        [, , $genap] = $this->schoolYear(currentSemester: 2);

        $this->actingAs($this->adminUser())
            ->get(route('academic-years.index'))
            ->assertOk()
            ->assertSee('Aktif: Genap 2026/2027')
            ->assertSee(route('academic-years.promotion.index', $genap), false)
            ->assertDontSee(route('academic-years.promotion.index', $genap->academicYear->ganjil()->first()), false);
    }

    public function test_index_renders_without_any_running_semester(): void
    {
        $this->schoolYear(currentSemester: null);

        $this->actingAs($this->adminUser())
            ->get(route('academic-years.index'))
            ->assertOk()
            ->assertDontSee('Aktif: ');
    }

    public function test_index_no_longer_offers_a_semester_filter(): void
    {
        $this->schoolYear();

        $response = $this->actingAs($this->adminUser())
            ->get(route('academic-years.index'))
            ->assertOk();

        $response->assertDontSee('Semua Semester');
        $response->assertDontSee('searchParams.append(&#039;semester&#039;', false);
        $this->assertStringNotContainsString("searchParams.append('semester'", $response->getContent());
    }

    public function test_index_search_filters_on_the_year_label(): void
    {
        $this->schoolYear('2026/2027');
        $this->schoolYear('2020/2021');

        $this->actingAs($this->adminUser())
            ->get(route('academic-years.index', ['search' => '2026']))
            ->assertOk()
            ->assertSee('2026/2027')
            ->assertDontSee('2020/2021');
    }

    public function test_index_wires_up_the_search_script_without_a_semester_parameter(): void
    {
        $this->schoolYear();

        $content = (string) $this->actingAs($this->adminUser())
            ->get(route('academic-years.index'))
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('function academicYearSearch()', $content);
        $this->assertStringContainsString('academic-year-list-container', $content);
        $this->assertStringContainsString("url.searchParams.append('search', this.search)", $content);
        $this->assertStringNotContainsString("url.searchParams.append('semester'", $content);
    }

    public function test_index_links_each_semester_to_its_own_clone_form(): void
    {
        [, $ganjil, $genap] = $this->schoolYear();

        $response = $this->actingAs($this->adminUser())
            ->get(route('academic-years.index'))
            ->assertOk();

        $response->assertSee(route('academic-years.clone', $ganjil), false);
        $response->assertSee(route('academic-years.clone', $genap), false);
    }

    public function test_create_form_prefills_the_previous_school_year_before_july(): void
    {
        Carbon::setTestNow('2026-03-15 08:00:00');

        $this->actingAs($this->adminUser())
            ->get(route('academic-years.create'))
            ->assertOk()
            ->assertSee('name="year_label" value="2025/2026"', false)
            ->assertSee('name="ganjil_start" value="2025-07-01"', false)
            ->assertSee('name="ganjil_end" value="2025-12-31"', false)
            ->assertSee('name="genap_start" value="2026-01-01"', false)
            ->assertSee('name="genap_end" value="2026-06-30"', false);
    }

    public function test_create_form_prefills_the_running_school_year_after_july(): void
    {
        Carbon::setTestNow('2026-08-10 08:00:00');

        $this->actingAs($this->adminUser())
            ->get(route('academic-years.create'))
            ->assertOk()
            ->assertSee('name="year_label" value="2026/2027"', false)
            ->assertSee('name="ganjil_start" value="2026-07-01"', false)
            ->assertSee('name="genap_end" value="2027-06-30"', false);
    }

    public function test_create_form_has_no_semester_input(): void
    {
        $response = $this->actingAs($this->adminUser())
            ->get(route('academic-years.create'))
            ->assertOk();

        $response->assertDontSee('name="semester"', false);
    }

    public function test_edit_form_prefills_the_four_dates_from_the_year(): void
    {
        [$year] = $this->schoolYear('2026/2027');

        $this->actingAs($this->adminUser())
            ->get(route('academic-years.edit', $year))
            ->assertOk()
            ->assertSee('name="year_label" value="2026/2027"', false)
            ->assertSee('name="ganjil_start" value="2026-07-01"', false)
            ->assertSee('name="ganjil_end" value="2026-12-31"', false)
            ->assertSee('name="genap_start" value="2027-01-01"', false)
            ->assertSee('name="genap_end" value="2027-06-30"', false)
            ->assertDontSee('name="semester"', false);
    }

    public function test_a_rejected_form_keeps_the_submitted_dates(): void
    {
        $admin = $this->adminUser();

        $this->actingAs($admin)
            ->post(route('academic-years.store'), [
                'year_label' => '',
                'ganjil_start' => '2030-07-01',
                'ganjil_end' => '2030-12-15',
                'genap_start' => '2031-01-02',
                'genap_end' => '2031-06-30',
            ])
            ->assertSessionHasErrors('year_label');

        $this->actingAs($admin)
            ->get(route('academic-years.create'))
            ->assertSee('name="ganjil_start" value="2030-07-01"', false)
            ->assertSee('name="ganjil_end" value="2030-12-15"', false)
            ->assertSee('name="genap_start" value="2031-01-02"', false)
            ->assertSee('name="genap_end" value="2031-06-30"', false);
    }

    public function test_the_submitted_dates_create_both_semesters(): void
    {
        $this->actingAs($this->adminUser())
            ->post(route('academic-years.store'), [
                'year_label' => '2030/2031',
                'ganjil_start' => '2030-07-01',
                'ganjil_end' => '2030-12-31',
                'genap_start' => '2031-01-01',
                'genap_end' => '2031-06-30',
                'is_active' => '1',
            ])
            ->assertRedirect(route('academic-years.index'))
            ->assertSessionHas('success');

        $year = AcademicYear::where('year_label', '2030/2031')->firstOrFail();

        $ganjil = $year->periods()->where('semester', 1)->firstOrFail();
        $genap = $year->periods()->where('semester', 2)->firstOrFail();

        $this->assertSame('2030-07-01', $ganjil->start_date->toDateString());
        $this->assertSame('2030-12-31', $ganjil->end_date->toDateString());
        $this->assertSame('2031-01-01', $genap->start_date->toDateString());
        $this->assertSame('2031-06-30', $genap->end_date->toDateString());
        $this->assertTrue($ganjil->is_current, 'Tahun aktif harus mengaktifkan semester Ganjil.');
    }

    public function test_clone_form_asks_for_a_source_semester(): void
    {
        [, $targetGanjil, $targetGenap] = $this->schoolYear('2026/2027');
        [, , $sourceGenap] = $this->schoolYear('2020/2021');
        ClassRoom::factory()->for($sourceGenap, 'academicPeriod')->create();

        $this->actingAs($this->adminUser())
            ->get(route('academic-years.clone', $targetGenap))
            ->assertOk()
            ->assertSee('Tujuan: Genap 2026/2027')
            ->assertSee(route('academic-years.clone.store', $targetGenap), false)
            ->assertSee('name="source_period_id"', false)
            ->assertSee('value="'.$sourceGenap->id.'"', false)
            ->assertSee('Genap 2020/2021 (1 kelas)')
            ->assertDontSee('name="source_academic_year_id"', false)
            ->assertDontSee('value="'.$targetGenap->id.'"', false);
    }

    public function test_clone_form_reports_when_there_is_no_other_semester(): void
    {
        $lonelyYear = AcademicYear::factory()->forYear('2026/2027')->create();
        $lonely = AcademicPeriod::factory()->forYear($lonelyYear, 2)->create();

        $this->actingAs($this->adminUser())
            ->get(route('academic-years.clone', $lonely))
            ->assertOk()
            ->assertSee('Belum ada semester lain sebagai sumber.');
    }

    public function test_show_page_lists_both_semesters_with_their_class_counts(): void
    {
        [$year, $ganjil, $genap] = $this->schoolYear(currentSemester: 2);
        ClassRoom::factory()->for($ganjil, 'academicPeriod')->count(2)->create();
        ClassRoom::factory()->for($genap, 'academicPeriod')->create();

        $response = $this->actingAs($this->adminUser())
            ->get(route('academic-years.show', $year))
            ->assertOk()
            ->assertSee('Ganjil 2026/2027')
            ->assertSee('Genap 2026/2027')
            ->assertSee('2 kelas')
            ->assertSee('1 kelas')
            ->assertSee('Sedang Berjalan')
            ->assertSee('Buka Tahun Baru')
            ->assertSee(route('academic-years.promotion.index', $genap), false)
            ->assertDontSee(route('academic-years.promotion.index', $ganjil), false);
    }

    public function test_show_page_escapes_the_year_label(): void
    {
        [$year] = $this->schoolYear('2026/2027');
        $year->update(['year_label' => '<script>alert(1)</script>']);

        $this->actingAs($this->adminUser())
            ->get(route('academic-years.show', $year))
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_the_academic_year_pages_require_an_admin(): void
    {
        [, $period] = $this->schoolYear();

        $this->get(route('academic-years.index'))->assertRedirect(route('login'));
        $this->get(route('academic-years.create'))->assertRedirect(route('login'));
        $this->get(route('academic-years.clone', $period))->assertRedirect(route('login'));
    }
}
