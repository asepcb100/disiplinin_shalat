<?php

namespace Database\Seeders;

use App\Models\AcademicPeriod;
use App\Models\ElectionCandidate;
use App\Models\ElectionCandidateProgram;
use App\Models\ElectionPeriod;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ElectionSeeder extends Seeder
{
    public function run(): void
    {
        $academicPeriod = AcademicPeriod::current();
        if (! $academicPeriod) {
            return;
        }

        $creator = User::whereIn('role', ['admin', 'administrator'])->first();
        if (! $creator) {
            return;
        }

        $period = ElectionPeriod::create([
            'id' => Str::uuid(),
            'academic_period_id' => $academicPeriod->id,
            'title' => 'Pemilihan Ketua & Wakil Ketua OSIS Periode 2026/2027',
            'description' => 'Pemilihan umum anggota OSIS untuk masa bakti periode 2026/2027.',
            'start_datetime' => '2026-09-10 08:00:00',
            'end_datetime' => '2026-09-10 14:00:00',
            'status' => 'scheduled',
            'is_active' => true,
            'created_by' => $creator->id,
        ]);

        $candidates = [
            [
                'candidate_number' => 1,
                'chairman_name' => 'Akhmad Jody Joandra Saputra',
                'vice_chairman_name' => 'Fiona Agustin',
                'vision' => 'Mewujudkan OSIS yang aktif, kreatif, dan inklusif bagi seluruh siswa.',
                'mission' => "Meningkatkan partisipasi siswa\nMemperkuat komunikasi antar warga sekolah\nMendukung pengembangan minat dan bakat",
                'programs' => [
                    ['title' => 'OSIS Peduli', 'description' => 'Bakti sosial & kunjungan panti asuhan tiap semester', 'sort_order' => 1],
                    ['title' => 'Kotak Aspirasi Digital', 'description' => 'Formulir aspirasi online yang bisa diisi siswa kapan saja', 'sort_order' => 2],
                ],
            ],
            [
                'candidate_number' => 2,
                'chairman_name' => 'Alvin Ramadhani',
                'vice_chairman_name' => 'Dwi Nur Hanifa',
                'vision' => 'OSIS sebagai wadah aspirasi siswa yang transparan dan solutif.',
                'mission' => "Membuka kanal aspirasi digital\nEvaluasi rutin program kerja\nKolaborasi dengan ekstrakurikuler",
                'programs' => [
                    ['title' => 'Sekolah Ramah Ekskul', 'description' => 'Sinkronisasi jadwal ekskul agar tidak bentrok', 'sort_order' => 1],
                    ['title' => 'Evaluasi Program Kerja Rutin', 'description' => 'Laporan transparan program kerja tiap bulan', 'sort_order' => 2],
                ],
            ],
        ];

        foreach ($candidates as $index => $data) {
            $programs = $data['programs'];
            unset($data['programs']);

            $candidate = ElectionCandidate::create(array_merge($data, [
                'id' => Str::uuid(),
                'election_period_id' => $period->id,
                'is_active' => true,
            ]));

            foreach ($programs as $program) {
                ElectionCandidateProgram::create(array_merge($program, [
                    'id' => Str::uuid(),
                    'candidate_id' => $candidate->id,
                ]));
            }
        }
    }
}
