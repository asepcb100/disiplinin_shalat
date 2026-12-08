<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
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
