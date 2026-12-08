<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\Exam;
use App\Models\ExamType;
use App\Models\Role;
use App\Models\Student;
use App\Models\StudentGrade;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Database\Seeders\RolesTableSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class TeacherGradesAndExamTypesServerSideTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $teacherUser;

    protected Teacher $teacher;

    protected AcademicPeriod $period;

    protected ClassRoom $classRoom;

    protected Subject $subject;

    protected ExamType $examType;

    protected Exam $exam;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesTableSeeder::class);

        $year = AcademicYear::factory()->create(['is_active' => true]);
        $this->period = AcademicPeriod::factory()->create([
            'academic_year_id' => $year->id,
            'is_current' => true,
        ]);

        $adminRole = Role::where('name', 'admin')->first() ?? Role::create([
            'id' => Str::uuid()->toString(),
            'name' => 'admin',
            'display_name' => 'Administrator',
        ]);

        $teacherRole = Role::where('name', 'teacher')->first() ?? Role::create([
            'id' => Str::uuid()->toString(),
            'name' => 'teacher',
            'display_name' => 'Guru',
        ]);

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'role_id' => $adminRole->id,
        ]);
        $this->admin->roles()->sync([$adminRole->id]);

        $this->teacherUser = User::factory()->create([
            'name' => 'Budi Santoso, S.Pd',
            'role' => 'teacher',
            'role_id' => $teacherRole->id,
        ]);
        $this->teacherUser->roles()->sync([$teacherRole->id]);

        $this->teacher = Teacher::create([
            'user_id' => $this->teacherUser->id,
            'nip' => '198501012010011001',
            'phone' => '08123456789',
        ]);

        $this->classRoom = ClassRoom::factory()->create([
            'name' => 'X RPL 1',
            'academic_period_id' => $this->period->id,
        ]);

        $this->subject = Subject::create([
            'code' => 'PROG-WEB',
            'name' => 'Pemrograman Web',
            'hours_per_week' => 4,
            'is_active' => true,
        ]);

        $this->examType = ExamType::create([
            'code' => 'UH',
            'name' => 'Ulangan Harian Formatif',
            'weight_percentage' => 25,
            'description' => 'Penilaian harian materi dasar',
            'is_active' => true,
        ]);

        $this->exam = Exam::create([
            'academic_period_id' => $this->period->id,
            'class_id' => $this->classRoom->id,
            'subject_id' => $this->subject->id,
            'teacher_id' => $this->teacher->id,
            'exam_type_id' => $this->examType->id,
            'title' => 'Ulangan Harian 1 HTML & CSS',
            'exam_date' => now()->toDateString(),
            'passing_grade' => 75,
            'max_score' => 100,
            'description' => 'Materi HTML struktur dan Tailwind CSS dasar',
            'status' => 'published',
        ]);

        $student = Student::factory()->create([
            'class_id' => $this->classRoom->id,
            'full_name' => 'Citra Lestari',
        ]);

        StudentGrade::create([
            'exam_id' => $this->exam->id,
            'student_id' => $student->id,
            'score' => 88,
            'notes' => 'Sangat baik',
        ]);
    }

    public function test_exam_types_index_page_loads_with_overview_cards_and_datatable(): void
    {
        $response = $this->actingAs($this->admin)->get(route('exam-types.index'));

        $response->assertStatus(200);
        $response->assertSee('Master Jenis Ujian');
        $response->assertSee('Total Jenis Ujian');
        $response->assertSee('examTypesTable');
        $response->assertSee(route('exam-types.data'));
    }

    public function test_exam_types_serverside_data_endpoint(): void
    {
        $response = $this->actingAs($this->admin)->getJson(route('exam-types.data', [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
            'search' => ['value' => 'Formatif'],
        ]));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'draw',
            'recordsTotal',
            'recordsFiltered',
            'data',
        ]);

        $this->assertEquals(1, $response->json('recordsTotal'));
        $this->assertEquals(1, $response->json('recordsFiltered'));
        $this->assertStringContainsString('UH', $response->json('data.0.1'));
        $this->assertStringContainsString('Ulangan Harian Formatif', $response->json('data.0.2'));
    }

    public function test_teacher_grades_index_page_loads_with_overview_cards_and_datatable(): void
    {
        $response = $this->actingAs($this->teacherUser)->get(route('teacher.grades.index'));

        $response->assertStatus(200);
        $response->assertSee('Upload Nilai Ujian');
        $response->assertSee('Total Sesi Ujian');
        $response->assertSee('teacherGradesTable');
        $response->assertSee(route('teacher.grades.data'));
    }

    public function test_teacher_grades_serverside_data_endpoint(): void
    {
        $response = $this->actingAs($this->teacherUser)->getJson(route('teacher.grades.data', [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
            'search' => ['value' => 'HTML'],
        ]));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'draw',
            'recordsTotal',
            'recordsFiltered',
            'data',
        ]);

        $this->assertEquals(1, $response->json('recordsTotal'));
        $this->assertEquals(1, $response->json('recordsFiltered'));
        $this->assertStringContainsString('Ulangan Harian 1 HTML', $response->json('data.0.1'));
        $this->assertStringContainsString('Pemrograman Web', $response->json('data.0.2'));
        $this->assertStringContainsString('X RPL 1', $response->json('data.0.3'));
        $this->assertStringContainsString('1 Siswa', $response->json('data.0.6'));
        $this->assertStringContainsString('Terbit', $response->json('data.0.7'));
    }

    public function test_teacher_grades_data_filtering(): void
    {
        // Filter by class_id
        $response = $this->actingAs($this->teacherUser)->getJson(route('teacher.grades.data', [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
            'class_id' => $this->classRoom->id,
        ]));

        $response->assertStatus(200);
        $this->assertEquals(1, $response->json('recordsFiltered'));

        // Filter by non-existent status
        $responseDraft = $this->actingAs($this->teacherUser)->getJson(route('teacher.grades.data', [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
            'status' => 'draft',
        ]));

        $responseDraft->assertStatus(200);
        $this->assertEquals(0, $responseDraft->json('recordsFiltered'));
    }

    public function test_teacher_grades_show_page_loads_with_overview_cards_and_datatable(): void
    {
        $response = $this->actingAs($this->teacherUser)->get(route('teacher.grades.show', $this->exam->id));

        $response->assertStatus(200);
        $response->assertSee('Total Siswa Kelas');
        $response->assertSee('Tuntas');
        $response->assertSee('Remedial');
        $response->assertSee('Rata-rata Nilai');
        $response->assertSee('examStudentGradesTable');
        $response->assertSee(route('teacher.grades.detail.data', $this->exam->id));
    }

    public function test_teacher_grades_detail_serverside_data_endpoint(): void
    {
        $response = $this->actingAs($this->teacherUser)->getJson(route('teacher.grades.detail.data', [
            'id' => $this->exam->id,
            'draw' => 1,
            'start' => 0,
            'length' => 10,
        ]));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'draw',
            'recordsTotal',
            'recordsFiltered',
            'data',
        ]);

        $this->assertEquals(1, $response->json('recordsTotal'));
        $this->assertEquals(1, $response->json('recordsFiltered'));
        $this->assertStringContainsString('Citra Lestari', $response->json('data.0.2'));
        $this->assertStringContainsString('88', $response->json('data.0.3'));
        $this->assertStringContainsString('Tuntas', $response->json('data.0.4'));
    }

    public function test_teacher_grades_create_page_loads_without_jsx_comments(): void
    {
        $response = $this->actingAs($this->teacherUser)->get(route('teacher.grades.create'));

        $response->assertStatus(200);
        $response->assertSee('Buat Sesi Ujian Baru');
        $response->assertSee('Lanjut ke Input / Upload Nilai');
        $response->assertDontSee('{/*');
        $response->assertDontSee('*/}');
    }

    public function test_teacher_grades_edit_page_loads_with_exam_data(): void
    {
        $response = $this->actingAs($this->teacherUser)->get(route('teacher.grades.edit', $this->exam->id));

        $response->assertStatus(200);
        $response->assertSee('Edit Sesi Ujian');
        $response->assertSee('Simpan Perubahan Sesi');
        $response->assertSee($this->exam->title);
        $response->assertDontSee('{/*');
        $response->assertDontSee('*/}');
    }

    public function test_teacher_can_update_exam_session_and_recalculates_pass_fail(): void
    {
        $response = $this->actingAs($this->teacherUser)->put(route('teacher.grades.update', $this->exam->id), [
            'academic_period_id' => $this->period->id,
            'class_id' => $this->classRoom->id,
            'subject_id' => $this->subject->id,
            'exam_type_id' => $this->examType->id,
            'title' => 'Ulangan Harian 1 HTML & CSS - Update Revisi',
            'passing_grade' => 90, // KKM dinaikkan menjadi 90 (skor siswa 88 kini menjadi tidak tuntas)
            'exam_date' => now()->toDateString(),
            'description' => 'Materi telah diperbarui',
        ]);

        $response->assertRedirect(route('teacher.grades.show', $this->exam->id));

        $this->exam->refresh();
        $this->assertEquals('Ulangan Harian 1 HTML & CSS - Update Revisi', $this->exam->title);
        $this->assertEquals(90, $this->exam->passing_grade);

        $grade = StudentGrade::where('exam_id', $this->exam->id)->first();
        $this->assertFalse((bool) $grade->is_passed); // 88 < 90
    }

    public function test_other_teacher_cannot_update_unowned_exam(): void
    {
        $otherUser = User::factory()->create();
        $teacherRole = Role::where('name', 'teacher')->first();
        $otherUser->roles()->sync([$teacherRole->id]);
        Teacher::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->actingAs($otherUser)->get(route('teacher.grades.edit', $this->exam->id));
        $response->assertStatus(403);

        $updateResponse = $this->actingAs($otherUser)->put(route('teacher.grades.update', $this->exam->id), [
            'academic_period_id' => $this->period->id,
            'class_id' => $this->classRoom->id,
            'subject_id' => $this->subject->id,
            'exam_type_id' => $this->examType->id,
            'title' => 'Hacked Title',
            'passing_grade' => 80,
        ]);
        $updateResponse->assertStatus(403);
    }
}
