<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use App\Models\Violation;
use App\Models\ViolationCategory;
use App\Services\LateViolationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LateViolationServiceTest extends TestCase
{
    use RefreshDatabase;

    private function createLateCategory(): ViolationCategory
    {
        return ViolationCategory::create([
            'code' => 'TL',
            'name' => 'Terlambat',
            'severity' => 'ringan',
            'point_value' => 5,
            'is_late' => true,
            'is_active' => true,
        ]);
    }

    public function test_creates_violation_when_category_is_late(): void
    {
        $category = $this->createLateCategory();
        $student = Student::factory()->create();

        $service = app(LateViolationService::class);
        $violation = $service->handleLateAttendance($student, 15, 'RFID');

        $this->assertNotNull($violation);
        $this->assertEquals($student->id, $violation->student_id);
        $this->assertEquals($category->id, $violation->violation_category_id);
        $this->assertEquals(5, $violation->point_deducted);
        $this->assertEquals('tercatat', $violation->status);
        $this->assertStringContainsString('15 menit', $violation->description);
        $this->assertStringContainsString('RFID', $violation->description);
    }

    public function test_returns_null_when_no_late_category_exists(): void
    {
        ViolationCategory::create([
            'code' => 'NM',
            'name' => 'Non-Late',
            'severity' => 'ringan',
            'point_value' => 3,
            'is_late' => false,
            'is_active' => true,
        ]);

        $student = Student::factory()->create();

        $service = app(LateViolationService::class);
        $violation = $service->handleLateAttendance($student, 10);

        $this->assertNull($violation);
    }

    public function test_returns_null_when_late_category_is_inactive(): void
    {
        ViolationCategory::create([
            'code' => 'TL',
            'name' => 'Terlambat',
            'severity' => 'ringan',
            'point_value' => 5,
            'is_late' => true,
            'is_active' => false,
        ]);

        $student = Student::factory()->create();

        $service = app(LateViolationService::class);
        $violation = $service->handleLateAttendance($student, 10);

        $this->assertNull($violation);
    }

    public function test_prevents_duplicate_violations_on_same_day(): void
    {
        $category = $this->createLateCategory();
        $student = Student::factory()->create();

        $service = app(LateViolationService::class);

        $first = $service->handleLateAttendance($student, 10);
        $second = $service->handleLateAttendance($student, 20);

        $this->assertNotNull($first);
        $this->assertNull($second);
        $this->assertEquals(1, Violation::where('student_id', $student->id)->count());
    }

    public function test_uses_admin_user_as_reported_by(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = $this->createLateCategory();
        $student = Student::factory()->create();

        $service = app(LateViolationService::class);
        $violation = $service->handleLateAttendance($student, 15);

        $this->assertNotNull($violation);
        $this->assertEquals($admin->id, $violation->reported_by);
    }
}
