<?php

namespace Database\Seeders;

use App\Models\ExamType;
use Illuminate\Database\Seeder;

class ExamTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [
                'code' => 'UH',
                'name' => 'Ujian Harian (Formatif)',
                'weight_percentage' => 30,
                'description' => 'Evaluasi berkala kompetensi dasar pada setiap bab atau materi pelajaran.',
                'is_active' => true,
            ],
            [
                'code' => 'UTS',
                'name' => 'Ujian Tengah Semester (Sumatif Tengah)',
                'weight_percentage' => 30,
                'description' => 'Penilaian capaian pembelajaran pertengahan semester berjalan.',
                'is_active' => true,
            ],
            [
                'code' => 'UAS',
                'name' => 'Ujian Akhir Semester (Sumatif Akhir)',
                'weight_percentage' => 40,
                'description' => 'Evaluasi menyeluruh kompetensi pembelajaran satu semester penuh.',
                'is_active' => true,
            ],
            [
                'code' => 'TGS',
                'name' => 'Tugas & Portofolio',
                'weight_percentage' => 15,
                'description' => 'Penilaian tugas individu, pekerjaan rumah, dan proyek kelompok.',
                'is_active' => true,
            ],
            [
                'code' => 'PRAKTIK',
                'name' => 'Ujian Praktik & Keterampilan',
                'weight_percentage' => 20,
                'description' => 'Pengujian keterampilan praktik laboratorium, bengkel, atau demonstrasi kejuruan.',
                'is_active' => true,
            ],
        ];

        foreach ($types as $type) {
            ExamType::firstOrCreate(
                ['code' => $type['code']],
                $type
            );
        }
    }
}
