<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\Extracurricular;
use App\Models\Role;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExtracurricularRequestTest extends TestCase
{
    use RefreshDatabase;

    protected $academicPeriod;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminRole = Role::create(['name' => 'admin']);
        $this->admin = User::factory()->create(['role_id' => $this->adminRole->id, 'role' => 'admin']);
        $this->academicPeriod = AcademicPeriod::factory()->current()->create();
    }

    public function test_store_rejects_title_case_schedule_day()
    {
        $response = $this->actingAs($this->admin)->post(route('extracurriculars.store'), [
            'code' => 'EKS-001',
            'name' => 'Pramuka',
            'schedule_day' => 'Senin',
        ]);

        $response->assertSessionHasErrors('schedule_day');
        $this->assertDatabaseMissing('extracurriculars', ['name' => 'Pramuka']);
    }

    public function test_store_accepts_lowercase_schedule_day()
    {
        $response = $this->actingAs($this->admin)->post(route('extracurriculars.store'), [
            'code' => 'EKS-001',
            'name' => 'Pramuka',
            'schedule_day' => 'senin',
            'schedule_time' => '15:00',
            'location' => 'Lapangan',
            'quota' => 30,
            'is_active' => 1,
        ]);

        $response->assertRedirect(route('extracurriculars.index'));
        $this->assertDatabaseHas('extracurriculars', [
            'name' => 'Pramuka',
            'schedule_day' => 'senin',
            'academic_period_id' => $this->academicPeriod->id,
        ]);
    }

    public function test_store_persists_coach_teacher_id()
    {
        $teacher = Teacher::factory()->create();

        $response = $this->actingAs($this->admin)->post(route('extracurriculars.store'), [
            'code' => 'EKS-002',
            'name' => 'Basket',
            'coach_teacher_id' => $teacher->id,
        ]);

        $response->assertRedirect(route('extracurriculars.index'));
        $this->assertDatabaseHas('extracurriculars', [
            'name' => 'Basket',
            'coach_teacher_id' => $teacher->id,
        ]);
    }

    public function test_store_rejects_invalid_schedule_day()
    {
        $response = $this->actingAs($this->admin)->post(route('extracurriculars.store'), [
            'code' => 'EKS-003',
            'name' => 'Paduan Suara',
            'schedule_day' => 'senen',
        ]);

        $response->assertSessionHasErrors('schedule_day');
        $this->assertDatabaseMissing('extracurriculars', ['name' => 'Paduan Suara']);
    }

    public function test_store_creates_extracurricular_without_schedule_day()
    {
        $response = $this->actingAs($this->admin)->post(route('extracurriculars.store'), [
            'code' => 'EKS-004',
            'name' => 'Robotik',
        ]);

        $response->assertRedirect(route('extracurriculars.index'));
        $this->assertDatabaseHas('extracurriculars', [
            'name' => 'Robotik',
            'schedule_day' => null,
        ]);
    }

    public function test_update_accepts_lowercase_schedule_day()
    {
        $extracurricular = Extracurricular::create([
            'code' => 'EKS-005',
            'name' => 'Tari',
            'academic_period_id' => $this->academicPeriod->id,
        ]);

        $response = $this->actingAs($this->admin)->put(route('extracurriculars.update', $extracurricular), [
            'code' => 'EKS-005',
            'name' => 'Tari',
            'schedule_day' => 'sabtu',
        ]);

        $response->assertRedirect(route('extracurriculars.index'));
        $this->assertDatabaseHas('extracurriculars', [
            'id' => $extracurricular->id,
            'schedule_day' => 'sabtu',
        ]);
    }
}
