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
            \Database\Seeders\RolesTableSeeder::class,
            UserSeeder::class,
            AcademicYearSeeder::class,
            TeacherSeeder::class,
            ClassRoomSeeder::class,
            StudentSeeder::class,
            SubjectSeeder::class,
            TimeSlotSeeder::class,
        ]);

        // 3. Modul Kesiswaan - Master
        $this->call([
            ViolationCategorySeeder::class,
        ]);

        // 4. Modul Kesiswaan - Transaksional
        $this->call([
            ViolationSeeder::class,
            AttendanceSeeder::class,
            DutySeeder::class,
            KesiswaanSeeder::class,
            SanctionSeeder::class,
            ExtracurricularSeeder::class,
        ]);
    }
}
