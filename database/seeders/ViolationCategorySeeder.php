<?php

namespace Database\Seeders;

use App\Models\ViolationCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ViolationCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['code' => 'R01', 'name' => 'Terlambat Masuk Sekolah', 'severity' => 'ringan', 'point_value' => 5],
            ['code' => 'R02', 'name' => 'Atribut Tidak Lengkap', 'severity' => 'ringan', 'point_value' => 10],
            ['code' => 'S01', 'name' => 'Membolos', 'severity' => 'sedang', 'point_value' => 20],
            ['code' => 'B01', 'name' => 'Berkelahi', 'severity' => 'berat', 'point_value' => 50],
            ['code' => 'B02', 'name' => 'Membawa Senjata Tajam', 'severity' => 'berat', 'point_value' => 100],
        ];

        foreach ($categories as $cat) {
            ViolationCategory::create(array_merge($cat, ['id' => Str::uuid()]));
        }
    }
}
