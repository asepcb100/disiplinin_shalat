<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\Role;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherAttendance;
use App\Models\TeachingJournal;
use App\Models\TimeSlot;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherDetailTabsTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Administrator']);
        $user = User::factory()->create();
        $user->roles()->attach($adminRole);

        return $user;
    }

    private function journal(Teacher $teacher, string $materi, string $date, string $subjectName = 'Matematika'): TeachingJournal
    {
        $year = AcademicYear::firstWhere('is_active', true);
        $classRoom = ClassRoom::factory()->create(['academic_year_id' => $year->id]);
        $subject = Subject::factory()->create(['name' => $subjectName]);

        return TeachingJournal::create([
            'teacher_id' => $teacher->id,
            'class_id' => $classRoom->id,
            'subject_id' => $subject->id,
            'academic_year_id' => $year->id,
            'time_slot_id' => TimeSlot::factory()->create(['sequence' => 2])->id,
            'date' => $date,
            'materi' => $materi,
        ]);
    }

    private function attendance(Teacher $teacher, string $date, bool $checkedOut): TeacherAttendance
    {
        return TeacherAttendance::create([
            'teacher_user_id' => $teacher->user_id,
            'date' => $date,
            'status' => 'hadir',
            'check_in_time' => $date.' 07:00:00',
            'check_out_time' => $checkedOut ? $date.' 14:00:00' : null,
        ]);
    }

    public function test_profile_card_uses_gradient_and_hides_print_and_reset_actions(): void
    {
        $admin = $this->adminUser();
        AcademicYear::factory()->create(['is_active' => true]);
        $teacher = Teacher::factory()->create(['employee_number' => '198501012010011001']);

        $response = $this->actingAs($admin)->get(route('teachers.show', $teacher));
        $response->assertOk();

        $content = $response->getContent();

        $this->assertStringContainsString('bg-gradient-to-br', $content);
        $this->assertStringContainsString('from-emerald-600', $content);
        $this->assertStringContainsString('via-teal-500', $content);
        $this->assertStringContainsString('to-blue-600', $content);

        foreach (['NIP / NUPTK', 'Email', 'No. HP', 'Wali Kelas', 'Tugas Tambahan', 'Status'] as $label) {
            $this->assertStringContainsString($label, $content);
        }

        $this->assertStringContainsString('198501012010011001', $content);
        $this->assertStringContainsString('Edit Profil', $content);
        $this->assertStringNotContainsString('Cetak Profil', $content);
        $this->assertStringNotContainsString('Reset Password', $content);
    }

    public function test_riwayat_tab_lists_journals_using_the_journals_page_columns(): void
    {
        $admin = $this->adminUser();
        AcademicYear::factory()->create(['is_active' => true]);
        $teacher = Teacher::factory()->create();
        $this->journal($teacher, 'Persamaan linear', '2026-01-15');

        $response = $this->actingAs($admin)->get(route('teachers.show', [$teacher, 'tab' => 'riwayat']));
        $response->assertOk();

        $this->assertSame('riwayat', $response->viewData('initialTab'));

        $content = $response->getContent();

        foreach (['Tanggal &amp; Jam', 'Kelas', 'Mata Pelajaran', 'Materi', 'Tugas', 'Aksi'] as $header) {
            $this->assertStringContainsString($header, $content);
        }

        $this->assertStringContainsString('Persamaan linear', $content);
        $this->assertStringContainsString('Jam ke-2', $content);
        $response->assertViewHas('journalTotal', 1);
    }

    public function test_riwayat_tab_filters_journals_by_search_and_date_range(): void
    {
        $admin = $this->adminUser();
        AcademicYear::factory()->create(['is_active' => true]);
        $teacher = Teacher::factory()->create();
        $this->journal($teacher, 'Persamaan linear', '2026-01-15');
        $this->journal($teacher, 'Geometri', '2026-02-20', 'Matematika');

        $response = $this->actingAs($admin)->get(route('teachers.show', [$teacher, 'tab' => 'riwayat',
            'journal_search' => 'Geometri',
        ]));
        $response->assertOk();

        $journals = $response->viewData('recentJournals');
        $this->assertCount(1, $journals);
        $this->assertSame('Geometri', $journals->first()->materi);
        $this->assertSame(1, $response->viewData('journalTotal'));

        $ranged = $this->actingAs($admin)->get(route('teachers.show', [$teacher, 'tab' => 'riwayat',
            'journal_date_from' => '2026-02-01',
            'journal_date_to' => '2026-02-28',
        ]));
        $ranged->assertOk();

        $this->assertSame('Geometri', $ranged->viewData('recentJournals')->first()->materi);
    }

    public function test_riwayat_tab_ignores_other_teachers_journals(): void
    {
        $admin = $this->adminUser();
        AcademicYear::factory()->create(['is_active' => true]);
        $teacher = Teacher::factory()->create();
        $other = Teacher::factory()->create();
        $this->journal($teacher, 'Milik guru ini', '2026-01-15');
        $this->journal($other, 'Milik guru lain', '2026-01-16');

        $response = $this->actingAs($admin)->get(route('teachers.show', [$teacher, 'tab' => 'riwayat']));
        $response->assertOk();

        $this->assertStringNotContainsString('Milik guru lain', $response->getContent());
        $this->assertSame(1, $response->viewData('journalTotal'));
    }

    public function test_presensi_tab_lists_attendance_using_the_recap_page_columns(): void
    {
        $admin = $this->adminUser();
        AcademicYear::factory()->create(['is_active' => true]);
        $teacher = Teacher::factory()->create();
        $this->attendance($teacher, '2026-01-15', true);
        $this->attendance($teacher, '2026-01-16', false);

        $response = $this->actingAs($admin)->get(route('teachers.show', [$teacher, 'tab' => 'presensi']));
        $response->assertOk();

        $content = $response->getContent();

        foreach (['Waktu Masuk', 'Waktu Pulang', 'Lokasi Absen', 'Radius', 'Status'] as $header) {
            $this->assertStringContainsString($header, $content);
        }

        $this->assertStringContainsString('Selesai', $content);
        $this->assertStringContainsString('Belum Pulang', $content);
        $this->assertStringContainsString('07:00', $content);
    }

    public function test_presensi_tab_filters_attendance_by_status(): void
    {
        $admin = $this->adminUser();
        AcademicYear::factory()->create(['is_active' => true]);
        $teacher = Teacher::factory()->create();
        $this->attendance($teacher, '2026-01-15', true);
        $this->attendance($teacher, '2026-01-16', false);

        $response = $this->actingAs($admin)->get(route('teachers.show', [$teacher, 'tab' => 'presensi',
            'attendance_status' => 'belum_pulang',
        ]));
        $response->assertOk();

        $records = $response->viewData('attendanceRecords');
        $this->assertCount(1, $records);
        $this->assertSame('2026-01-16', $records->first()->date->toDateString());
    }

    public function test_presensi_tab_ignores_other_teachers_attendance(): void
    {
        $admin = $this->adminUser();
        AcademicYear::factory()->create(['is_active' => true]);
        $teacher = Teacher::factory()->create();
        $other = Teacher::factory()->create();
        $this->attendance($teacher, '2026-01-15', true);
        $this->attendance($other, '2026-01-16', true);

        $response = $this->actingAs($admin)->get(route('teachers.show', [$teacher, 'tab' => 'presensi']));
        $response->assertOk();

        $this->assertCount(1, $response->viewData('attendanceRecords'));
    }
}
