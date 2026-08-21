<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Role;

class RolesTableSeeder extends Seeder
{
    public function run()
    {
        $roles = [
            ['name' => 'admin', 'display_name' => 'Administrator'],
            ['name' => 'teacher', 'display_name' => 'Guru'],
            ['name' => 'student', 'display_name' => 'Siswa'],
            ['name' => 'parent', 'display_name' => 'Orang Tua'],
            ['name' => 'bk', 'display_name' => 'Bimbingan Konseling (BK)'],
            ['name' => 'pembina_ekskul', 'display_name' => 'Pembina Ekskul'],
        ];

        foreach ($roles as $r) {
            Role::firstOrCreate(['name' => $r['name']], ['id' => Str::uuid(), 'display_name' => $r['display_name']]);
        }
    }
}
