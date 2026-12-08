<?php

namespace Tests\Feature\Api;

use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\ClassRoom;
use App\Models\Student;
use App\Models\StudentPoint;
use App\Models\StudentReward;
use App\Models\User;
use App\Models\Violation;
use App\Models\ViolationCategory;
use Database\Seeders\RewardCategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParentAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_search_students_by_name_with_minimum_three_characters(): void
    {
        $class = ClassRoom::factory()->create(['name' => 'X TKJ 1']);
        Student::factory()->create([
            'full_name' => 'Ahmad Dani Pratama',
            'class_id' => $class->id,
            'parent_phone' => '081234567890',
        ]);
        Student::factory()->create([
            'full_name' => 'Budi Santoso',
            'class_id' => $class->id,
            'parent_phone' => '081298765432',
        ]);

        // Search with less than 3 chars should return empty data
        $response = $this->getJson('/api/v1/parent/students/search?q=Ah');
        $response->assertOk()
            ->assertJson([
                'success' => true,
                'data' => [],
            ]);

        // Search with 3 or more chars
        $response = $this->getJson('/api/v1/parent/students/search?q=Ahmad');
        $response->assertOk()
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.full_name', 'Ahmad Dani Pratama')
            ->assertJsonPath('data.0.class_name', 'X TKJ 1');
    }

    public function test_verify_access_succeeds_with_normalized_phone_and_detects_sibling(): void
    {
        $class = ClassRoom::factory()->create(['name' => 'X TKJ 1']);

        // Student 1 (Kakak) with phone format 0812-3456-7890
        $student1 = Student::factory()->create([
            'full_name' => 'Ahmad Dani Pratama',
            'class_id' => $class->id,
            'parent_name' => 'Bapak Sutrisno',
            'parent_phone' => '0812-3456-7890',
        ]);

        // Student 2 (Adik) with same phone in format +6281234567890
        $student2 = Student::factory()->create([
            'full_name' => 'Siti Nurhaliza',
            'class_id' => $class->id,
            'parent_name' => 'Bapak Sutrisno',
            'parent_phone' => '+62 812 3456 7890',
        ]);

        // Verification using format '6281234567890'
        $response = $this->postJson('/api/v1/parent/verify-access', [
            'student_id' => $student1->id,
            'parent_phone' => '6281234567890',
        ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Verifikasi berhasil.',
            ])
            ->assertJsonStructure([
                'data' => [
                    'access_token',
                    'active_student' => ['id', 'full_name', 'class_name'],
                    'siblings',
                ],
            ]);

        // Sibling (Siti Nurhaliza) should be auto-detected
        $this->assertCount(1, $response->json('data.siblings'));
        $this->assertEquals($student2->id, $response->json('data.siblings.0.id'));
        $this->assertEquals('Siti Nurhaliza', $response->json('data.siblings.0.full_name'));
    }

    public function test_verify_access_fails_when_phone_does_not_match(): void
    {
        $student = Student::factory()->create([
            'full_name' => 'Ahmad Dani Pratama',
            'parent_phone' => '081234567890',
        ]);

        $response = $this->postJson('/api/v1/parent/verify-access', [
            'student_id' => $student->id,
            'parent_phone' => '089999999999',
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'success' => false,
            ]);
    }

    public function test_can_view_overview_with_valid_bearer_token(): void
    {
        $class = ClassRoom::factory()->create(['name' => 'X TKJ 1']);
        $student = Student::factory()->create([
            'full_name' => 'Ahmad Dani Pratama',
            'class_id' => $class->id,
            'parent_phone' => '081234567890',
        ]);

        $admin = User::factory()->create();
        $period = AcademicPeriod::factory()->create();

        Attendance::create([
            'student_id' => $student->id,
            'class_id' => $class->id,
            'academic_period_id' => $period->id,
            'date' => today(),
            'status' => 'hadir',
            'check_in_time' => now()->setTime(6, 45),
            'source' => 'gate_scan',
            'recorded_by' => $admin->id,
        ]);

        // Verify and get token
        $verifyRes = $this->postJson('/api/v1/parent/verify-access', [
            'student_id' => $student->id,
            'parent_phone' => '081234567890',
        ]);

        $token = $verifyRes->json('data.access_token');

        // Access overview
        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/parent/overview');

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'data' => [
                    'student' => [
                        'id' => $student->id,
                        'full_name' => 'Ahmad Dani Pratama',
                    ],
                    'today_attendance' => [
                        'status' => 'hadir',
                    ],
                ],
            ]);
    }

    public function test_can_view_attendances_and_violations(): void
    {
        $class = ClassRoom::factory()->create(['name' => 'X TKJ 1']);
        $student = Student::factory()->create([
            'full_name' => 'Ahmad Dani Pratama',
            'class_id' => $class->id,
            'parent_phone' => '081234567890',
        ]);

        $category = ViolationCategory::create([
            'code' => 'KRP',
            'name' => 'Kerapian',
            'point_value' => 5,
        ]);

        $admin = User::factory()->create();
        $period = AcademicPeriod::factory()->create();

        Violation::create([
            'student_id' => $student->id,
            'academic_period_id' => $period->id,
            'violation_category_id' => $category->id,
            'reported_by' => $admin->id,
            'date' => today(),
            'description' => 'Tidak memakai dasi',
            'point_deducted' => 5,
            'status' => 'proses',
        ]);

        // Verify and get token
        $verifyRes = $this->postJson('/api/v1/parent/verify-access', [
            'student_id' => $student->id,
            'parent_phone' => '081234567890',
        ]);
        $token = $verifyRes->json('data.access_token');

        // Test Violations endpoint
        $resViolations = $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/parent/violations');

        $resViolations->assertOk()
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.description', 'Tidak memakai dasi');

        // Test Attendances endpoint
        $resAttendances = $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/parent/attendances?month='.now()->month.'&year='.now()->year);

        $resAttendances->assertOk()
            ->assertJson([
                'success' => true,
            ]);
    }

    public function test_can_switch_child_when_sharing_same_parent_phone(): void
    {
        $class = ClassRoom::factory()->create(['name' => 'X TKJ 1']);
        $student1 = Student::factory()->create([
            'full_name' => 'Ahmad Dani Pratama',
            'class_id' => $class->id,
            'parent_phone' => '081234567890',
        ]);
        $student2 = Student::factory()->create([
            'full_name' => 'Siti Nurhaliza',
            'class_id' => $class->id,
            'parent_phone' => '081234567890',
        ]);

        // Login as student 1
        $verifyRes = $this->postJson('/api/v1/parent/verify-access', [
            'student_id' => $student1->id,
            'parent_phone' => '081234567890',
        ]);
        $token = $verifyRes->json('data.access_token');

        // Switch to student 2
        $switchRes = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/v1/parent/switch-child', [
                'target_student_id' => $student2->id,
            ]);

        $switchRes->assertOk()
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonPath('data.active_student.id', $student2->id)
            ->assertJsonPath('data.active_student.full_name', 'Siti Nurhaliza');

        // Overview with new token should show student 2
        $newToken = $switchRes->json('data.access_token');
        $overviewRes = $this->withHeader('Authorization', 'Bearer '.$newToken)
            ->getJson('/api/v1/parent/overview');

        $overviewRes->assertOk()
            ->assertJsonPath('data.student.id', $student2->id);
    }

    public function test_on_time_attendance_automatically_creates_reward_and_increases_points_above_100(): void
    {
        $this->seed(RewardCategorySeeder::class);

        $academicYear = AcademicYear::factory()->create(['is_active' => true]);
        $academicPeriod = AcademicPeriod::factory()->create([
            'academic_year_id' => $academicYear->id,
            'is_current' => true,
        ]);
        $class = ClassRoom::factory()->create(['name' => 'X TKJ 1']);
        $recorder = User::factory()->create();

        $student = Student::factory()->create([
            'full_name' => 'Bintang Pratama',
            'class_id' => $class->id,
            'parent_phone' => '081234567890',
        ]);

        // Student creates an on-time check-in (status: hadir)
        $attendance = Attendance::create([
            'student_id' => $student->id,
            'class_id' => $class->id,
            'academic_period_id' => $academicPeriod->id,
            'date' => now()->toDateString(),
            'status' => 'hadir',
            'check_in_time' => now(),
            'recorded_by' => $recorder->id,
            'source' => 'rfid',
        ]);

        // Verify a StudentReward was automatically created by AttendanceObserver
        $this->assertDatabaseHas('student_rewards', [
            'student_id' => $student->id,
            'attendance_id' => $attendance->id,
            'point_awarded' => 2,
        ]);

        // Verify StudentPoint reflects 100 starting points + 2 reward = 102 (Uncapped!)
        $pointRecord = StudentPoint::where('student_id', $student->id)->first();
        $this->assertNotNull($pointRecord);
        $this->assertEquals(100, $pointRecord->starting_point);
        $this->assertEquals(2, $pointRecord->points_rewarded);
        $this->assertEquals(0, $pointRecord->points_deducted);
        $this->assertEquals(102, $pointRecord->remaining_point);
        $this->assertEquals('teladan', $pointRecord->level);
    }

    public function test_can_fetch_parent_overview_with_rewards_and_points_above_100(): void
    {
        $this->seed(RewardCategorySeeder::class);

        $academicYear = AcademicYear::factory()->create(['is_active' => true]);
        $academicPeriod = AcademicPeriod::factory()->create([
            'academic_year_id' => $academicYear->id,
            'is_current' => true,
        ]);
        $class = ClassRoom::factory()->create(['name' => 'X TKJ 1']);
        $recorder = User::factory()->create();

        $student = Student::factory()->create([
            'full_name' => 'Ahmad Dani Pratama',
            'class_id' => $class->id,
            'parent_phone' => '081234567890',
        ]);

        // Create on-time attendance via RFID
        Attendance::create([
            'student_id' => $student->id,
            'class_id' => $class->id,
            'academic_period_id' => $academicPeriod->id,
            'date' => now()->toDateString(),
            'status' => 'hadir',
            'check_in_time' => now(),
            'recorded_by' => $recorder->id,
            'source' => 'rfid',
        ]);

        $verifyRes = $this->postJson('/api/v1/parent/verify-access', [
            'student_id' => $student->id,
            'parent_phone' => '081234567890',
        ]);
        $token = $verifyRes->json('data.access_token');

        // Overview endpoint
        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/parent/overview');

        $response->assertOk()
            ->assertJsonPath('data.discipline_summary.points_rewarded', 2)
            ->assertJsonPath('data.discipline_summary.remaining_point', 102)
            ->assertJsonPath('data.discipline_summary.level', 'teladan')
            ->assertJsonCount(1, 'data.recent_rewards');

        // Rewards list endpoint
        $rewardsRes = $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/parent/rewards');

        $rewardsRes->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.point_awarded', 2);

        // Leaderboard endpoint
        $leaderboardRes = $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/parent/leaderboard');

        $leaderboardRes->assertOk()
            ->assertJsonPath('data.0.student_id', $student->id)
            ->assertJsonPath('data.0.remaining_point', 102);
    }
}
