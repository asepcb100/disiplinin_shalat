<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Settings (Bawaan)
        $this->call(SettingSeeder::class);
        $this->call(SchoolProfileSeeder::class);

        // 2. Fundamental Data
        $this->call([
            RolesTableSeeder::class,
            UserSeeder::class,
            AcademicYearSeeder::class,
            TeacherSeeder::class,
            ClassRoomSeeder::class,
            StudentSeeder::class,
            SubjectSeeder::class,
            TimeSlotSeeder::class,
            HolidaySeeder::class,
        ]);

        // 3. Modul Kesiswaan & Akademik - Master
        $this->call([
            ViolationCategorySeeder::class,
            ExamTypeSeeder::class,
        ]);

        // 4. Modul Kesiswaan & Akademik - Transaksional
        $this->call([
            ViolationSeeder::class,
            AttendanceSeeder::class,
            DutySeeder::class,
            SanctionSeeder::class,
            ExtracurricularSeeder::class,
            ExamSeeder::class,
        ]);

        // 5. Modul E-Vote OSIS
        $this->call(ElectionSeeder::class);

        // 6. Dokumentasi Fitur & Panduan
        $this->call(DocumentationSeeder::class);
    }
}
