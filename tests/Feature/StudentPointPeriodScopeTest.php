<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\Role;
use App\Models\Student;
use App\Models\StudentPoint;
use App\Models\User;
use App\Models\Violation;
use App\Models\ViolationCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentPointPeriodScopeTest extends TestCase
{
    use RefreshDatabase;

    private function category(int $pointValue = 10, string $code = 'X'): ViolationCategory
    {
        return ViolationCategory::create([
            'code' => $code,
            'name' => 'Pelanggaran '.$code,
            'severity' => 'ringan',
            'point_value' => $pointValue,
            'is_active' => true,
        ]);
    }

    private function adminUser(): User
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin'], ['display_name' => 'Administrator']);
        $user = User::factory()->create();
        $user->roles()->attach($adminRole);

        return $user;
    }

    private function year(string $label, int $semester, string $start, string $end, bool $isActive = false): AcademicYear
    {
        return AcademicYear::factory()->create([
            'year_label' => $label,
            'semester' => $semester,
            'start_date' => $start,
            'end_date' => $end,
            'is_active' => $isActive,
        ]);
    }

    /**
     * A student placed in a class of the given year.
     *
     * ClassRoomFactory creates its own academic year, so a bare
     * Student::factory() would add an extra period with random dates that
     * AcademicYear::findForDate() could pick up and blur these assertions.
     */
    private function studentIn(AcademicYear $year): Student
    {
        $classRoom = ClassRoom::factory()->create(['academic_year_id' => $year->id]);

        return Student::factory()->create(['class_id' => $classRoom->id]);
    }

    private function violation(Student $student, ViolationCategory $category, string $date, User $reporter): Violation
    {
        return Violation::create([
            'student_id' => $student->id,
            'violation_category_id' => $category->id,
            'reported_by' => $reporter->id,
            'date' => $date,
            'point_deducted' => $category->point_value,
            'description' => 'test',
            'status' => 'tercatat',
        ]);
    }

    private function totalFor(Student $student, AcademicYear $year): int
    {
        return (int) StudentPoint::where('student_id', $student->id)
            ->where('academic_year_id', $year->id)
            ->value('total_point');
    }

    public function test_violation_is_attached_to_the_year_holding_its_date(): void
    {
        $reporter = $this->adminUser();
        $first = $this->year('2025/2026', 1, '2025-07-07', '2025-12-19');
        $second = $this->year('2026/2027', 2, '2026-01-05', '2026-06-30', isActive: true);

        $violation = $this->violation(
            $this->studentIn($first),
            $this->category(),
            '2025-09-01',
            $reporter
        );

        $this->assertSame($first->id, $violation->academic_year_id);
        $this->assertNotSame($second->id, $violation->academic_year_id);
    }

    public function test_points_are_stored_against_the_violation_year_not_the_active_year(): void
    {
        $reporter = $this->adminUser();
        $old = $this->year('2025/2026', 1, '2025-07-07', '2025-12-19');
        $this->year('2026/2027', 1, '2026-07-13', '2026-12-18', isActive: true);

        $student = $this->studentIn($old);
        $this->violation($student, $this->category(10), '2025-09-01', $reporter);

        $this->assertDatabaseHas('student_points', [
            'student_id' => $student->id,
            'academic_year_id' => $old->id,
            'total_point' => 10,
        ]);
    }

    public function test_deleting_a_historic_violation_does_not_touch_the_current_year_total(): void
    {
        $reporter = $this->adminUser();
        $old = $this->year('2025/2026', 1, '2025-07-07', '2025-12-19');
        $current = $this->year('2026/2027', 1, '2026-07-13', '2026-12-18', isActive: true);

        $student = $this->studentIn($old);
        $historic = $this->violation($student, $this->category(10, 'A'), '2025-09-01', $reporter);
        $this->violation($student, $this->category(7, 'B'), '2026-08-01', $reporter);

        $this->assertSame(7, $this->totalFor($student, $current));

        $historic->delete();

        $this->assertSame(7, $this->totalFor($student, $current), 'Current year total must be untouched.');
        $this->assertSame(0, $this->totalFor($student, $old));
    }

    public function test_editing_the_date_moves_the_points_between_periods(): void
    {
        $reporter = $this->adminUser();
        $old = $this->year('2025/2026', 1, '2025-07-07', '2025-12-19');
        $current = $this->year('2026/2027', 1, '2026-07-13', '2026-12-18', isActive: true);

        $student = $this->studentIn($old);
        $violation = $this->violation($student, $this->category(10), '2025-09-01', $reporter);

        $violation->update(['date' => '2026-08-01']);

        $this->assertSame($current->id, $violation->fresh()->academic_year_id);
        $this->assertSame(0, $this->totalFor($student, $old));
        $this->assertSame(10, $this->totalFor($student, $current));
    }

    public function test_changing_the_student_recalculates_both_students(): void
    {
        $reporter = $this->adminUser();
        $year = $this->year('2026/2027', 1, '2026-07-13', '2026-12-18', isActive: true);

        $originalStudent = $this->studentIn($year);
        $newStudent = $this->studentIn($year);

        $violation = $this->violation($originalStudent, $this->category(15), '2026-08-01', $reporter);

        $violation->update(['student_id' => $newStudent->id]);

        $this->assertSame(0, $this->totalFor($originalStudent, $year));
        $this->assertSame(15, $this->totalFor($newStudent, $year));
    }

    public function test_violation_outside_every_academic_year_is_not_counted(): void
    {
        $reporter = $this->adminUser();
        $year = $this->year('2026/2027', 1, '2026-07-13', '2026-12-18', isActive: true);

        $student = $this->studentIn($year);
        $violation = $this->violation($student, $this->category(10), '2024-01-15', $reporter);

        $this->assertNull($violation->academic_year_id);
        $this->assertDatabaseMissing('student_points', ['student_id' => $student->id]);
    }

    public function test_level_threshold_is_applied_against_the_same_period(): void
    {
        $reporter = $this->adminUser();
        $year = $this->year('2026/2027', 1, '2026-07-13', '2026-12-18', isActive: true);

        $student = $this->studentIn($year);
        $this->violation($student, $this->category(30, 'A'), '2026-08-01', $reporter);

        $point = StudentPoint::where('student_id', $student->id)
            ->where('academic_year_id', $year->id)
            ->first();

        $this->assertSame('peringatan', $point->level);
    }

    public function test_find_for_date_resolves_the_containing_period(): void
    {
        $ganjil = $this->year('2026/2027', 1, '2026-07-13', '2026-12-18');
        $this->year('2026/2027', 2, '2027-01-05', '2027-06-25');

        $this->assertSame($ganjil->id, AcademicYear::findForDate('2026-08-01')?->id);
        $this->assertTrue($ganjil->containsDate('2026-12-18'));
        $this->assertFalse($ganjil->containsDate('2027-01-05'));
        $this->assertNull(AcademicYear::findForDate('2024-01-15'));
    }

    public function test_overlapping_periods_resolve_to_the_narrower_one(): void
    {
        $wholeYear = $this->year('2026/2027', 1, '2026-01-01', '2026-12-31');
        $semester = $this->year('2026/2027', 2, '2026-07-13', '2026-12-18');

        $this->assertSame($semester->id, AcademicYear::findForDate('2026-08-01')?->id);
        $this->assertSame($wholeYear->id, AcademicYear::findForDate('2026-03-01')?->id);
    }

    public function test_rebuild_command_recomputes_totals(): void
    {
        $reporter = $this->adminUser();
        $year = $this->year('2026/2027', 1, '2026-07-13', '2026-12-18', isActive: true);

        $student = $this->studentIn($year);
        $this->violation($student, $this->category(10, 'A'), '2026-08-01', $reporter);
        $this->violation($student, $this->category(5, 'B'), '2026-08-02', $reporter);

        StudentPoint::where('student_id', $student->id)->update(['total_point' => 999]);

        $this->artisan('points:rebuild')->assertSuccessful();

        $this->assertSame(15, $this->totalFor($student, $year));
    }

    public function test_rebuild_command_warns_about_untracked_violations(): void
    {
        $reporter = $this->adminUser();
        $year = $this->year('2026/2027', 1, '2026-07-13', '2026-12-18', isActive: true);

        $this->violation($this->studentIn($year), $this->category(), '2024-01-15', $reporter);

        $this->artisan('points:rebuild')
            ->expectsOutputToContain('outside every academic year')
            ->assertSuccessful();
    }
}
