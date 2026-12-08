<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\Exam;
use App\Models\ExamType;
use App\Models\Student;
use App\Models\StudentGrade;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use App\Services\GradeService;
use Database\Seeders\ExamTypeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherGradeTest extends TestCase
{
    use RefreshDatabase;

    public function test_grade_service_calculates_letter_grades_and_kkm_pass_fail(): void
    {
        $service = new GradeService;

        $this->assertEquals('A', $service->calculateLetterGrade(95));
        $this->assertEquals('B', $service->calculateLetterGrade(82));
        $this->assertEquals('C', $service->calculateLetterGrade(72));
        $this->assertEquals('D', $service->calculateLetterGrade(65));
    }

    public function test_grade_service_generates_csv_template_and_imports_grades(): void
    {
        $this->seed(ExamTypeSeeder::class);

        $academicYear = AcademicYear::factory()->create(['is_active' => true]);
        $academicPeriod = AcademicPeriod::factory()->create([
            'academic_year_id' => $academicYear->id,
            'is_current' => true,
        ]);
        $class = ClassRoom::factory()->create(['name' => 'X TKJ 1']);
        $subject = Subject::create(['name' => 'Matematika', 'code' => 'MTK', 'hours_per_week' => 4, 'is_active' => true]);
        $user = User::factory()->create();
        $teacher = Teacher::factory()->create(['user_id' => $user->id]);
        $examType = ExamType::where('code', 'UH')->first();

        $student1 = Student::factory()->create([
            'full_name' => 'Abizar Dwi Nugraha',
            'nis' => '1001',
            'class_id' => $class->id,
        ]);
        $student2 = Student::factory()->create([
            'full_name' => 'Budi Santoso',
            'nis' => '1002',
            'class_id' => $class->id,
        ]);

        $exam = Exam::create([
            'academic_period_id' => $academicPeriod->id,
            'class_id' => $class->id,
            'subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
            'exam_type_id' => $examType->id,
            'title' => 'Ujian Harian 1 - Aljabar',
            'passing_grade' => 75.0,
            'max_score' => 100.0,
            'status' => 'draft',
        ]);

        $service = new GradeService;

        // 1. Generate Template
        $csv = $service->generateCsvTemplate($exam);
        $this->assertStringContainsString('Abizar Dwi Nugraha', $csv);
        $this->assertStringContainsString('1001', $csv);

        // 2. Import Grades
        $rows = [
            ['nis' => '1001', 'score' => 88.5, 'notes' => 'Tuntas dengan baik'],
            ['nis' => '1002', 'score' => 68.0, 'notes' => 'Perlu remedial aljabar'],
        ];

        $result = $service->importGrades($exam, $rows);
        $this->assertEquals(2, $result['imported']);
        $this->assertCount(0, $result['errors']);

        // Check student 1 (Passed KKM >= 75)
        $grade1 = StudentGrade::where('exam_id', $exam->id)->where('student_id', $student1->id)->first();
        $this->assertNotNull($grade1);
        $this->assertEquals(88.5, $grade1->score);
        $this->assertTrue($grade1->is_passed);
        $this->assertEquals('B', $grade1->letter_grade);

        // Check student 2 (Failed KKM < 75)
        $grade2 = StudentGrade::where('exam_id', $exam->id)->where('student_id', $student2->id)->first();
        $this->assertNotNull($grade2);
        $this->assertEquals(68.0, $grade2->score);
        $this->assertFalse($grade2->is_passed);
        $this->assertEquals('D', $grade2->letter_grade);
    }

    public function test_parent_can_fetch_published_exam_grades(): void
    {
        $this->seed(ExamTypeSeeder::class);

        $academicYear = AcademicYear::factory()->create(['is_active' => true]);
        $academicPeriod = AcademicPeriod::factory()->create([
            'academic_year_id' => $academicYear->id,
            'is_current' => true,
        ]);
        $class = ClassRoom::factory()->create(['name' => 'X TKJ 1']);
        $subject = Subject::create(['name' => 'Bahasa Indonesia', 'code' => 'BIN', 'hours_per_week' => 3, 'is_active' => true]);
        $user = User::factory()->create();
        $teacher = Teacher::factory()->create(['user_id' => $user->id]);
        $examType = ExamType::where('code', 'UTS')->first();

        $student = Student::factory()->create([
            'full_name' => 'Ahmad Dani Pratama',
            'parent_phone' => '081234567890',
            'class_id' => $class->id,
        ]);

        $exam = Exam::create([
            'academic_period_id' => $academicPeriod->id,
            'class_id' => $class->id,
            'subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
            'exam_type_id' => $examType->id,
            'title' => 'UTS Semester Ganjil',
            'passing_grade' => 75.0,
            'status' => 'published',
        ]);

        $service = new GradeService;
        $service->saveGrade($exam, $student, 85.0, 'Sangat baik dalam menulis esai');

        // Verify Access as Parent
        $verifyRes = $this->postJson('/api/v1/parent/verify-access', [
            'student_id' => $student->id,
            'parent_phone' => '081234567890',
        ]);
        $token = $verifyRes->json('data.access_token');

        // Fetch Grades via Parent API
        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/parent/grades');

        $response->assertOk()
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.subject_name', 'Bahasa Indonesia')
            ->assertJsonPath('data.0.exam_type_code', 'UTS')
            ->assertJsonPath('data.0.score', 85)
            ->assertJsonPath('data.0.is_passed', true)
            ->assertJsonPath('data.0.letter_grade', 'B');
    }
}
