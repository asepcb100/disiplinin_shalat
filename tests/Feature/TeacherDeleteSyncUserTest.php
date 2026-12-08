<?php

namespace Tests\Feature;

use App\Models\ClassRoom;
use App\Models\Role;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherDeleteSyncUserTest extends TestCase
{
    use RefreshDatabase;

    public function test_deleting_single_teacher_also_deletes_associated_user(): void
    {
        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Administrator']);
        $admin = User::factory()->create();
        $admin->roles()->attach($adminRole);

        $teacherUser = User::factory()->create([
            'name' => 'Guru Budi',
            'email' => 'budi@sekolah.sch.id',
        ]);
        $teacher = Teacher::factory()->create([
            'user_id' => $teacherUser->id,
            'employee_number' => '198001012005011001',
        ]);

        $classRoom = ClassRoom::factory()->create([
            'homeroom_teacher_id' => $teacher->id,
        ]);

        $this->assertDatabaseHas('teachers', ['id' => $teacher->id]);
        $this->assertDatabaseHas('users', ['id' => $teacherUser->id]);
        $this->assertEquals($teacher->id, $classRoom->fresh()->homeroom_teacher_id);

        $response = $this->actingAs($admin)->delete(route('teachers.destroy', $teacher));

        $response->assertRedirect(route('teachers.index'));
        $response->assertSessionHas('success');

        // Teacher must be deleted
        $this->assertDatabaseMissing('teachers', ['id' => $teacher->id]);
        // Associated user must be deleted from users table
        $this->assertDatabaseMissing('users', ['id' => $teacherUser->id]);
        // Admin must still exist
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
        // Class homeroom_teacher_id must be null
        $this->assertNull($classRoom->fresh()->homeroom_teacher_id);
    }

    public function test_bulk_deleting_teachers_also_deletes_associated_users(): void
    {
        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Administrator']);
        $admin = User::factory()->create();
        $admin->roles()->attach($adminRole);

        $teachers = Teacher::factory()->count(3)->create();
        $user0Id = $teachers[0]->user_id;
        $user1Id = $teachers[1]->user_id;
        $user2Id = $teachers[2]->user_id;

        $response = $this->actingAs($admin)->post(route('teachers.bulk-delete'), [
            'ids' => [$teachers[0]->id, $teachers[1]->id],
        ]);

        $response->assertRedirect(route('teachers.index'));
        $response->assertSessionHas('success');

        // Teacher 0 and 1 must be deleted, teacher 2 remains
        $this->assertDatabaseMissing('teachers', ['id' => $teachers[0]->id]);
        $this->assertDatabaseMissing('teachers', ['id' => $teachers[1]->id]);
        $this->assertDatabaseHas('teachers', ['id' => $teachers[2]->id]);

        // User 0 and 1 must be deleted, user 2 remains
        $this->assertDatabaseMissing('users', ['id' => $user0Id]);
        $this->assertDatabaseMissing('users', ['id' => $user1Id]);
        $this->assertDatabaseHas('users', ['id' => $user2Id]);

        // Admin still exists
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}
