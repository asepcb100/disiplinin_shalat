<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\ElectionPeriod;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ElectionPeriodTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminRole = Role::create(['name' => 'admin']);
        $this->admin = User::factory()->create(['role_id' => $this->adminRole->id, 'role' => 'admin']);
    }

    public function test_admin_can_view_election_periods_index_page()
    {
        $period = ElectionPeriod::factory()->create(['created_by' => $this->admin->id]);

        $response = $this->actingAs($this->admin)->get(route('election-periods.index'));

        $response->assertStatus(200);
        $response->assertSee('E-Vote OSIS');
        $response->assertSee($period->title);
    }

    public function test_admin_can_view_create_page()
    {
        $response = $this->actingAs($this->admin)->get(route('election-periods.create'));

        $response->assertStatus(200);
        $response->assertSee('Tambah Periode Pemilihan');
    }

    public function test_admin_can_store_election_period()
    {
        $academicYear = AcademicYear::factory()->create();

        $this->actingAs($this->admin)->post(route('election-periods.store'), [
            'academic_year_id' => $academicYear->id,
            'title' => 'Pemilihan OSIS 2027',
            'description' => 'Deskripsi',
            'start_datetime' => '2027-01-10 08:00',
            'end_datetime' => '2027-01-10 14:00',
            'status' => 'scheduled',
            'is_active' => '1',
        ])->assertRedirect(route('election-periods.index'));

        $this->assertDatabaseHas('election_periods', [
            'title' => 'Pemilihan OSIS 2027',
            'status' => 'scheduled',
            'is_active' => 1,
        ]);

        $created = ElectionPeriod::where('title', 'Pemilihan OSIS 2027')->first();
        $this->assertNotNull($created->academic_period_id);
        $this->assertEquals($academicYear->id, $created->academicYear->id);
    }

    public function test_validation_rejects_end_before_start()
    {
        $this->actingAs($this->admin)->post(route('election-periods.store'), [
            'title' => 'Pemilihan OSIS 2027',
            'start_datetime' => '2027-01-10 14:00',
            'end_datetime' => '2027-01-10 08:00',
            'status' => 'scheduled',
        ])->assertSessionHasErrors('end_datetime');
    }

    public function test_admin_can_view_election_periods_index_page_with_and_without_academic_year()
    {
        $year = AcademicYear::factory()->create();
        $academicPeriod = AcademicPeriod::create([
            'academic_year_id' => $year->id,
            'semester' => 1,
            'start_date' => $year->start_date,
            'end_date' => $year->end_date,
            'is_current' => true,
        ]);

        $periodWithYear = ElectionPeriod::factory()->create([
            'academic_period_id' => $academicPeriod->id,
            'created_by' => $this->admin->id,
            'title' => 'Pemilihan dengan TA',
        ]);

        $periodWithoutYear = ElectionPeriod::factory()->create([
            'academic_period_id' => null,
            'created_by' => $this->admin->id,
            'title' => 'Pemilihan tanpa TA',
        ]);

        $response = $this->actingAs($this->admin)->get(route('election-periods.index'));

        $response->assertStatus(200);
        $response->assertSee('Pemilihan dengan TA');
        $response->assertSee('Pemilihan tanpa TA');
        $response->assertSee('TA '.$year->name);
    }

    public function test_admin_can_update_election_period()
    {
        $period = ElectionPeriod::factory()->create(['created_by' => $this->admin->id]);
        $newYear = AcademicYear::factory()->create();

        $this->actingAs($this->admin)->put(route('election-periods.update', $period), [
            'academic_year_id' => $newYear->id,
            'title' => 'Pemilihan OSIS Diperbarui',
            'start_datetime' => $period->start_datetime->format('Y-m-d H:i'),
            'end_datetime' => $period->end_datetime->format('Y-m-d H:i'),
            'status' => 'closed',
        ])->assertRedirect(route('election-periods.index'));

        $this->assertDatabaseHas('election_periods', [
            'id' => $period->id,
            'title' => 'Pemilihan OSIS Diperbarui',
            'status' => 'closed',
        ]);

        $period->refresh();
        $this->assertEquals($newYear->id, $period->academicYear?->id);
    }

    public function test_admin_can_delete_election_period()
    {
        $period = ElectionPeriod::factory()->create(['created_by' => $this->admin->id]);

        $this->actingAs($this->admin)->delete(route('election-periods.destroy', $period))
            ->assertRedirect(route('election-periods.index'));

        $this->assertDatabaseMissing('election_periods', ['id' => $period->id]);
    }

    public function test_non_admin_cannot_access_election_periods()
    {
        $teacher = User::factory()->create(['role' => 'teacher']);

        $this->actingAs($teacher)->get(route('election-periods.index'))
            ->assertStatus(403);
    }
}
