<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = [
            ['code' => 'MTK',  'name' => 'Matematika',            'hours_per_week' => 4, 'color_hex' => '#3B82F6'],
            ['code' => 'IPA',  'name' => 'Ilmu Pengetahuan Alam', 'hours_per_week' => 4, 'color_hex' => '#10B981'],
            ['code' => 'IPS',  'name' => 'Ilmu Pengetahuan Sosial', 'hours_per_week' => 3, 'color_hex' => '#F59E0B'],
            ['code' => 'BIN', 'name' => 'Bahasa Indonesia',      'hours_per_week' => 4, 'color_hex' => '#EF4444'],
            ['code' => 'BING', 'name' => 'Bahasa Inggris',         'hours_per_week' => 3, 'color_hex' => '#8B5CF6'],
            ['code' => 'PAI', 'name' => 'Pendidikan Agama Islam', 'hours_per_week' => 2, 'color_hex' => '#06B6D4'],
            ['code' => 'PPK', 'name' => 'Pendidikan Pancasila dan Kewarganegaraan', 'hours_per_week' => 2, 'color_hex' => '#EC4899'],
            ['code' => 'PJOK', 'name' => 'Pendidikan Jasmani Olahraga dan Kesehatan', 'hours_per_week' => 2, 'color_hex' => '#F97316'],
            ['code' => 'SBdP', 'name' => 'Seni Budaya dan Prakarya', 'hours_per_week' => 2, 'color_hex' => '#A855F7'],
            ['code' => 'TIK', 'name' => 'Teknologi Informasi dan Komunikasi', 'hours_per_week' => 2, 'color_hex' => '#64748B'],
            ['code' => 'BJV', 'name' => 'Bahasa Jawa',            'hours_per_week' => 2, 'color_hex' => '#84CC16'],
            ['code' => 'BK',  'name' => 'Bimbingan Konseling',    'hours_per_week' => 1, 'color_hex' => '#14B8A6'],
        ];

        foreach ($subjects as $subject) {
            Subject::create($subject);
        }
    }
}
