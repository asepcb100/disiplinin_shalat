<?php

namespace Database\Seeders;

use App\Models\RewardCategory;
use Illuminate\Database\Seeder;

class RewardCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'code' => 'ON_TIME_ATTENDANCE',
                'name' => 'Hadir Tepat Waktu',
                'description' => 'Apresiasi kedisiplinan hadir tepat waktu di sekolah sebelum batas toleransi keterlambatan.',
                'point_value' => 2,
                'type' => 'attendance',
                'is_automatic' => true,
                'is_active' => true,
            ],
            [
                'code' => 'ACADEMIC_ACHIEVEMENT',
                'name' => 'Prestasi Akademik / Juara Lomba',
                'description' => 'Meraih juara dalam kompetisi, olimpiade, cerdas cermat, atau karya ilmiah tingkat daerah/nasional.',
                'point_value' => 25,
                'type' => 'achievement',
                'is_automatic' => false,
                'is_active' => true,
            ],
            [
                'code' => 'NON_ACADEMIC_ACHIEVEMENT',
                'name' => 'Prestasi Seni & Olahraga',
                'description' => 'Meraih juara dalam perlombaan seni, budaya, kejuaraan olahraga (O2SN), atau turnamen resmi.',
                'point_value' => 20,
                'type' => 'achievement',
                'is_automatic' => false,
                'is_active' => true,
            ],
            [
                'code' => 'ORGANIZATION_DUTY',
                'name' => 'Petugas Upacara / Pengurus Organisasi Aktif',
                'description' => 'Menjadi petugas upacara bendera, pengurus OSIS/MPK, atau panitia kegiatan sekolah dengan penuh tanggung jawab.',
                'point_value' => 10,
                'type' => 'duty',
                'is_automatic' => false,
                'is_active' => true,
            ],
            [
                'code' => 'CLASS_CLEANLINESS',
                'name' => 'Teladan Kebersihan & Kerapian Kelas',
                'description' => 'Berpartisipasi aktif menjaga kebersihan, kerapian kelas, serta kelestarian lingkungan sekolah.',
                'point_value' => 5,
                'type' => 'behavior',
                'is_automatic' => false,
                'is_active' => true,
            ],
            [
                'code' => 'HONESTY_ACTION',
                'name' => 'Tindakan Kejujuran & Budi Pekerti Teladan',
                'description' => 'Mengembalikan barang temuan berharga atau menunjukkan sikap kejujuran dan budi pekerti yang luar biasa.',
                'point_value' => 15,
                'type' => 'behavior',
                'is_automatic' => false,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $cat) {
            RewardCategory::firstOrCreate(
                ['code' => $cat['code']],
                $cat
            );
        }
    }
}
