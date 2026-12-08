<?php

namespace Database\Seeders;

use App\Models\DisciplineStage;
use Illuminate\Database\Seeder;

class DisciplineStageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stages = [
            [
                'stage_code' => 'kategori_1',
                'name' => 'Kategori I (Ringan)',
                'min_points' => 0,
                'max_points' => 30,
                'handler_role' => 'Wali Kelas & Guru Piket',
                'counseling_action' => 'Teguran lisan, pencatatan kartu kendali kedisiplinan, dan pembuatan lembar refleksi mandiri siswa.',
                'sanction_recommendation' => 'Teguran Lisan / Tugas Reflektif',
                'badge_color' => 'emerald',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'stage_code' => 'kategori_2',
                'name' => 'Kategori II (Sedang)',
                'min_points' => 31,
                'max_points' => 60,
                'handler_role' => 'Guru BK & Wali Kelas',
                'counseling_action' => 'Penerbitan Surat Peringatan I (SP 1), Pemanggilan Orang Tua ke sekolah (Tahap I), penandatanganan surat perjanjian disiplin, dan sesi konseling BK berkala.',
                'sanction_recommendation' => 'Surat Peringatan I (SP 1)',
                'badge_color' => 'amber',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'stage_code' => 'kategori_3',
                'name' => 'Kategori III (Berat)',
                'min_points' => 61,
                'max_points' => 99,
                'handler_role' => 'Waka Kesiswaan & Tim Guru BK',
                'counseling_action' => 'Penerbitan Surat Peringatan II / Terakhir (SP 2 / SP 3), Pemanggilan Orang Tua Khusus, Konferensi Kasus (Case Conference), dan Skorsing Akademik Mandiri selama 3 s.d. 7 hari kerja.',
                'sanction_recommendation' => 'Surat Peringatan II / Skorsing',
                'badge_color' => 'rose',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'stage_code' => 'kritis_do',
                'name' => 'Kritis / Batas Toleransi Terlampaui',
                'min_points' => 100,
                'max_points' => null,
                'handler_role' => 'Kepala Sekolah & Tim Pleno Kesiswaan',
                'counseling_action' => 'Sidang Pleno Dewan Guru & Kesiswaan, koordinasi bersama komite sekolah, dan penerbitan Surat Keputusan Pengembalian Siswa kepada Orang Tua (Dikeluarkan / Pindah Sekolah).',
                'sanction_recommendation' => 'Dikembalikan ke Orang Tua / Dikeluarkan',
                'badge_color' => 'purple',
                'order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($stages as $stage) {
            DisciplineStage::updateOrCreate(
                ['stage_code' => $stage['stage_code']],
                $stage
            );
        }
    }
}
