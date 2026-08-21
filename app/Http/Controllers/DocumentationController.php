<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DocumentationController extends Controller
{
    /**
     * Get the documentation navigation structure.
     */
    public static function getNavigation(): array
    {
        return [
            'PROLOGUE' => [
                'introduction' => [
                    'title' => 'Pengenalan Sistem',
                    'slug' => 'introduction',
                    'summary' => 'Gambaran umum Sistem Informasi Terpadu Disiplin.in v2.0, arsitektur, dan teknologi yang digunakan.',
                    'keywords' => 'pengenalan, arsitektur, laravel, rfid, tailwind, fitur, sistem, v2.0, prologue, tentang',
                ],
            ],
            'GETTING STARTED' => [
                'getting-started' => [
                    'title' => 'Panduan Memulai',
                    'slug' => 'getting-started',
                    'summary' => 'Cara mengakses portal, login sebagai guru/staf atau siswa, dan navigasi dashboard utama.',
                    'keywords' => 'login, masuk, dashboard, guru, staf, siswa, profil, password, akun, panduan, mulai',
                ],
            ],
            'CORE FEATURES' => [
                'violations' => [
                    'title' => 'Kedisiplinan & Pelanggaran',
                    'slug' => 'violations',
                    'summary' => 'Pencatatan pelanggaran siswa, sistem poin tata tertib, batas maksimal poin, dan proses sanksi.',
                    'keywords' => 'pelanggaran, disiplin, poin, sanksi, tata tertib, aturan, surat peringatan, sp, rekap, sanksi',
                ],
                'rfid-attendance' => [
                    'title' => 'Modul Absensi & Scan RFID',
                    'slug' => 'rfid-attendance',
                    'summary' => 'Panduan lengkap 3 modul absensi: Absensi Manual, Absensi Tap Kartu (RFID Gate), dan Absensi Ekstrakurikuler.',
                    'keywords' => 'absensi, rfid, kartu, gerbang, scan, tap, uid, chip, kehadiran, masuk, pulang, izin, sakit, alpha, gate, manual, ekstrakurikuler, eskul',
                ],
                'schedules-visits' => [
                    'title' => 'Jadwal & Kunjungan Rumah',
                    'slug' => 'schedules-visits',
                    'summary' => 'Pemantauan jadwal pelajaran aktif harian dan pencatatan kunjungan rumah (home visit) bersama orang tua.',
                    'keywords' => 'jadwal, pelajaran, jam, kelas, guru, kunjungan, rumah, home visit, orang tua, wali, jadwal harian',
                ],
            ],
            'PUBLIC SERVICES' => [
                'public-services' => [
                    'title' => 'Layanan Publik Tanpa Login',
                    'slug' => 'public-services',
                    'summary' => 'Akses informasi jadwal, rekap absensi, transparansi poin pelanggaran, dan kunjungan rumah secara terbuka.',
                    'keywords' => 'publik, tanpa login, informasi, transparan, cek jadwal, cek absensi, cek pelanggaran, cek kunjungan',
                ],
            ],
            'SUPPORT & CONTACT' => [
                'help-support' => [
                    'title' => 'Bantuan & Kontak IT',
                    'slug' => 'help-support',
                    'summary' => 'Pusat bantuan teknis, pelaporan kendala sistem, dan kontak langsung pengembang (Developer/IT Support).',
                    'keywords' => 'bantuan, support, kontak, pengembang, developer, it, kendala, error, bug, whatsapp, instagram, asep, septian, baraka',
                ],
            ],
        ];
    }

    /**
     * Show the documentation page.
     */
    public function show(Request $request, ?string $page = 'introduction')
    {
        $navigation = self::getNavigation();

        // Flatten pages to find the requested page
        $allPages = collect($navigation)->flatMap(function ($section) {
            return collect($section);
        })->keyBy('slug');

        if (!$allPages->has($page)) {
            $page = 'introduction';
        }

        $currentPage = $allPages->get($page);

        // Find previous and next pages for navigation footer
        $pageKeys = $allPages->keys()->values();
        $currentIndex = $pageKeys->search($page);
        
        $prevPage = $currentIndex > 0 ? $allPages->get($pageKeys->get($currentIndex - 1)) : null;
        $nextPage = $currentIndex < $pageKeys->count() - 1 ? $allPages->get($pageKeys->get($currentIndex + 1)) : null;

        // Flatten search index for JSON live search
        $searchIndex = $allPages->values()->map(function ($item) {
            return [
                'title' => $item['title'],
                'slug' => $item['slug'],
                'url' => route('public.docs', $item['slug']),
                'summary' => $item['summary'],
                'keywords' => $item['keywords'],
            ];
        })->values();

        return view('docs.index', [
            'navigation' => $navigation,
            'currentPage' => $currentPage,
            'slug' => $page,
            'prevPage' => $prevPage,
            'nextPage' => $nextPage,
            'searchIndex' => $searchIndex,
        ]);
    }
}
