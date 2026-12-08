<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\Role;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\User;
use App\Services\SemesterPromotionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class SemesterPromotionTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin'], ['display_name' => 'Administrator']);
        $user = User::factory()->create();
        $user->roles()->attach($adminRole);

        return $user;
    }

    private function ganjil(): AcademicYear
    {
        return AcademicYear::factory()->ganjil()->forYear('2026/2027', 1)->create(['is_active' => true]);
    }

    private function classFor(AcademicYear $year, string $name, int $grade, ?string $major = null): ClassRoom
    {
        return ClassRoom::factory()->create([
            'academic_year_id' => $year->id,
            'name' => $name,
            'grade' => $grade,
            'major' => $major,
        ]);
    }

    public function test_promotion_moves_students_to_the_next_grade_class_and_updates_class_id(): void
    {
        $ganjil = $this->ganjil();
        $genap = AcademicYear::factory()->genap()->forYear('2026/2027', 2)->create();

        $sourceClass = $this->classFor($ganjil, 'X IPA 1', 10, 'IPA');
        $students = Student::factory()->count(3)->create(['class_id' => $sourceClass->id]);

        $summary = app(SemesterPromotionService::class)->promote($ganjil, $genap);

        $this->assertSame(3, $summary['promoted']);
        $this->assertSame(0, $summary['unassigned']);

        $promotedClass = ClassRoom::where('academic_year_id', $genap->id)->firstOrFail();

        $this->assertSame(11, $promotedClass->grade);
        $this->assertSame('IPA', $promotedClass->major);
        $this->assertNull($promotedClass->homeroom_teacher_id, 'Wali kelas harus dikosongkan di semester baru.');

        foreach ($students as $student) {
            $this->assertSame($promotedClass->id, $student->fresh()->class_id);

            $enrollment = StudentEnrollment::where('student_id', $student->id)
                ->where('academic_year_id', $genap->id)
                ->firstOrFail();

            $this->assertSame($promotedClass->id, $enrollment->class_room_id);
            $this->assertSame(11, $enrollment->grade);
            $this->assertTrue($enrollment->promoted);
            $this->assertSame($sourceClass->id, $enrollment->from_class_room_id);
        }
    }

    public function test_promotion_rejects_a_source_period_that_is_not_first_semester(): void
    {
        $source = AcademicYear::factory()->genap()->forYear('2026/2027', 2)->create();
        $target = AcademicYear::factory()->forYear('2027/2028', 1)->create();

        $this->expectException(InvalidArgumentException::class);

        app(SemesterPromotionService::class)->promote($source, $target);
    }

    public function test_promotion_rejects_a_target_from_a_different_year_label(): void
    {
        $source = $this->ganjil();
        $target = AcademicYear::factory()->genap()->forYear('2027/2028', 2)->create();

        $this->expectException(InvalidArgumentException::class);

        app(SemesterPromotionService::class)->promote($source, $target);
    }

    public function test_promotion_rejects_the_same_period_as_source_and_target(): void
    {
        $source = $this->ganjil();

        $this->expectException(InvalidArgumentException::class);

        app(SemesterPromotionService::class)->promote($source, $source);
    }

    public function test_graduating_class_is_not_promoted_into_a_non_existing_grade(): void
    {
        $ganjil = $this->ganjil();
        $genap = AcademicYear::factory()->genap()->forYear('2026/2027', 2)->create();

        $sourceClass = $this->classFor($ganjil, 'XII IPA 1', 12, 'IPA');
        $student = Student::factory()->create(['class_id' => $sourceClass->id]);

        $summary = app(SemesterPromotionService::class)->promote($ganjil, $genap, [
            $student->id => ['action' => SemesterPromotionService::ACTION_EXIT],
        ]);

        $this->assertSame(1, $summary['exited']);
        $this->assertSame(0, ClassRoom::where('academic_year_id', $genap->id)->count());
        $this->assertNull($student->fresh()->class_id);
    }

    public function test_retained_student_gets_a_dedicated_class_in_the_same_grade(): void
    {
        $ganjil = $this->ganjil();
        $genap = AcademicYear::factory()->genap()->forYear('2026/2027', 2)->create();

        $sourceClass = $this->classFor($ganjil, 'X TKJ 1', 10, 'TKJ');
        $student = Student::factory()->create(['class_id' => $sourceClass->id]);

        $summary = app(SemesterPromotionService::class)->promote($ganjil, $genap, [
            $student->id => ['action' => SemesterPromotionService::ACTION_RETAIN, 'notes' => 'Nilai belum tuntas'],
        ]);

        $this->assertSame(1, $summary['retained']);
        $this->assertSame(0, $summary['unassigned']);

        $enrollment = StudentEnrollment::where('student_id', $student->id)
            ->where('academic_year_id', $genap->id)
            ->firstOrFail();

        $this->assertSame(10, $enrollment->grade);
        $this->assertSame('TKJ', $enrollment->major);
        $this->assertFalse($enrollment->promoted);
        $this->assertSame('Nilai belum tuntas', $enrollment->notes);
        $this->assertSame($enrollment->class_room_id, $student->fresh()->class_id);
    }

    public function test_transferred_student_moves_to_the_requested_target_class(): void
    {
        $ganjil = $this->ganjil();
        $genap = AcademicYear::factory()->genap()->forYear('2026/2027', 2)->create();

        $sourceClass = $this->classFor($ganjil, 'X IPA 1', 10, 'IPA');
        $targetClass = $this->classFor($genap, 'XII IPS 1', 12, 'IPS');
        $student = Student::factory()->create(['class_id' => $sourceClass->id]);

        $summary = app(SemesterPromotionService::class)->promote($ganjil, $genap, [
            $student->id => ['action' => SemesterPromotionService::ACTION_TRANSFER, 'target_class_id' => $targetClass->id],
        ]);

        $this->assertSame(1, $summary['transferred']);

        $enrollment = StudentEnrollment::where('student_id', $student->id)
            ->where('academic_year_id', $genap->id)
            ->firstOrFail();

        $this->assertSame($targetClass->id, $enrollment->class_room_id);
        $this->assertSame(12, $enrollment->grade);
        $this->assertSame($targetClass->id, $student->fresh()->class_id);
    }

    public function test_transferred_student_cannot_target_a_class_from_another_period(): void
    {
        $ganjil = $this->ganjil();
        $genap = AcademicYear::factory()->genap()->forYear('2026/2027', 2)->create();
        $otherYear = AcademicYear::factory()->ganjil()->forYear('2025/2026', 1)->create();

        $sourceClass = $this->classFor($ganjil, 'X IPA 1', 10, 'IPA');
        $foreignClass = $this->classFor($otherYear, 'X IPS 1', 10, 'IPS');
        $student = Student::factory()->create(['class_id' => $sourceClass->id]);

        $summary = app(SemesterPromotionService::class)->promote($ganjil, $genap, [
            $student->id => ['action' => SemesterPromotionService::ACTION_TRANSFER, 'target_class_id' => $foreignClass->id],
        ]);

        $this->assertSame(0, $summary['enrolled']);
        $this->assertSame(1, $summary['unassigned']);
        $this->assertSame($sourceClass->id, $student->fresh()->class_id);
    }

    public function test_promotion_is_idempotent_when_run_again(): void
    {
        $ganjil = $this->ganjil();
        $genap = AcademicYear::factory()->genap()->forYear('2026/2027', 2)->create();

        $sourceClass = $this->classFor($ganjil, 'X IPA 1', 10, 'IPA');
        Student::factory()->count(2)->create(['class_id' => $sourceClass->id]);

        $service = app(SemesterPromotionService::class);
        $service->promote($ganjil, $genap);
        $service->promote($ganjil, $genap);

        $this->assertSame(1, ClassRoom::where('academic_year_id', $genap->id)->count());
        $this->assertSame(2, StudentEnrollment::where('academic_year_id', $genap->id)->count());
    }

    public function test_promotion_does_not_move_students_from_other_periods(): void
    {
        $ganjil = $this->ganjil();
        $genap = AcademicYear::factory()->genap()->forYear('2026/2027', 2)->create();
        $otherYear = AcademicYear::factory()->forYear('2025/2026', 2)->create();

        $sourceClass = $this->classFor($ganjil, 'X IPA 1', 10, 'IPA');
        $foreignClass = $this->classFor($otherYear, 'X IPS 1', 10, 'IPS');

        Student::factory()->create(['class_id' => $sourceClass->id]);
        $foreignStudent = Student::factory()->create(['class_id' => $foreignClass->id]);

        $summary = app(SemesterPromotionService::class)->promote($ganjil, $genap);

        $this->assertSame(1, $summary['enrolled']);
        $this->assertSame($foreignClass->id, $foreignStudent->fresh()->class_id);
    }

    public function test_admin_can_open_the_promotion_screen_for_the_active_first_semester(): void
    {
        $ganjil = $this->ganjil();
        $this->classFor($ganjil, 'X IPA 1', 10, 'IPA');

        $this->actingAs($this->adminUser())
            ->get(route('academic-years.promotion.index', $ganjil))
            ->assertOk()
            ->assertSee('X IPA 1')
            ->assertSee('Naik Kelas');
    }

    public function test_promotion_screen_is_forbidden_for_the_second_semester(): void
    {
        $genap = AcademicYear::factory()->genap()->forYear('2026/2027', 2)->create();

        $this->actingAs($this->adminUser())
            ->get(route('academic-years.promotion.index', $genap))
            ->assertForbidden();
    }

    public function test_promotion_screen_requires_authentication(): void
    {
        $ganjil = $this->ganjil();

        $this->get(route('academic-years.promotion.index', $ganjil))->assertRedirect(route('login'));
    }

    public function test_store_creates_the_genap_period_and_reports_the_outcome(): void
    {
        $ganjil = $this->ganjil();
        $sourceClass = $this->classFor($ganjil, 'X IPA 1', 10, 'IPA');
        $students = Student::factory()->count(2)->create(['class_id' => $sourceClass->id]);

        $decisions = [];
        foreach ($students as $student) {
            $decisions[$student->id] = ['action' => SemesterPromotionService::ACTION_PROMOTE];
        }

        $response = $this->actingAs($this->adminUser())
            ->post(route('academic-years.promotion.store', $ganjil), ['decisions' => $decisions]);

        $response->assertRedirect(route('academic-years.promotion.index', $ganjil));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('academic_years', [
            'year_label' => '2026/2027',
            'semester' => 2,
        ]);

        $this->assertSame(2, StudentEnrollment::where('academic_year_id', AcademicYear::where('semester', 2)->value('id'))->count());
    }

    public function test_store_rejects_an_unknown_action(): void
    {
        $ganjil = $this->ganjil();
        $sourceClass = $this->classFor($ganjil, 'X IPA 1', 10, 'IPA');
        $student = Student::factory()->create(['class_id' => $sourceClass->id]);

        $this->actingAs($this->adminUser())
            ->post(route('academic-years.promotion.store', $ganjil), [
                'decisions' => [$student->id => ['action' => 'drop_out_silently']],
            ])
            ->assertSessionHasErrors('decisions.'.$student->id.'.action');

        $this->assertDatabaseCount('student_enrollments', 0);
    }

    public function test_preview_reports_students_without_a_target_class(): void
    {
        $ganjil = $this->ganjil();
        $genap = AcademicYear::factory()->genap()->forYear('2026/2027', 2)->create();

        $sourceClass = $this->classFor($ganjil, 'XII IPA 1', 12, 'IPA');
        $student = Student::factory()->create(['class_id' => $sourceClass->id]);

        $this->actingAs($this->adminUser())
            ->post(route('academic-years.promotion.preview', $ganjil), [
                'decisions' => [$student->id => ['action' => SemesterPromotionService::ACTION_PROMOTE]],
            ])
            ->assertOk()
            ->assertSee('tidak punya kelas tujuan');
    }
}
