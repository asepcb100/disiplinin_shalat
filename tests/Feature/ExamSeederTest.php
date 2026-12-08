<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\Exam;
use App\Models\Student;
use App\Models\StudentGrade;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Database\Seeders\ExamSeeder;
use Database\Seeders\ExamTypeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExamSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_exam_seeder_populates_exams_and_student_grades(): void
    {
        // 1. Setup base prerequisites
        $year = AcademicYear::factory()->create(['is_active' => true]);
        $period = AcademicPeriod::factory()->create([
            'academic_year_id' => $year->id,
            'is_current' => true,
        ]);

        $teacherUser = User::factory()->create();
        $teacher = Teacher::factory()->create(['user_id' => $teacherUser->id]);

        $class = ClassRoom::factory()->create([
            'academic_period_id' => $period->id,
            'name' => 'X-RPL-1',
        ]);

        $students = Student::factory()->count(5)->create([
            'class_id' => $class->id,
        ]);

        $subject = Subject::create([
            'code' => 'MTK',
            'name' => 'Matematika',
            'hours_per_week' => 4,
            'color_hex' => '#3B82F6',
        ]);

        // Run ExamTypeSeeder and ExamSeeder
        $this->seed(ExamTypeSeeder::class);
        $this->seed(ExamSeeder::class);

        // Verify ExamTypes exist
        $this->assertDatabaseHas('exam_types', ['code' => 'UH']);
        $this->assertDatabaseHas('exam_types', ['code' => 'UTS']);

        // Verify Exams were created
        $this->assertGreaterThan(0, Exam::count());
        $exam = Exam::where('class_id', $class->id)->first();
        $this->assertNotNull($exam);
        $this->assertEquals($period->id, $exam->academic_period_id);
        $this->assertEquals('published', $exam->status);

        // Verify StudentGrades were seeded
        $this->assertGreaterThan(0, StudentGrade::count());
        $studentGrade = StudentGrade::where('exam_id', $exam->id)->first();
        $this->assertNotNull($studentGrade);
        $this->assertNotNull($studentGrade->score);
        $this->assertNotNull($studentGrade->letter_grade);
        $this->assertNotNull($studentGrade->teacher_notes);

        // Idempotency check: running seed again should not duplicate records
        $initialExamCount = Exam::count();
        $initialGradeCount = StudentGrade::count();

        $this->seed(ExamSeeder::class);

        $this->assertEquals($initialExamCount, Exam::count());
        $this->assertEquals($initialGradeCount, StudentGrade::count());
    }
}
