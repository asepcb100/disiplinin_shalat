<?php

namespace Tests\Feature\Api;

use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\ClassRoom;
use App\Models\RewardCategory;
use App\Models\Sanction;
use App\Models\Schedule;
use App\Models\ScheduleEntry;
use App\Models\Scholarship;
use App\Models\Student;
use App\Models\StudentCard;
use App\Models\StudentReward;
use App\Models\StudentScholarship;
use App\Models\User;
use App\Models\Violation;
use App\Models\ViolationCategory;
use App\Services\StudentPointService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentApiTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Student $student;

    private AcademicYear $year;

    private AcademicPeriod $period;

    private ClassRoom $classRoom;

    protected function setUp(): void
    {
        parent::setUp();

        $this->year = AcademicYear::factory()->forYear('2026/2027')->create(['is_active' => true]);
        $this->period = AcademicPeriod::factory()->forYear($this->year, 1)->create([
            'is_current' => true,
            'start_date' => '2026-07-01',
            'end_date' => '2026-12-31',
        ]);
        $this->classRoom = ClassRoom::factory()->create(['academic_period_id' => $this->period->id]);

        $this->user = User::factory()->create(['role' => 'student']);
        $this->student = Student::factory()->create([
            'user_id' => $this->user->id,
            'class_id' => $this->classRoom->id,
            'nis' => '1001',
            'nisn' => '0061234567',
            'full_name' => 'Siswa Contoh',
            'date_of_birth' => '2008-05-10',
        ]);
    }

    private function login(string $identifier = '0061234567', string $dob = '2008-05-10'): string
    {
        $response = $this->postJson('/api/v1/student/login', [
            'identifier' => $identifier,
            'date_of_birth' => $dob,
        ]);

        $response->assertOk();

        return $response->json('data.token');
    }

    public function test_student_can_login_and_receives_token(): void
    {
        $response = $this->postJson('/api/v1/student/login', [
            'identifier' => '0061234567',
            'date_of_birth' => '2008-05-10',
            'device_name' => 'Pixel 8',
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.token_type', 'Bearer')
            ->assertJsonPath('data.student.nisn', '0061234567')
            ->assertJsonStructure([
                'data' => [
                    'token',
                    'user' => ['id', 'name', 'email'],
                    'student' => ['id', 'full_name', 'class_name'],
                ],
            ]);

        $this->assertNotEmpty($response->json('data.token'));
        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_id' => $this->user->id,
            'name' => 'Pixel 8',
        ]);
    }

    public function test_student_can_login_using_nis(): void
    {
        $token = $this->login('1001');

        $this->assertNotEmpty($token);
    }

    public function test_login_fails_with_wrong_date_of_birth(): void
    {
        $response = $this->postJson('/api/v1/student/login', [
            'identifier' => '0061234567',
            'date_of_birth' => '1999-01-01',
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors('date_of_birth');
    }

    public function test_login_fails_with_unknown_identifier(): void
    {
        $response = $this->postJson('/api/v1/student/login', [
            'identifier' => 'does-not-exist',
            'date_of_birth' => '2008-05-10',
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors('identifier');
    }

    public function test_me_requires_authentication(): void
    {
        $this->getJson('/api/v1/student/me')->assertStatus(401);
    }

    public function test_authenticated_student_can_get_me(): void
    {
        $token = $this->login();

        $this->withToken($token)
            ->getJson('/api/v1/student/me')
            ->assertOk()
            ->assertJsonPath('data.student.id', $this->student->id)
            ->assertJsonPath('data.student.full_name', 'Siswa Contoh');
    }

    public function test_logout_revokes_current_token(): void
    {
        $token = $this->login();

        $this->withToken($token)
            ->postJson('/api/v1/student/logout')
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_guest_cannot_access_student_data(): void
    {
        $this->getJson('/api/v1/student/dashboard')->assertStatus(401);
    }

    public function test_user_without_student_profile_gets_not_found(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $token = $teacher->createToken('test')->plainTextToken;

        $this->withToken($token)
            ->getJson('/api/v1/student/profile')
            ->assertStatus(404);
    }

    public function test_student_can_get_profile(): void
    {
        $token = $this->login();

        $this->withToken($token)
            ->getJson('/api/v1/student/profile')
            ->assertOk()
            ->assertJsonPath('data.student.nisn', '0061234567')
            ->assertJsonPath('data.student.class_id', $this->classRoom->id)
            ->assertJsonStructure(['data' => ['user', 'student', 'school' => ['name']]]);
    }

    public function test_student_can_update_profile(): void
    {
        $token = $this->login();

        $this->withToken($token)
            ->putJson('/api/v1/student/profile', [
                'name' => 'Nama Baru',
                'email' => 'siswa.baru@example.com',
                'nis' => '100999',
                'nisn' => '0067654321',
                'birthplace' => 'Cirebon',
                'date_of_birth' => '2008-05-10',
                'gender' => 'female',
                'parent_name' => 'Budi Santoso',
                'parent_phone' => '081234567890',
            ])
            ->assertOk()
            ->assertJsonPath('data.user.name', 'Nama Baru')
            ->assertJsonPath('data.student.nis', '100999');

        $this->assertSame('Nama Baru', $this->user->fresh()->name);
        $this->assertSame('100999', $this->student->fresh()->nis);
        $this->assertSame('081234567890', $this->student->fresh()->parent_phone);
    }

    public function test_student_can_get_dashboard(): void
    {
        $token = $this->login();

        $this->withToken($token)
            ->getJson('/api/v1/student/dashboard')
            ->assertOk()
            ->assertJsonPath('data.student.id', $this->student->id)
            ->assertJsonPath('data.discipline.remaining_point', 100)
            ->assertJsonStructure([
                'data' => [
                    'student',
                    'academic_period',
                    'discipline',
                    'rank',
                    'attendance',
                    'schedule_today',
                    'recent_violations',
                    'recent_rewards',
                    'scholarships',
                ],
            ]);
    }

    public function test_student_can_list_attendance_history(): void
    {
        Attendance::create([
            'student_id' => $this->student->id,
            'class_id' => $this->classRoom->id,
            'academic_period_id' => $this->period->id,
            'date' => now()->toDateString(),
            'status' => 'hadir',
            'check_in_time' => now()->setTime(7, 0),
            'source' => 'manual',
            'recorded_by' => $this->user->id,
        ]);

        $token = $this->login();

        $this->withToken($token)
            ->getJson('/api/v1/student/attendances')
            ->assertOk()
            ->assertJsonPath('data.0.status', 'hadir')
            ->assertJsonPath('meta.summary.hadir', 1)
            ->assertJsonPath('meta.total', 1);
    }

    public function test_attendance_today_returns_rule_and_locations(): void
    {
        $token = $this->login();

        $this->withToken($token)
            ->getJson('/api/v1/student/attendance-today')
            ->assertOk()
            ->assertJsonStructure(['data' => ['shift', 'today', 'rule', 'locations']]);
    }

    public function test_student_can_get_schedule_grouped_by_day(): void
    {
        $schedule = Schedule::factory()->create([
            'class_id' => $this->classRoom->id,
            'academic_period_id' => $this->period->id,
            'status' => 'published',
        ]);
        ScheduleEntry::factory()->create([
            'schedule_id' => $schedule->id,
            'day_of_week' => 1,
        ]);

        $token = $this->login();

        $this->withToken($token)
            ->getJson('/api/v1/student/schedules')
            ->assertOk()
            ->assertJsonPath('data.0.day_of_week', 1)
            ->assertJsonPath('data.0.day_name', 'Senin')
            ->assertJsonCount(1, 'data.0.entries');
    }

    public function test_student_can_list_violations(): void
    {
        $category = ViolationCategory::create([
            'code' => 'TERLAMBAT',
            'name' => 'Terlambat',
            'severity' => 'ringan',
            'point_value' => 5,
            'is_active' => true,
        ]);
        Violation::create([
            'student_id' => $this->student->id,
            'violation_category_id' => $category->id,
            'reported_by' => $this->user->id,
            'date' => now()->toDateString(),
            'academic_period_id' => $this->period->id,
            'point_deducted' => 5,
            'description' => 'Datang terlambat',
            'status' => 'dicatat',
        ]);

        $token = $this->login();

        $this->withToken($token)
            ->getJson('/api/v1/student/violations')
            ->assertOk()
            ->assertJsonPath('data.0.category', 'Terlambat')
            ->assertJsonPath('summary.points_deducted', 5)
            ->assertJsonPath('summary.remaining_point', 95);
    }

    public function test_student_can_list_sanctions(): void
    {
        $category = ViolationCategory::create([
            'code' => 'BERAT',
            'name' => 'Pelanggaran Berat',
            'severity' => 'berat',
            'point_value' => 25,
            'is_active' => true,
        ]);
        $violation = Violation::create([
            'student_id' => $this->student->id,
            'violation_category_id' => $category->id,
            'reported_by' => $this->user->id,
            'date' => now()->toDateString(),
            'academic_period_id' => $this->period->id,
            'point_deducted' => 25,
            'description' => 'Melanggar aturan',
            'status' => 'dicatat',
        ]);
        Sanction::create([
            'student_id' => $this->student->id,
            'violation_id' => $violation->id,
            'sanction_type' => 'teguran_lisan',
            'sanction_date' => now()->toDateString(),
            'handled_by' => $this->user->id,
            'status' => 'diproses',
            'notes' => 'Pembinaan awal',
        ]);

        $token = $this->login();

        $this->withToken($token)
            ->getJson('/api/v1/student/sanctions')
            ->assertOk()
            ->assertJsonPath('data.0.sanction_type', 'teguran_lisan')
            ->assertJsonPath('summary.pending', 1);
    }

    public function test_student_can_list_rewards(): void
    {
        $category = RewardCategory::create([
            'code' => 'PRESTASI',
            'name' => 'Prestasi Akademik',
            'point_value' => 10,
            'type' => 'achievement',
            'is_active' => true,
        ]);
        StudentReward::create([
            'student_id' => $this->student->id,
            'academic_period_id' => $this->period->id,
            'reward_category_id' => $category->id,
            'point_awarded' => 10,
            'date' => now()->toDateString(),
            'notes' => 'Juara kelas',
        ]);

        $token = $this->login();

        $this->withToken($token)
            ->getJson('/api/v1/student/rewards')
            ->assertOk()
            ->assertJsonPath('data.0.category', 'Prestasi Akademik')
            ->assertJsonPath('summary.total_records', 1);
    }

    public function test_student_can_list_scholarships(): void
    {
        $scholarship = Scholarship::factory()->create(['name' => 'Beasiswa Prestasi']);
        StudentScholarship::factory()->create([
            'student_id' => $this->student->id,
            'scholarship_id' => $scholarship->id,
            'academic_year_id' => $this->year->id,
            'amount' => 1500000,
            'received_date' => '2026-08-01',
        ]);

        $token = $this->login();

        $this->withToken($token)
            ->getJson('/api/v1/student/scholarships')
            ->assertOk()
            ->assertJsonPath('data.0.program', 'Beasiswa Prestasi')
            ->assertJsonPath('summary.total_amount', 1500000);
    }

    public function test_student_can_get_leaderboard_with_own_rank(): void
    {
        $pointService = app(StudentPointService::class);
        $pointService->initializeForStudent($this->student, $this->year);

        $otherUser = User::factory()->create(['role' => 'student']);
        $otherStudent = Student::factory()->create([
            'user_id' => $otherUser->id,
            'class_id' => $this->classRoom->id,
        ]);
        $otherPoint = $pointService->initializeForStudent($otherStudent, $this->year);
        $otherPoint->update(['remaining_point' => 120]);

        $token = $this->login();

        $this->withToken($token)
            ->getJson('/api/v1/student/leaderboard')
            ->assertOk()
            ->assertJsonPath('data.0.student_name', $otherStudent->full_name)
            ->assertJsonPath('meta.total_students', 2)
            ->assertJsonPath('meta.my_rank', 2);
    }

    public function test_student_can_get_digital_card(): void
    {
        StudentCard::factory()->create([
            'student_id' => $this->student->id,
            'academic_period_id' => $this->period->id,
            'status' => 'aktif',
        ]);

        $token = $this->login();

        $this->withToken($token)
            ->getJson('/api/v1/student/card')
            ->assertOk()
            ->assertJsonPath('data.card.status', 'aktif')
            ->assertJsonPath('data.card.is_active', true);
    }
}
