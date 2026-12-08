<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\ClassRoom;
use App\Models\Role;
use App\Models\Schedule;
use App\Models\ScheduleEntry;
use App\Models\Student;
use App\Models\StudentCard;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherSubject;
use App\Models\User;
use App\Services\AcademicPeriodCloner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use Tests\TestCase;

class AcademicPeriodCloneTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin'], ['display_name' => 'Administrator']);
        $user = User::factory()->create();
        $user->roles()->attach($adminRole);

        return $user;
    }

    private function cloneInto(AcademicPeriod $target, AcademicPeriod $source, array $payload = [])
    {
        return $this->actingAs($this->adminUser())
            ->post(route('academic-years.clone.store', $target), array_merge([
                'source_period_id' => $source->id,
            ], $payload));
    }

    public function test_clone_copies_classes_schedules_entries_and_teaching_loads(): void
    {
        $year = AcademicYear::factory()->forYear('2026/2027')->create();
        $source = AcademicPeriod::factory()->forYear($year, 1)->create();
        $target = AcademicPeriod::factory()->forYear($year, 2)->create();

        $sourceClass = ClassRoom::factory()->create([
            'academic_period_id' => $source->id,
            'name' => 'XII IPA 1',
            'grade' => 12,
            'major' => 'IPA',
        ]);
        $schedule = Schedule::factory()->create([
            'academic_period_id' => $source->id,
            'class_id' => $sourceClass->id,
            'status' => 'published',
        ]);
        ScheduleEntry::factory()->count(3)->create(['schedule_id' => $schedule->id]);
        TeacherSubject::create([
            'teacher_id' => $sourceClass->homeroom_teacher_id,
            'subject_id' => Subject::factory()->create()->id,
            'class_room_id' => $sourceClass->id,
            'hours' => 4,
        ]);

        $this->cloneInto($target, $source)->assertRedirect(route('academic-years.index'));

        $clonedClass = ClassRoom::where('academic_period_id', $target->id)->sole();

        $this->assertSame('XII IPA 1', $clonedClass->name);
        $this->assertSame(12, $clonedClass->grade);
        $this->assertSame('IPA', $clonedClass->major);
        $this->assertSame($sourceClass->homeroom_teacher_id, $clonedClass->homeroom_teacher_id);
        $this->assertNotSame($sourceClass->id, $clonedClass->id);

        $clonedSchedule = Schedule::where('academic_period_id', $target->id)->sole();
        $this->assertSame($clonedClass->id, $clonedSchedule->class_id);
        $this->assertSame('draft', $clonedSchedule->status, 'Jadwal hasil salin harus kembali ke draft');
        $this->assertNull($clonedSchedule->published_at);
        $this->assertNull($clonedSchedule->published_by);
        $this->assertSame(3, $clonedSchedule->entries()->count());

        $clonedLoad = TeacherSubject::where('class_room_id', $clonedClass->id)->sole();
        $this->assertSame(4, $clonedLoad->hours);
    }

    public function test_clone_preserves_time_slot_subject_teacher_and_room(): void
    {
        $year = AcademicYear::factory()->create();
        $source = AcademicPeriod::factory()->forYear($year, 1)->create();
        $target = AcademicPeriod::factory()->forYear($year, 2)->create();

        $sourceClass = ClassRoom::factory()->create(['academic_period_id' => $source->id]);
        $schedule = Schedule::factory()->create([
            'academic_period_id' => $source->id,
            'class_id' => $sourceClass->id,
        ]);
        $entry = ScheduleEntry::factory()->create(['schedule_id' => $schedule->id]);

        $this->cloneInto($target, $source);

        $clonedEntry = ScheduleEntry::whereHas(
            'schedule',
            fn ($query) => $query->where('academic_period_id', $target->id),
        )->sole();

        $this->assertSame($entry->time_slot_id, $clonedEntry->time_slot_id);
        $this->assertSame($entry->subject_id, $clonedEntry->subject_id);
        $this->assertSame($entry->teacher_id, $clonedEntry->teacher_id);
        $this->assertSame($entry->room_id, $clonedEntry->room_id);
        $this->assertSame($entry->day_of_week, $clonedEntry->day_of_week);
    }

    public function test_clone_gives_merge_groups_a_fresh_id_shared_by_all_partners(): void
    {
        $year = AcademicYear::factory()->create();
        $source = AcademicPeriod::factory()->forYear($year, 1)->create();
        $target = AcademicPeriod::factory()->forYear($year, 2)->create();

        $groupId = 'a1b2c3d4-0000-4000-8000-000000000001';

        $scheduleA = Schedule::factory()->create([
            'academic_period_id' => $source->id,
            'class_id' => ClassRoom::factory()->create(['academic_period_id' => $source->id])->id,
        ]);
        $scheduleB = Schedule::factory()->create([
            'academic_period_id' => $source->id,
            'class_id' => ClassRoom::factory()->create(['academic_period_id' => $source->id])->id,
        ]);

        $entryA = ScheduleEntry::factory()->create([
            'schedule_id' => $scheduleA->id,
            'day_of_week' => 1,
            'merge_group_id' => $groupId,
        ]);
        $entryB = ScheduleEntry::factory()->create([
            'schedule_id' => $scheduleB->id,
            'day_of_week' => 1,
            'merge_group_id' => $groupId,
        ]);

        $this->cloneInto($target, $source);

        $clonedEntries = ScheduleEntry::whereHas(
            'schedule',
            fn ($query) => $query->where('academic_period_id', $target->id),
        )->get();

        $this->assertCount(2, $clonedEntries);

        $newGroupIds = $clonedEntries->pluck('merge_group_id')->unique();

        $this->assertCount(1, $newGroupIds, 'Kedua partner harus memakai merge group yang sama');
        $this->assertNotSame($groupId, $newGroupIds->first(), 'Merge group lama tidak boleh ikut tersalin');
    }

    public function test_clone_leaves_unmerged_entries_without_a_group(): void
    {
        $year = AcademicYear::factory()->create();
        $source = AcademicPeriod::factory()->forYear($year, 1)->create();
        $target = AcademicPeriod::factory()->forYear($year, 2)->create();

        $schedule = Schedule::factory()->create([
            'academic_period_id' => $source->id,
            'class_id' => ClassRoom::factory()->create(['academic_period_id' => $source->id])->id,
        ]);
        ScheduleEntry::factory()->create(['schedule_id' => $schedule->id, 'merge_group_id' => null]);

        $this->cloneInto($target, $source);

        $clonedEntry = ScheduleEntry::whereHas(
            'schedule',
            fn ($query) => $query->where('academic_period_id', $target->id),
        )->sole();

        $this->assertNull($clonedEntry->merge_group_id);
    }

    public function test_clone_does_not_touch_attendance_or_student_cards(): void
    {
        $year = AcademicYear::factory()->create();
        $source = AcademicPeriod::factory()->forYear($year, 1)->create();
        $target = AcademicPeriod::factory()->forYear($year, 2)->create();

        $sourceClass = ClassRoom::factory()->create(['academic_period_id' => $source->id]);
        $student = Student::factory()->create(['class_id' => $sourceClass->id]);

        $card = StudentCard::factory()->create([
            'student_id' => $student->id,
            'academic_period_id' => $source->id,
        ]);

        $attendance = Attendance::create([
            'student_id' => $student->id,
            'class_id' => $sourceClass->id,
            'academic_period_id' => $source->id,
            'date' => '2026-08-01',
            'status' => 'hadir',
            'source' => 'manual',
            'recorded_by' => $this->adminUser()->id,
        ]);

        $this->cloneInto($target, $source);

        $this->assertDatabaseHas('student_cards', ['id' => $card->id, 'academic_period_id' => $source->id]);
        $this->assertDatabaseMissing('student_cards', ['academic_period_id' => $target->id]);

        $this->assertDatabaseHas('attendances', [
            'id' => $attendance->id,
            'class_id' => $sourceClass->id,
            'academic_period_id' => $source->id,
        ]);
    }

    public function test_clone_does_not_move_students_by_default(): void
    {
        $year = AcademicYear::factory()->create();
        $source = AcademicPeriod::factory()->forYear($year, 1)->create();
        $target = AcademicPeriod::factory()->forYear($year, 2)->create();

        $sourceClass = ClassRoom::factory()->create(['academic_period_id' => $source->id]);
        $student = Student::factory()->create(['class_id' => $sourceClass->id]);

        $this->cloneInto($target, $source);

        $this->assertSame($sourceClass->id, $student->fresh()->class_id);
    }

    public function test_clone_can_move_students_when_requested(): void
    {
        $year = AcademicYear::factory()->create();
        $source = AcademicPeriod::factory()->forYear($year, 1)->create();
        $target = AcademicPeriod::factory()->forYear($year, 2)->create();

        $sourceClass = ClassRoom::factory()->create(['academic_period_id' => $source->id]);
        $students = Student::factory()->count(3)->create(['class_id' => $sourceClass->id]);

        $this->cloneInto($target, $source, ['move_students' => '1']);

        $clonedClass = ClassRoom::where('academic_period_id', $target->id)->sole();

        foreach ($students as $student) {
            $this->assertSame($clonedClass->id, $student->fresh()->class_id);
        }
    }

    public function test_re_running_the_clone_skips_classes_that_already_exist(): void
    {
        $year = AcademicYear::factory()->create();
        $source = AcademicPeriod::factory()->forYear($year, 1)->create();
        $target = AcademicPeriod::factory()->forYear($year, 2)->create();

        $sourceClass = ClassRoom::factory()->create([
            'academic_period_id' => $source->id,
            'name' => 'XI IPS 2',
            'grade' => 11,
            'major' => 'IPS',
        ]);
        Schedule::factory()->create([
            'academic_period_id' => $source->id,
            'class_id' => $sourceClass->id,
        ]);

        $this->cloneInto($target, $source);
        $this->assertSame(1, ClassRoom::where('academic_period_id', $target->id)->count());
        $this->assertSame(1, Schedule::where('academic_period_id', $target->id)->count());

        // Must not blow up on the schedules unique key.
        $this->cloneInto($target, $source)->assertRedirect(route('academic-years.index'));

        $this->assertSame(1, ClassRoom::where('academic_period_id', $target->id)->count());
        $this->assertSame(1, Schedule::where('academic_period_id', $target->id)->count());
    }

    public function test_classes_with_the_same_name_but_different_major_are_not_treated_as_duplicates(): void
    {
        $year = AcademicYear::factory()->create();
        $source = AcademicPeriod::factory()->forYear($year, 1)->create();
        $target = AcademicPeriod::factory()->forYear($year, 2)->create();

        ClassRoom::factory()->create([
            'academic_period_id' => $source->id,
            'name' => 'XII IPA 1',
            'grade' => 12,
            'major' => 'IPA',
        ]);
        ClassRoom::factory()->create([
            'academic_period_id' => $source->id,
            'name' => 'XII IPA 1',
            'grade' => 12,
            'major' => 'IPS',
        ]);

        $this->cloneInto($target, $source);

        $this->assertSame(2, ClassRoom::where('academic_period_id', $target->id)->count());
    }

    public function test_clone_requires_a_source_year(): void
    {
        $year = AcademicYear::factory()->create();
        $target = AcademicPeriod::factory()->forYear($year, 2)->create();
        AcademicPeriod::factory()->forYear($year, 1)->create();

        $this->actingAs($this->adminUser())
            ->post(route('academic-years.clone.store', $target), [])
            ->assertSessionHasErrors('source_period_id');
    }

    public function test_clone_rejects_a_source_that_does_not_exist(): void
    {
        $year = AcademicYear::factory()->create();
        $target = AcademicPeriod::factory()->forYear($year, 2)->create();

        $this->actingAs($this->adminUser())
            ->post(route('academic-years.clone.store', $target), [
                'source_period_id' => 'a1b2c3d4-0000-4000-8000-000000000009',
            ])
            ->assertSessionHasErrors('source_period_id');
    }

    public function test_clone_rejects_using_the_target_as_its_own_source(): void
    {
        $year = AcademicYear::factory()->create();
        $target = AcademicPeriod::factory()->forYear($year, 2)->create();

        $this->cloneInto($target, $target)
            ->assertSessionHas('error');

        $this->assertSame(0, ClassRoom::where('academic_period_id', $target->id)->count());
    }

    public function test_service_refuses_to_copy_a_year_onto_itself(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $year = AcademicYear::factory()->create();
        $period = AcademicPeriod::factory()->forYear($year, 2)->create();

        app(AcademicPeriodCloner::class)->copyFrom($period, $period);
    }

    public function test_clone_is_rolled_back_when_a_write_fails(): void
    {
        $year = AcademicYear::factory()->create();
        $source = AcademicPeriod::factory()->forYear($year, 1)->create();
        $target = AcademicPeriod::factory()->forYear($year, 2)->create();

        $sourceClass = ClassRoom::factory()->create(['academic_period_id' => $source->id]);
        $schedule = Schedule::factory()->create([
            'academic_period_id' => $source->id,
            'class_id' => $sourceClass->id,
        ]);
        ScheduleEntry::factory()->create(['schedule_id' => $schedule->id]);

        $admin = $this->adminUser();

        DB::listen(function ($query): void {
            if (str_contains($query->sql, 'insert into "schedule_entries"')) {
                throw new \RuntimeException('simulated entry failure');
            }
        });

        $response = $this->actingAs($admin)->post(route('academic-years.clone.store', $target), [
            'source_period_id' => $source->id,
        ]);

        $response->assertServerError();

        $this->assertSame(0, ClassRoom::where('academic_period_id', $target->id)->count());
        $this->assertSame(0, Schedule::where('academic_period_id', $target->id)->count());
        $this->assertSame(1, ClassRoom::where('academic_period_id', $source->id)->count());
    }

    public function test_clone_form_lists_other_periods_and_never_the_target(): void
    {
        $year = AcademicYear::factory()->forYear('2026/2027')->create();
        $target = AcademicPeriod::factory()->forYear($year, 2)->create();
        $source = AcademicPeriod::factory()->forYear($year, 1)->create();

        $this->actingAs($this->adminUser())
            ->get(route('academic-years.clone', $target))
            ->assertOk()
            ->assertSee($source->name)
            ->assertSee(route('academic-years.clone.store', $target), false)
            ->assertDontSee('value="'.$target->id.'"', false);
    }

    public function test_clone_requires_an_authenticated_admin(): void
    {
        $year = AcademicYear::factory()->create();
        $target = AcademicPeriod::factory()->forYear($year, 2)->create();
        $source = AcademicPeriod::factory()->forYear($year, 1)->create();

        $this->post(route('academic-years.clone.store', $target), [
            'source_period_id' => $source->id,
        ])->assertRedirect(route('login'));

        $this->assertSame(0, ClassRoom::where('academic_period_id', $target->id)->count());
    }

    public function test_cloned_classes_keep_the_teaching_load_unique_key_intact(): void
    {
        $year = AcademicYear::factory()->create();
        $source = AcademicPeriod::factory()->forYear($year, 1)->create();
        $target = AcademicPeriod::factory()->forYear($year, 2)->create();

        $teacher = Teacher::factory()->create();
        $subject = Subject::factory()->create();
        $sourceClass = ClassRoom::factory()->create(['academic_period_id' => $source->id]);

        TeacherSubject::create([
            'teacher_id' => $teacher->id,
            'subject_id' => $subject->id,
            'class_room_id' => $sourceClass->id,
            'hours' => 3,
        ]);

        $this->cloneInto($target, $source);

        $clonedClass = ClassRoom::where('academic_period_id', $target->id)->sole();

        $this->assertDatabaseHas('teacher_subjects', [
            'teacher_id' => $teacher->id,
            'subject_id' => $subject->id,
            'class_room_id' => $clonedClass->id,
            'hours' => 3,
        ]);
    }

    public function test_cloning_an_empty_source_period_is_a_no_op(): void
    {
        $year = AcademicYear::factory()->create();
        $source = AcademicPeriod::factory()->forYear($year, 1)->create();
        $target = AcademicPeriod::factory()->forYear($year, 2)->create();

        $this->cloneInto($target, $source)->assertRedirect(route('academic-years.index'))
            ->assertSessionHas('success');

        $this->assertSame(0, ClassRoom::where('academic_period_id', $target->id)->count());
    }
}
