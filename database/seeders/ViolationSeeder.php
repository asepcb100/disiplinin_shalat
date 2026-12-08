<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use App\Models\Violation;
use App\Models\ViolationCategory;
use Illuminate\Database\Seeder;

class ViolationSeeder extends Seeder
{
    public function run(): void
    {
        $students = Student::all();
        $categories = ViolationCategory::all();

        $teacherUser = User::where('role', 'teacher')->first()
            ?? Teacher::with('user')->first()?->user;

        if ($students->isEmpty() || $categories->isEmpty() || ! $teacherUser) {
            return;
        }

        $descriptions = [
            'ringan' => [
                'Terlambat masuk kelas tanpa keterangan',
                'Tidak memakai sepatu hitam sesuai ketentuan',
                'Rambut tidak rapi saat jam pelajaran',
                'Tidak mengerjakan PR tepat waktu',
                'Berbicara kasar di lingkungan sekolah',
                'Makan di dalam kelas',
            ],
            'sedang' => [
                'Titip absen saat jam pelajaran',
                'Tidak mengikuti kegiatan upacara tanpa izin',
                'Merusak fasilitas milik sekolah',
                'Keluar area sekolah tanpa surat izin',
                'Menggunakan handphone saat jam pelajaran',
            ],
            'berat' => [
                'Terlibat perkelahian dengan siswa lain',
                'Membawa rokok ke area sekolah',
                'Melakukan tindakan pelecehan terhadap sesama siswa',
            ],
        ];

        $statuses = ['tercatat', 'diverifikasi', 'ditindaklanjuti'];

        for ($i = 0; $i < 30; $i++) {
            $student = $students->random();
            $category = $categories->random();
            $severity = $category->severity;
            $statusPool = $statuses;

            Violation::create([
                'student_id' => $student->id,
                'violation_category_id' => $category->id,
                'reported_by' => $teacherUser->id,
                'date' => now()->subDays(rand(0, 45)),
                'point_deducted' => $category->point_value,
                'description' => $descriptions[$severity][array_rand($descriptions[$severity])],
                'status' => $statusPool[array_rand($statusPool)],
            ]);
        }
    }
}
