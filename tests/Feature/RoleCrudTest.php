<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class RoleCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_role_index(): void
    {
        $adminRole = Role::create([
            'id' => Str::uuid(),
            'name' => 'admin',
            'display_name' => 'Administrator',
        ]);

        $user = User::factory()->create([
            'role' => 'admin',
            'role_id' => $adminRole->id,
        ]);

        $response = $this->actingAs($user)->get(route('roles.index'));

        $response->assertOk();
        $response->assertSee('Kelola Role');
    }

    public function test_admin_can_create_role(): void
    {
        $adminRole = Role::create([
            'id' => Str::uuid(),
            'name' => 'admin',
            'display_name' => 'Administrator',
        ]);

        $user = User::factory()->create([
            'role' => 'admin',
            'role_id' => $adminRole->id,
        ]);

        $response = $this->actingAs($user)->post(route('roles.store'), [
            'name' => 'teacher',
            'display_name' => 'Guru',
        ]);

        $response->assertRedirect(route('roles.index'));
        $this->assertDatabaseHas('roles', [
            'name' => 'teacher',
            'display_name' => 'Guru',
        ]);
    }

    public function test_admin_can_update_role(): void
    {
        $adminRole = Role::create([
            'id' => Str::uuid(),
            'name' => 'admin',
            'display_name' => 'Administrator',
        ]);

        $user = User::factory()->create([
            'role' => 'admin',
            'role_id' => $adminRole->id,
        ]);

        $role = Role::create([
            'id' => Str::uuid(),
            'name' => 'teacher',
            'display_name' => 'Guru',
        ]);

        $response = $this->actingAs($user)->put(route('roles.update', $role), [
            'name' => 'teacher',
            'display_name' => 'Pengajar',
        ]);

        $response->assertRedirect(route('roles.index'));
        $this->assertDatabaseHas('roles', [
            'id' => $role->id,
            'display_name' => 'Pengajar',
        ]);
    }

    public function test_admin_cannot_delete_core_admin_role(): void
    {
        $adminRole = Role::create([
            'id' => Str::uuid(),
            'name' => 'admin',
            'display_name' => 'Administrator',
        ]);

        $user = User::factory()->create([
            'role' => 'admin',
            'role_id' => $adminRole->id,
        ]);

        $response = $this->actingAs($user)->delete(route('roles.destroy', $adminRole));

        $response->assertRedirect(route('roles.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('roles', ['id' => $adminRole->id]);
    }

    public function test_admin_cannot_delete_role_with_users(): void
    {
        $adminRole = Role::create([
            'id' => Str::uuid(),
            'name' => 'admin',
            'display_name' => 'Administrator',
        ]);

        $admin = User::factory()->create([
            'role' => 'admin',
            'role_id' => $adminRole->id,
        ]);

        $customRole = Role::create([
            'id' => Str::uuid(),
            'name' => 'editor',
            'display_name' => 'Editor',
        ]);

        $editorUser = User::factory()->create([
            'role' => 'editor',
            'role_id' => $customRole->id,
        ]);
        $customRole->users()->attach($editorUser);

        $response = $this->actingAs($admin)->delete(route('roles.destroy', $customRole));

        $response->assertRedirect(route('roles.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('roles', ['id' => $customRole->id]);
    }

    public function test_admin_can_delete_unused_role(): void
    {
        $adminRole = Role::create([
            'id' => Str::uuid(),
            'name' => 'admin',
            'display_name' => 'Administrator',
        ]);

        $admin = User::factory()->create([
            'role' => 'admin',
            'role_id' => $adminRole->id,
        ]);

        $unusedRole = Role::create([
            'id' => Str::uuid(),
            'name' => 'temp_role',
            'display_name' => 'Temporary Role',
        ]);

        $response = $this->actingAs($admin)->delete(route('roles.destroy', $unusedRole));

        $response->assertRedirect(route('roles.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('roles', ['id' => $unusedRole->id]);
    }
}
