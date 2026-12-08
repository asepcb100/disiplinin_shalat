<?php

namespace Tests\Feature;

use App\Models\ClassRoom;
use App\Models\Role;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserDatatableTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_user_index_page(): void
    {
        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Administrator']);
        $admin = User::factory()->create();
        $admin->roles()->attach($adminRole);

        $response = $this->actingAs($admin)->get(route('users.index'));

        $response->assertOk();
        $response->assertSee('Data Pengguna');
        $response->assertSee('Tambah Pengguna');
        $response->assertSee('usersTable');
    }

    public function test_user_datatable_endpoint_returns_json_and_filters_by_role(): void
    {
        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Administrator']);
        $teacherRole = Role::create(['name' => 'teacher', 'display_name' => 'Guru']);
        $studentRole = Role::create(['name' => 'student', 'display_name' => 'Siswa']);

        $admin = User::factory()->create(['name' => 'Admin Utama', 'email' => 'admin@sekolah.sch.id']);
        $admin->roles()->attach($adminRole);

        $teacherUser = User::factory()->create(['name' => 'Pak Guru Budi', 'email' => 'budi@sekolah.sch.id']);
        $teacherUser->roles()->attach($teacherRole);

        $studentUser = User::factory()->create(['name' => 'Siswa Ani', 'email' => 'ani@sekolah.sch.id']);
        $studentUser->roles()->attach($studentRole);

        // 1. Ambil semua data
        $responseAll = $this->actingAs($admin)->getJson(route('users.data', [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
        ]));

        $responseAll->assertOk();
        $responseAll->assertJsonStructure([
            'draw',
            'recordsTotal',
            'recordsFiltered',
            'data',
        ]);
        $this->assertEquals(3, $responseAll->json('recordsTotal'));

        // 2. Filter berdasarkan role guru
        $responseTeacher = $this->actingAs($admin)->getJson(route('users.data', [
            'draw' => 2,
            'start' => 0,
            'length' => 10,
            'role_id' => $teacherRole->id,
        ]));

        $responseTeacher->assertOk();
        $this->assertEquals(1, $responseTeacher->json('recordsFiltered'));
        $this->assertStringContainsString('Pak Guru Budi', $responseTeacher->json('data.0.1'));
        $this->assertStringContainsString('Guru', $responseTeacher->json('data.0.3'));

        // 3. Search berdasarkan email
        $responseSearch = $this->actingAs($admin)->getJson(route('users.data', [
            'draw' => 3,
            'start' => 0,
            'length' => 10,
            'search' => ['value' => 'ani@sekolah'],
        ]));

        $responseSearch->assertOk();
        $this->assertEquals(1, $responseSearch->json('recordsFiltered'));
        $this->assertStringContainsString('Siswa Ani', $responseSearch->json('data.0.1'));
    }

    public function test_user_delete_and_bulk_delete_functions_properly(): void
    {
        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Administrator']);
        $teacherRole = Role::create(['name' => 'teacher', 'display_name' => 'Guru']);

        $admin = User::factory()->create();
        $admin->roles()->attach($adminRole);

        $teacherUser = User::factory()->create();
        $teacherUser->roles()->attach($teacherRole);
        $teacher = Teacher::factory()->create(['user_id' => $teacherUser->id]);

        $classRoom = ClassRoom::factory()->create(['homeroom_teacher_id' => $teacher->id]);

        $otherUser1 = User::factory()->create();
        $otherUser2 = User::factory()->create();

        // Admin cannot delete itself
        $responseSelf = $this->actingAs($admin)->delete(route('users.destroy', $admin));
        $responseSelf->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        // Delete teacher user sets homeroom_teacher_id to null and deletes teacher & user
        $responseTeacher = $this->actingAs($admin)->delete(route('users.destroy', $teacherUser));
        $responseTeacher->assertRedirect(route('users.index'));
        $this->assertDatabaseMissing('users', ['id' => $teacherUser->id]);
        $this->assertDatabaseMissing('teachers', ['id' => $teacher->id]);
        $this->assertNull($classRoom->fresh()->homeroom_teacher_id);

        // Bulk delete
        $responseBulk = $this->actingAs($admin)->delete(route('users.bulk-delete'), [
            'ids' => [$otherUser1->id, $otherUser2->id, $admin->id], // admin id should be skipped
        ]);
        $responseBulk->assertRedirect(route('users.index'));
        $this->assertDatabaseMissing('users', ['id' => $otherUser1->id]);
        $this->assertDatabaseMissing('users', ['id' => $otherUser2->id]);
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}
