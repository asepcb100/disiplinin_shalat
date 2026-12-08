<?php

namespace Database\Seeders;

use App\Models\AcademicPeriod;
use App\Models\RewardCategory;
use App\Models\Student;
use App\Models\StudentReward;
use App\Models\User;
use App\Services\StudentPointService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class StudentRewardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Ensure categories exist
        if (RewardCategory::count() === 0) {
            $this->call(RewardCategorySeeder::class);
        }

        $categories = RewardCategory::where('is_active', true)->get()->keyBy('code');
        $academicPeriod = AcademicPeriod::where('is_current', true)->first() ?? AcademicPeriod::first();
        $admin = User::first();

        if (! $academicPeriod || $categories->isEmpty()) {
            return;
        }

        // 2. Select top students across different classes
        $students = Student::with('classRoom')->orderBy('full_name')->take(15)->get();

        if ($students->isEmpty()) {
            return;
        }

        $pointService = app(StudentPointService::class);

        // Realistic seed reward matrix
        $rewardPlans = [
            // Student 0: Juara 1 Olimpiade Sains (+25) + Petugas Upacara (+10) -> 135 pts (Rank 1)
            [
                'index' => 0,
                'rewards' => [
                    ['cat' => 'ACADEMIC_ACHIEVEMENT', 'pts' => 25, 'days' => 5, 'notes' => 'Juara 1 Olimpiade Sains & Matematika Tingkat Kota'],
                    ['cat' => 'ORGANIZATION_DUTY', 'pts' => 10, 'days' => 2, 'notes' => 'Pemimpin Upacara Hari Sumpah Pemuda'],
                ],
            ],
            // Student 1: Juara 1 Lomba Pidato & Debat (+25) -> 125 pts (Rank 2)
            [
                'index' => 1,
                'rewards' => [
                    ['cat' => 'ACADEMIC_ACHIEVEMENT', 'pts' => 25, 'days' => 6, 'notes' => 'Juara 1 Lomba Pidato & Debat Bahasa Indonesia'],
                ],
            ],
            // Student 2: Juara O2SN Atletik (+20) -> 120 pts (Rank 3)
            [
                'index' => 2,
                'rewards' => [
                    ['cat' => 'NON_ACADEMIC_ACHIEVEMENT', 'pts' => 20, 'days' => 7, 'notes' => 'Medali Emas O2SN Cabang Lari Cepat & Atletik'],
                ],
            ],
            // Student 3: Tindakan Kejujuran (+15) + Kerapian (+5) -> 120 pts (Rank 4)
            [
                'index' => 3,
                'rewards' => [
                    ['cat' => 'HONESTY_ACTION', 'pts' => 15, 'days' => 4, 'notes' => 'Menyerahkan dompet dan uang tunai yang tercecer di kantin ke guru piket'],
                    ['cat' => 'CLASS_CLEANLINESS', 'pts' => 5, 'days' => 1, 'notes' => 'Koordinator kebersihan ruang kelas terbersih pekan ini'],
                ],
            ],
            // Student 4: Kejujuran & Budi Pekerti (+15) -> 115 pts (Rank 5)
            [
                'index' => 4,
                'rewards' => [
                    ['cat' => 'HONESTY_ACTION', 'pts' => 15, 'days' => 8, 'notes' => 'Membantu siswa sakit dan mengantar ke UKS dengan penuh kepedulian'],
                ],
            ],
            // Student 5: Pengurus OSIS / Petugas Upacara (+10) + Kebersihan (+5) -> 115 pts (Rank 6)
            [
                'index' => 5,
                'rewards' => [
                    ['cat' => 'ORGANIZATION_DUTY', 'pts' => 10, 'days' => 9, 'notes' => 'Pengibar Bendera Merah Putih dalam upacara bendera'],
                    ['cat' => 'CLASS_CLEANLINESS', 'pts' => 5, 'days' => 3, 'notes' => 'Teladan piket kebersihan kelas'],
                ],
            ],
            // Student 6: Petugas Upacara (+10) -> 110 pts (Rank 7)
            [
                'index' => 6,
                'rewards' => [
                    ['cat' => 'ORGANIZATION_DUTY', 'pts' => 10, 'days' => 10, 'notes' => 'Pembaca Pembukaan UUD 1945 Upacara Hari Senin'],
                ],
            ],
            // Student 7: Petugas Upacara (+10) -> 110 pts (Rank 8)
            [
                'index' => 7,
                'rewards' => [
                    ['cat' => 'ORGANIZATION_DUTY', 'pts' => 10, 'days' => 11, 'notes' => 'Dirigen Lagu Kebangsaan Indonesia Raya'],
                ],
            ],
            // Student 8: Budi Pekerti (+5) + Kebersihan (+5) -> 110 pts (Rank 9)
            [
                'index' => 8,
                'rewards' => [
                    ['cat' => 'CLASS_CLEANLINESS', 'pts' => 5, 'days' => 12, 'notes' => 'Piket lingkungan kelas dan taman sekolah'],
                    ['cat' => 'CLASS_CLEANLINESS', 'pts' => 5, 'days' => 13, 'notes' => 'Merawat fasilitas perpustakaan dengan tertib'],
                ],
            ],
            // Student 9: Kebersihan Kelas (+5) -> 105 pts (Rank 10)
            [
                'index' => 9,
                'rewards' => [
                    ['cat' => 'CLASS_CLEANLINESS', 'pts' => 5, 'days' => 14, 'notes' => 'Teladan penataan loker dan meja belajar kelas'],
                ],
            ],
            // Student 10: Hadir Tepat Waktu (+2) -> 102 pts
            [
                'index' => 10,
                'rewards' => [
                    ['cat' => 'ON_TIME_ATTENDANCE', 'pts' => 2, 'days' => 1, 'notes' => 'Presensi hadir tepat waktu sebelum pukul 06.45'],
                ],
            ],
        ];

        foreach ($rewardPlans as $plan) {
            if (! isset($students[$plan['index']])) {
                continue;
            }

            $st = $students[$plan['index']];

            foreach ($plan['rewards'] as $r) {
                $category = $categories->get($r['cat']) ?? $categories->first();
                $date = Carbon::now()->subDays($r['days'])->format('Y-m-d');

                StudentReward::firstOrCreate(
                    [
                        'student_id' => $st->id,
                        'date' => $date,
                        'reward_category_id' => $category->id,
                    ],
                    [
                        'academic_period_id' => $academicPeriod->id,
                        'point_awarded' => $r['pts'],
                        'notes' => $r['notes'],
                        'awarded_by' => $admin?->id,
                    ]
                );
            }

            // Recalculate student discipline points
            $pointService->recalculate($st->id, null, $academicPeriod->id);
        }
    }
}
