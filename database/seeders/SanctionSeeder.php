<?php

namespace Database\Seeders;

use App\Models\Sanction;
use App\Models\Student;
use App\Models\User;
use App\Models\Violation;
use Illuminate\Database\Seeder;

class SanctionSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::where('role', 'admin')->first();
        if (! $adminUser) {
            return;
        }

        $violations = Violation::with('student')->get();
        $students = Student::all();

        if ($violations->isEmpty() && $students->isEmpty()) {
            return;
        }

        $sanctionTypes = [
            'teguran_lisan',
            'teguran_tertulis',
            'panggilan_ortu',
            'skorsing',
            'dikeluarkan',
        ];

        $notesPool = [
            'teguran_lisan' => [
                'Ditegur secara lisan karena pelanggaran ringan pertama.',
                'Peringatan lisan agar tidak mengulangi perbuatan.',
                'Diminta untuk mematuhi peraturan sekolah.',
            ],
            'teguran_tertulis' => [
                'Teguran tertulis pertama atas pelanggaran yang dilakukan.',
                'Surat peringatan resmi dari Bagian Kesiswaan.',
                'Tertulis dalam berita acara kejadian.',
            ],
            'panggilan_ortu' => [
                'Orang tua dipanggil untuk membahas perilaku siswa.',
                'Koordinasi dengan wali murid terkait pelanggaran berulang.',
                'Pertemuan dengan orang tua untuk mencari solusi bersama.',
            ],
            'skorsing' => [
                'Ditangguhkan dari kegiatan sekolah selama 3 hari.',
                'Skorsing 5 hari sekolah karena pelanggaran berat.',
                'Dilarang mengikuti kegiatan sekolah selama 1 minggu.',
            ],
            'dikeluarkan' => [
                'Dikeluarkan dari sekolah karena pelanggaran sangat berat berulang.',
            ],
        ];

        $statuses = ['diproses', 'selesai'];

        // Buat sanksi dari pelanggaran yang ada (prioritas pelanggaran berat/sedang)
        $severeViolations = $violations->sortByDesc(fn ($v) => $v->point_deducted)->take(12);

        foreach ($severeViolations as $violation) {
            $points = $violation->point_deducted;

            if ($points >= 100) {
                $type = 'skorsing';
            } elseif ($points >= 50) {
                $type = collect(['panggilan_ortu', 'skorsing'])->random();
            } elseif ($points >= 20) {
                $type = collect(['teguran_tertulis', 'panggilan_ortu'])->random();
            } else {
                $type = collect(['teguran_lisan', 'teguran_tertulis'])->random();
            }

            $notesPoolForType = $notesPool[$type] ?? ['Sanksi diberikan sesuai prosedur kesiswaan.'];

            Sanction::create([
                'student_id' => $violation->student_id,
                'violation_id' => $violation->id,
                'sanction_type' => $type,
                'sanction_date' => $violation->date->addDays(rand(1, 3)),
                'handled_by' => $adminUser->id,
                'notes' => $notesPoolForType[array_rand($notesPoolForType)],
                'status' => $statuses[array_rand($statuses)],
            ]);
        }

        // Beberapa sanksi tanpa pelanggaran langsung (misal aturan atribut)
        $studentsWithoutSanction = $students->filter(fn ($s) => ! $s->sanctions()->exists());

        foreach ($studentsWithoutSanction->random(min(5, $studentsWithoutSanction->count())) as $student) {
            $type = collect(['teguran_lisan', 'teguran_tertulis'])->random();
            $notesPoolForType = $notesPool[$type] ?? ['Sanksi diberikan sesuai prosedur kesiswaan.'];

            Sanction::create([
                'student_id' => $student->id,
                'violation_id' => null,
                'sanction_type' => $type,
                'sanction_date' => now()->subDays(rand(1, 14)),
                'handled_by' => $adminUser->id,
                'notes' => $notesPoolForType[array_rand($notesPoolForType)],
                'status' => $statuses[array_rand($statuses)],
            ]);
        }
    }
}
