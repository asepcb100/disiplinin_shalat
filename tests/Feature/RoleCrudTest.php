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
}
