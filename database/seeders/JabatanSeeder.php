<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\Jabatan;
use App\Models\JabatanPermission;
use App\Models\Teacher;
use App\Models\TeacherJabatan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class JabatanSeeder extends Seeder
{
    public function run(): void
    {
        $academicYear = AcademicYear::where('is_active', true)->first();
        if (! $academicYear) {
            return;
        }

        // 1. Create Master Jabatans
        $jabatans = [
            ['code' => 'wakasis', 'name' => 'Wakil Kepala Sekolah Bidang Kesiswaan', 'is_scoped_to_class' => false],
            ['code' => 'bk', 'name' => 'Bimbingan Konseling (BK)', 'is_scoped_to_class' => false],
            ['code' => 'staff_kesiswaan', 'name' => 'Staff Kesiswaan', 'is_scoped_to_class' => false],
            ['code' => 'wali_kelas', 'name' => 'Wali Kelas', 'is_scoped_to_class' => true],
            ['code' => 'guru_piket', 'name' => 'Guru Piket', 'is_scoped_to_class' => false],
            ['code' => 'pembina_ekskul', 'name' => 'Pembina Ekskul', 'is_scoped_to_class' => false],
        ];

        foreach ($jabatans as $j) {
            Jabatan::create(array_merge($j, ['id' => Str::uuid()]));
        }

        // 2. Assign Permissions
        $wakasis = Jabatan::where('code', 'wakasis')->first();
        JabatanPermission::create(['id' => Str::uuid(), 'jabatan_id' => $wakasis->id, 'permission_code' => 'manage_kesiswaan']);
        JabatanPermission::create(['id' => Str::uuid(), 'jabatan_id' => $wakasis->id, 'permission_code' => 'manage_sanctions']);
        JabatanPermission::create(['id' => Str::uuid(), 'jabatan_id' => $wakasis->id, 'permission_code' => 'kelola-master-ekskul']);
        JabatanPermission::create(['id' => Str::uuid(), 'jabatan_id' => $wakasis->id, 'permission_code' => 'lihat-rekap-ekskul-sekolah']);

        $bk = Jabatan::where('code', 'bk')->first();
        JabatanPermission::create(['id' => Str::uuid(), 'jabatan_id' => $bk->id, 'permission_code' => 'manage_sanctions']);

        $walikelas = Jabatan::where('code', 'wali_kelas')->first();
        JabatanPermission::create(['id' => Str::uuid(), 'jabatan_id' => $walikelas->id, 'permission_code' => 'view_class_reports']);

        $pembinaEkskul = Jabatan::where('code', 'pembina_ekskul')->first();
        JabatanPermission::create(['id' => Str::uuid(), 'jabatan_id' => $pembinaEkskul->id, 'permission_code' => 'input-kehadiran-ekskul']);
        JabatanPermission::create(['id' => Str::uuid(), 'jabatan_id' => $pembinaEkskul->id, 'permission_code' => 'lihat-rekap-ekskul-sendiri']);

        // 3. Assign to Teachers
        $teachers = Teacher::all();
        if ($teachers->count() >= 2) {
            TeacherJabatan::create([
                'id' => Str::uuid(),
                'teacher_id' => $teachers[0]->id,
                'jabatan_id' => $wakasis->id,
                'academic_year_id' => $academicYear->id,
            ]);

            TeacherJabatan::create([
                'id' => Str::uuid(),
                'teacher_id' => $teachers[1]->id,
                'jabatan_id' => $bk->id,
                'academic_year_id' => $academicYear->id,
            ]);
        }

        $classes = ClassRoom::all();
        foreach ($classes as $class) {
            if ($class->homeroom_teacher_id) {
                // Ignore if this homeroom teacher is already assigned to this class for this academic year to avoid unique constraint
                TeacherJabatan::firstOrCreate([
                    'teacher_id' => $class->homeroom_teacher_id,
                    'jabatan_id' => $walikelas->id,
                    'academic_year_id' => $academicYear->id,
                    'class_id' => $class->id,
                ], [
                    'id' => Str::uuid(),
                ]);
            }
        }
    }
}
