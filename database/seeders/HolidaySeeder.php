<?php

namespace Database\Seeders;

use App\Models\Holiday;
use Illuminate\Database\Seeder;

class HolidaySeeder extends Seeder
{
    public function run(): void
    {
        $holidays = [
            // Libur Nasional 2026 (SKB 3 Menteri)
            ['name' => 'Tahun Baru 2026 Masehi', 'date' => '2026-01-01'],
            ['name' => 'Isra Mikraj Nabi Muhammad SAW', 'date' => '2026-01-16'],
            ['name' => 'Tahun Baru Imlek 2577 Kongzili', 'date' => '2026-02-17'],
            ['name' => 'Hari Suci Nyepi (Tahun Baru Saka 1948)', 'date' => '2026-03-19'],
            ['name' => 'Idulfitri 1447 Hijriah', 'date' => '2026-03-21', 'end_date' => '2026-03-22', 'description' => 'Hari Raya Idulfitri 1447 H'],
            ['name' => 'Wafat Yesus Kristus', 'date' => '2026-04-03'],
            ['name' => 'Kebangkitan Yesus Kristus (Paskah)', 'date' => '2026-04-05'],
            ['name' => 'Hari Buruh Internasional', 'date' => '2026-05-01'],
            ['name' => 'Kenaikan Yesus Kristus', 'date' => '2026-05-14'],
            ['name' => 'Iduladha 1447 Hijriah', 'date' => '2026-05-27'],
            ['name' => 'Hari Raya Waisak 2570 BE', 'date' => '2026-05-31'],
            ['name' => 'Hari Lahir Pancasila', 'date' => '2026-06-01'],
            ['name' => 'Tahun Baru Islam 1448 Hijriah', 'date' => '2026-06-16'],
            ['name' => 'Hari Kemerdekaan Republik Indonesia', 'date' => '2026-08-17', 'description' => 'Proklamasi Kemerdekaan RI ke-81'],
            ['name' => 'Maulid Nabi Muhammad SAW', 'date' => '2026-08-25'],
            ['name' => 'Hari Raya Natal', 'date' => '2026-12-25'],

            // Cuti Bersama 2026
            ['name' => 'Cuti Bersama Tahun Baru Imlek 2577 Kongzili', 'date' => '2026-02-16'],
            ['name' => 'Cuti Bersama Hari Suci Nyepi', 'date' => '2026-03-18'],
            ['name' => 'Cuti Bersama Idulfitri 1447 Hijriah', 'date' => '2026-03-20'],
            ['name' => 'Cuti Bersama Idulfitri 1447 Hijriah', 'date' => '2026-03-23'],
            ['name' => 'Cuti Bersama Idulfitri 1447 Hijriah', 'date' => '2026-03-24'],
            ['name' => 'Cuti Bersama Kenaikan Yesus Kristus', 'date' => '2026-05-15'],
            ['name' => 'Cuti Bersama Iduladha 1447 Hijriah', 'date' => '2026-05-28'],
            ['name' => 'Cuti Bersama Hari Raya Natal', 'date' => '2026-12-24'],
        ];

        foreach ($holidays as $holiday) {
            Holiday::firstOrCreate(
                [
                    'name' => $holiday['name'],
                    'date' => $holiday['date'],
                ],
                [
                    'end_date' => $holiday['end_date'] ?? null,
                    'description' => $holiday['description'] ?? 'Cuti Bersama',
                ]
            );
        }
    }
}
