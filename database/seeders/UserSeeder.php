<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(
            ['name' => 'admin'],
            ['id' => Str::uuid(), 'display_name' => 'Administrator']
        );

        $user = User::updateOrCreate(
            ['email' => 'admin@sekolah.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role_id' => $adminRole->id,
                'role' => $adminRole->name,
                'is_active' => true,
            ]
        );

        $user->roles()->sync([$adminRole->id]);
    }
}
