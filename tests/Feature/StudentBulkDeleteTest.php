<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentBulkDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_bulk_delete_students(): void
    {
        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Administrator']);
        $user = User::factory()->create();
        $user->roles()->attach($adminRole);
        $students = Student::factory()->count(3)->create();

        $response = $this->actingAs($user)->post(route('students.bulk-delete'), [
            'ids' => $students->pluck('id')->take(2)->toArray(),
        ]);

        $response->assertRedirect(route('students.index'));
        $this->assertDatabaseMissing('students', ['id' => $students[0]->id]);
        $this->assertDatabaseMissing('students', ['id' => $students[1]->id]);
        $this->assertDatabaseHas('students', ['id' => $students[2]->id]);
    }
}
