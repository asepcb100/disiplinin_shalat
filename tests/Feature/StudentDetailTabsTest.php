<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\Exam;
use App\Models\ExamType;
use App\Models\RewardCategory;
use App\Models\Role;
use App\Models\Sanction;
use App\Models\Student;
use App\Models\StudentGrade;
use App\Models\StudentReward;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use App\Models\Violation;
use App\Models\ViolationCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentDetailTabsTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin'], ['display_name' => 'Administrator']);
        $user = User::factory()->create();
        $user->roles()->attach($adminRole);

        return $user;
    }

    public function test_student_detail_page_renders_empty_state_when_no_violations_or_sanctions(): void
    {
        $user = $this->adminUser();
        $student = Student::factory()->create([
            'full_name' => 'Budi Santoso',
            'nis' => '12345',
        ]);

        $response = $this->actingAs($user)->get(route('students.show', $student));

        $response->assertOk();
        $response->assertSee('Pelanggaran (0)');
        $response->assertSee('Sanksi / Pembinaan (0)');
        $response->assertSee('Belum ada riwayat pelanggaran.');
        $response->assertSee('Belum ada riwayat pembinaan / sanksi.');
        $response->assertDontSee('Modul Pelanggaran belum ditampilkan di tampilan detail ini.');
        $response->assertDontSee('Modul Pembinaan belum ditampilkan di tampilan detail ini.');
    }

    public function test_student_detail_page_displays_violations_and_sanctions_when_present(): void
    {
        $user = $this->adminUser();
        $year = AcademicYear::factory()->forYear('2026/2027')->create();
        $period = AcademicPeriod::factory()->forYear($year, 1)->create([
            'start_date' => now()->subMonth(),
            'end_date' => now()->addMonths(5),
            'is_current' => true,
        ]);

        $student = Student::factory()->create([
            'full_name' => 'Siti Rahma',
            'nis' => '54321',
        ]);

        $category = ViolationCategory::create([
            'code' => 'TERLM',
            'name' => 'Terlambat Masuk Sekolah',
            'severity' => 'ringan',
            'point_value' => 5,
            'is_active' => true,
        ]);

        $violation = Violation::create([
            'student_id' => $student->id,
            'violation_category_id' => $category->id,
            'reported_by' => $user->id,
            'academic_period_id' => $period->id,
            'date' => now()->toDateString(),
            'point_deducted' => 5,
            'description' => 'Terlambat 15 menit saat upacara',
            'status' => 'tercatat',
        ]);

        $sanction = Sanction::create([
            'student_id' => $student->id,
            'violation_id' => $violation->id,
            'sanction_type' => 'teguran_lisan',
            'sanction_date' => now()->toDateString(),
            'handled_by' => $user->id,
            'notes' => 'Diberikan pengarahan dan nasihat kedisiplinan',
            'status' => 'selesai',
        ]);

        $response = $this->actingAs($user)->get(route('students.show', $student));

        $response->assertOk();
        $response->assertSee('Pelanggaran (1)');
        $response->assertSee('Sanksi / Pembinaan (1)');
        $response->assertSee('Terlambat Masuk Sekolah');
        $response->assertSee('Terlambat 15 menit saat upacara');
        $response->assertSee('-5 pts');
        $response->assertSee('Teguran Lisan');
        $response->assertSee('Diberikan pengarahan dan nasihat kedisiplinan');
        $response->assertDontSee('Modul Pelanggaran belum ditampilkan di tampilan detail ini.');
        $response->assertDontSee('Modul Pembinaan belum ditampilkan di tampilan detail ini.');
    }

    public function test_student_detail_page_displays_rewards_and_grades_when_present(): void
    {
        $user = $this->adminUser();
        $year = AcademicYear::factory()->forYear('2026/2027')->create();
        $period = AcademicPeriod::factory()->forYear($year, 1)->create([
            'start_date' => now()->subMonth(),
            'end_date' => now()->addMonths(5),
            'is_current' => true,
        ]);

        $student = Student::factory()->create([
            'full_name' => 'Dimas Anggara',
            'nis' => '998877',
        ]);

        // Reward
        $rewardCategory = RewardCategory::create([
            'code' => 'JUARA1',
            'name' => 'Juara 1 Lomba Cerdas Cermat',
            'point_value' => 25,
            'is_active' => true,
        ]);

        StudentReward::create([
            'student_id' => $student->id,
            'academic_period_id' => $period->id,
            'reward_category_id' => $rewardCategory->id,
            'point_awarded' => 25,
            'date' => now()->toDateString(),
            'notes' => 'Meraih medali emas tingkat provinsi',
            'awarded_by' => $user->id,
        ]);

        // Exam & Grade
        $teacher = Teacher::factory()->create(['user_id' => $user->id]);
        $subject = Subject::factory()->create(['name' => 'Matematika Peminatan']);
        $examType = ExamType::create([
            'name' => 'Penilaian Tengah Semester',
            'code' => 'PTS',
            'is_active' => true,
        ]);

        $exam = Exam::create([
            'academic_period_id' => $period->id,
            'class_id' => $student->class_id,
            'subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
            'exam_type_id' => $examType->id,
            'title' => 'PTS Matematika Gasal',
            'exam_date' => now()->toDateString(),
            'passing_grade' => 75,
            'max_score' => 100,
            'status' => 'published',
        ]);

        StudentGrade::create([
            'exam_id' => $exam->id,
            'student_id' => $student->id,
            'score' => 92.5,
            'final_score' => 92.5,
            'letter_grade' => 'A',
            'is_passed' => true,
            'is_remedial' => false,
            'teacher_notes' => 'Prestasi belajar sangat memuaskan',
        ]);

        $response = $this->actingAs($user)->get(route('students.show', $student));

        $response->assertOk();
        $response->assertSee('Reward (1)');
        $response->assertSee('Nilai Siswa (1)');
        $response->assertSee('Modal Poin Awal');
        $response->assertSee('Total Poin Siswa');
        $response->assertSee('Saldo Poin Berjalan');
        $response->assertSee('+25');
        $response->assertSeeText('125 Pts');
        $response->assertSee('Juara 1 Lomba Cerdas Cermat');
        $response->assertSee('Meraih medali emas tingkat provinsi');
        $response->assertSee('PTS Matematika Gasal');
        $response->assertSee('Matematika Peminatan');
        $response->assertSee('92.5');
        $response->assertSee('Prestasi belajar sangat memuaskan');
    }
}
