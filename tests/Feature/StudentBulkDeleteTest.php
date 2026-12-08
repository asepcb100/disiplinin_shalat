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

    public function test_authenticated_user_can_bulk_delete_students_and_associated_users(): void
    {
        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Administrator']);
        $user = User::factory()->create();
        $user->roles()->attach($adminRole);
        $students = Student::factory()->count(3)->create();

        $user0Id = $students[0]->user_id;
        $user1Id = $students[1]->user_id;
        $user2Id = $students[2]->user_id;

        $response = $this->actingAs($user)->post(route('students.bulk-delete'), [
            'ids' => $students->pluck('id')->take(2)->toArray(),
        ]);

        $response->assertRedirect(route('students.index'));
        $this->assertDatabaseMissing('students', ['id' => $students[0]->id]);
        $this->assertDatabaseMissing('students', ['id' => $students[1]->id]);
        $this->assertDatabaseHas('students', ['id' => $students[2]->id]);

        $this->assertDatabaseMissing('users', ['id' => $user0Id]);
        $this->assertDatabaseMissing('users', ['id' => $user1Id]);
        $this->assertDatabaseHas('users', ['id' => $user2Id]);
    }

    public function test_authenticated_user_can_delete_single_student_and_associated_user(): void
    {
        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Administrator']);
        $user = User::factory()->create();
        $user->roles()->attach($adminRole);
        $student = Student::factory()->create();
        $studentUserId = $student->user_id;

        $response = $this->actingAs($user)->delete(route('students.destroy', $student));

        $response->assertRedirect(route('students.index'));
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
        $this->assertDatabaseMissing('users', ['id' => $studentUserId]);
    }

    public function test_admin_can_delete_all_students_and_associated_users(): void
    {
        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Administrator']);
        $admin = User::factory()->create();
        $admin->roles()->attach($adminRole);

        $students = Student::factory()->count(4)->create();
        $studentUserIds = $students->pluck('user_id')->all();

        $this->assertCount(4, $studentUserIds);
        $this->assertDatabaseCount('students', 4);

        $response = $this->actingAs($admin)->delete(route('students.delete-all'));

        $response->assertRedirect(route('students.index'));
        $response->assertSessionHas('success');

        // Seluruh data siswa harus kosong
        $this->assertDatabaseCount('students', 0);

        // Seluruh akun user siswa harus terhapus
        foreach ($studentUserIds as $userId) {
            $this->assertDatabaseMissing('users', ['id' => $userId]);
        }

        // Akun admin tetap ada dan tidak terhapus
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_non_admin_cannot_delete_all_students(): void
    {
        $teacherRole = Role::create(['name' => 'teacher', 'display_name' => 'Guru']);
        $teacher = User::factory()->create();
        $teacher->roles()->attach($teacherRole);

        Student::factory()->count(2)->create();

        $response = $this->actingAs($teacher)->delete(route('students.delete-all'));

        $response->assertForbidden();
        $this->assertDatabaseCount('students', 2);
    }
}
