<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherNipFillableTest extends TestCase
{
    use RefreshDatabase;

    public function test_nip_is_mass_assignable_on_create(): void
    {
        $teacher = Teacher::factory()->create(['nip' => '198501012010011001']);

        $this->assertSame('198501012010011001', $teacher->fresh()->nip);
    }

    public function test_nip_is_mass_assignable_on_update(): void
    {
        $teacher = Teacher::factory()->create(['nip' => null]);

        $teacher->update(['nip' => '199203152005031002']);

        $this->assertSame('199203152005031002', $teacher->fresh()->nip);
    }

    public function test_nip_is_whitelisted_in_fillable(): void
    {
        $this->assertContains('nip', (new Teacher)->getFillable());
    }

    public function test_nip_is_optional_and_defaults_to_null(): void
    {
        $user = User::factory()->create();
        $teacher = Teacher::create([
            'user_id' => $user->id,
            'employee_number' => '1900000000000001',
            'max_hours_per_week' => 24,
        ]);

        $this->assertNull($teacher->fresh()->nip);
    }

    public function test_employee_number_remains_the_field_labelled_as_nip_in_forms(): void
    {
        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Administrator']);
        $admin = User::factory()->create();
        $admin->roles()->attach($adminRole);

        $teacher = Teacher::factory()->create([
            'nip' => '198501012010011001',
            'employee_number' => '1710101010101',
        ]);

        $response = $this->actingAs($admin)->get(route('teachers.edit', $teacher));
        $response->assertOk();

        $content = $response->getContent();

        $this->assertStringContainsString('name="employee_number"', $content);
        $this->assertStringContainsString('1710101010101', $content);
    }
}
