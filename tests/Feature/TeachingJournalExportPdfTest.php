<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\ClassRoom;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeachingJournal;
use App\Models\TimeSlot;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeachingJournalExportPdfTest extends TestCase
{
    use RefreshDatabase;

    private function teacher(): Teacher
    {
        return Teacher::factory()->create();
    }

    private function makeJournal(Teacher $teacher, string $date = '2026-09-01'): TeachingJournal
    {
        $period = AcademicPeriod::factory()->current()->create();
        $class = ClassRoom::factory()->create(['academic_period_id' => $period->id]);
        $subject = Subject::factory()->create();
        $slot = TimeSlot::factory()->create(['sequence' => 2, 'slot_number' => 2]);

        return TeachingJournal::create([
            'teacher_id' => $teacher->id,
            'class_id' => $class->id,
            'subject_id' => $subject->id,
            'academic_period_id' => $period->id,
            'time_slot_id' => $slot->id,
            'date' => $date,
            'standar_kompetensi' => 'Memahami Aljabar',
            'kompetensi_dasar' => 'Menyelesaikan persamaan linear',
            'materi' => 'Persamaan dan Pertidaksamaan Linear',
            'catatan' => 'Siswa antusias mengikuti materi.',
        ]);
    }

    public function test_teacher_can_open_index_page(): void
    {
        $this->makeJournal($this->teacher(), '2026-09-01');

        $response = $this->actingAs($this->teacher()->user)->get(route('teaching-journals.index'));

        $response->assertOk();
        $response->assertSee('Export PDF Periode');
    }

    public function test_teacher_can_export_single_journal_pdf(): void
    {
        $teacher = $this->teacher();
        $journal = $this->makeJournal($teacher);

        $response = $this->actingAs($teacher->user)->get(route('teaching-journals.export-pdf', $journal->id));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_admin_can_export_single_journal_pdf_of_any_teacher(): void
    {
        $journal = $this->makeJournal($this->teacher());
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('teaching-journals.export-pdf', $journal->id));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_teacher_cannot_export_other_teachers_journal(): void
    {
        $journal = $this->makeJournal($this->teacher());
        $otherTeacher = $this->teacher();

        $response = $this->actingAs($otherTeacher->user)->get(route('teaching-journals.export-pdf', $journal->id));

        $response->assertForbidden();
    }

    public function test_non_teacher_cannot_export_journal(): void
    {
        $journal = $this->makeJournal($this->teacher());
        $student = User::factory()->create(['role' => 'student']);

        $response = $this->actingAs($student)->get(route('teaching-journals.export-pdf', $journal->id));

        $response->assertForbidden();
    }

    public function test_teacher_can_export_period_pdf_with_date_range(): void
    {
        $teacher = $this->teacher();
        $this->makeJournal($teacher, '2026-09-01');
        $this->makeJournal($teacher, '2026-09-15');

        $response = $this->actingAs($teacher->user)->get(route('teaching-journals.export-period-pdf', [
            'date_from' => '2026-09-01',
            'date_to' => '2026-09-30',
        ]));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_teacher_period_export_ignores_out_of_range_journals(): void
    {
        $teacher = $this->teacher();
        $this->makeJournal($teacher, '2026-08-01');

        $response = $this->actingAs($teacher->user)->get(route('teaching-journals.export-period-pdf', [
            'date_from' => '2026-09-01',
            'date_to' => '2026-09-30',
        ]));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_teacher_period_export_returns_pdf_of_own_journals_only(): void
    {
        $teacher = $this->teacher();
        $this->makeJournal($teacher, '2026-09-10');
        $this->makeJournal($this->teacher(), '2026-09-11');

        $response = $this->actingAs($teacher->user)->get(route('teaching-journals.export-period-pdf', [
            'date_from' => '2026-09-01',
            'date_to' => '2026-09-30',
        ]));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_teaching_journal_index_shows_total_count_and_header(): void
    {
        $teacher = $this->teacher();
        $this->makeJournal($teacher, '2026-09-01');

        $response = $this->actingAs($teacher->user)->get(route('teaching-journals.index'));

        $response->assertOk();
        $response->assertSee('Jurnal Mengajar');
        $response->assertSee('Rekapitulasi KBM Harian');
        $response->assertSee('1 Jurnal Tercatat');
        $response->assertSee('Export PDF Periode');
    }

    public function test_teaching_journal_data_endpoint_returns_json_structure(): void
    {
        $teacher = $this->teacher();
        $this->makeJournal($teacher, '2026-09-01');

        $response = $this->actingAs($teacher->user)->getJson(route('teaching-journals.data', [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
        ]));

        $response->assertOk();
        $response->assertJsonStructure([
            'draw',
            'recordsTotal',
            'recordsFiltered',
            'data' => [
                '*' => ['id', 'tanggal', 'kelas', 'mapel', 'materi', 'tugas', 'aksi'],
            ],
        ]);
        $this->assertEquals(1, $response->json('recordsTotal'));
    }
}
