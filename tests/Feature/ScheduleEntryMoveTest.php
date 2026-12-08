<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\Role;
use App\Models\Schedule;
use App\Models\ScheduleEntry;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TimeSlot;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScheduleEntryMoveTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Administrator']);
        $user = User::factory()->create();
        $user->roles()->attach($adminRole);

        return $user;
    }

    /**
     * Build a schedule (one class of the active year) plus one slot and subject.
     *
     * @return array{0: Schedule, 1: TimeSlot, 2: Subject}
     */
    private function scheduleWithSlot(): array
    {
        $year = AcademicYear::firstWhere('is_active', true);

        $classRoom = ClassRoom::factory()->create(['academic_year_id' => $year->id]);
        $schedule = Schedule::factory()->create([
            'academic_year_id' => $year->id,
            'class_id' => $classRoom->id,
        ]);

        return [
            $schedule,
            TimeSlot::factory()->create(['is_break' => false]),
            Subject::factory()->create(),
        ];
    }

    private function entryFor(Schedule $schedule, TimeSlot $slot, Subject $subject, int|string $dayOfWeek, ?Teacher $teacher = null): ScheduleEntry
    {
        return ScheduleEntry::factory()->create([
            'schedule_id' => $schedule->id,
            'time_slot_id' => $slot->id,
            'subject_id' => $subject->id,
            'teacher_id' => ($teacher ?? Teacher::factory()->create())->id,
            'day_of_week' => $dayOfWeek,
        ]);
    }

    public function test_move_entry_updates_day_and_time_slot(): void
    {
        $admin = $this->adminUser();
        AcademicYear::factory()->create(['is_active' => true]);
        [$schedule, $slot, $subject] = $this->scheduleWithSlot();
        $targetSlot = TimeSlot::factory()->create(['is_break' => false, 'sequence' => 4]);
        $entry = $this->entryFor($schedule, $slot, $subject, 1);

        $response = $this->actingAs($admin)->postJson(route('schedules.move-entry'), [
            'entry_id' => $entry->id,
            'day_of_week' => 'Thursday',
            'time_slot_id' => $targetSlot->id,
        ]);

        $response->assertOk()->assertJson(['success' => true, 'moved_count' => 1]);

        $entry->refresh();

        $this->assertSame(4, (int) $entry->day_of_week);
        $this->assertSame($targetSlot->id, $entry->time_slot_id);
        $this->assertArrayHasKey('Thursday_'.$targetSlot->id.'_'.$schedule->id, $response->json('allGridData'));
        $this->assertArrayNotHasKey('Monday_'.$slot->id.'_'.$schedule->id, $response->json('allGridData'));
    }

    public function test_move_entry_moves_every_partner_of_a_merge_group(): void
    {
        $admin = $this->adminUser();
        AcademicYear::factory()->create(['is_active' => true]);
        $year = AcademicYear::firstWhere('is_active', true);

        [$schedule, $slot, $subject] = $this->scheduleWithSlot();
        $partnerClass = ClassRoom::factory()->create(['academic_year_id' => $year->id]);
        $partnerSchedule = Schedule::factory()->create([
            'academic_year_id' => $year->id,
            'class_id' => $partnerClass->id,
        ]);

        $teacher = Teacher::factory()->create();
        $mergeGroupId = 'a1b2c3d4-0000-4000-8000-000000000001';

        $entry = $this->entryFor($schedule, $slot, $subject, 1, $teacher);
        $entry->update(['merge_group_id' => $mergeGroupId]);
        $partner = $this->entryFor($partnerSchedule, $slot, $subject, 1, $teacher);
        $partner->update(['merge_group_id' => $mergeGroupId]);

        $targetSlot = TimeSlot::factory()->create(['is_break' => false, 'sequence' => 5]);

        $response = $this->actingAs($admin)->postJson(route('schedules.move-entry'), [
            'entry_id' => $entry->id,
            'day_of_week' => 'Friday',
            'time_slot_id' => $targetSlot->id,
        ]);

        $response->assertOk()->assertJson(['success' => true, 'moved_count' => 2]);

        $this->assertSame(5, (int) $entry->refresh()->day_of_week);
        $this->assertSame(5, (int) $partner->refresh()->day_of_week);
        $this->assertSame($targetSlot->id, $partner->time_slot_id);
    }

    public function test_move_entry_rejects_a_break_time_slot(): void
    {
        $admin = $this->adminUser();
        AcademicYear::factory()->create(['is_active' => true]);
        [$schedule, $slot, $subject] = $this->scheduleWithSlot();
        $break = TimeSlot::factory()->create(['is_break' => true]);
        $entry = $this->entryFor($schedule, $slot, $subject, 1);

        $response = $this->actingAs($admin)->postJson(route('schedules.move-entry'), [
            'entry_id' => $entry->id,
            'day_of_week' => 'Tuesday',
            'time_slot_id' => $break->id,
        ]);

        $response->assertStatus(422)->assertJson(['success' => false]);
        $this->assertSame(1, (int) $entry->refresh()->day_of_week);
    }

    public function test_move_entry_rejects_a_slot_already_used_by_the_same_class(): void
    {
        $admin = $this->adminUser();
        AcademicYear::factory()->create(['is_active' => true]);
        [$schedule, $slot, $subject] = $this->scheduleWithSlot();
        $existing = $this->entryFor($schedule, $slot, $subject, 1);
        $entry = $this->entryFor($schedule, $slot, $subject, 2);

        $response = $this->actingAs($admin)->postJson(route('schedules.move-entry'), [
            'entry_id' => $entry->id,
            'day_of_week' => 'Monday',
            'time_slot_id' => $slot->id,
        ]);

        $response->assertStatus(422)->assertJson(['success' => false]);
        $this->assertSame(2, (int) $entry->refresh()->day_of_week);
        $this->assertSame(1, (int) $existing->refresh()->day_of_week);
    }

    public function test_move_entry_rejects_a_day_outside_the_grid(): void
    {
        $admin = $this->adminUser();
        AcademicYear::factory()->create(['is_active' => true]);
        [$schedule, $slot, $subject] = $this->scheduleWithSlot();
        $entry = $this->entryFor($schedule, $slot, $subject, 1);

        $response = $this->actingAs($admin)->postJson(route('schedules.move-entry'), [
            'entry_id' => $entry->id,
            'day_of_week' => 'Sunday',
            'time_slot_id' => $slot->id,
        ]);

        $response->assertStatus(422)->assertJson(['success' => false]);
        $this->assertSame(1, (int) $entry->refresh()->day_of_week);
    }

    public function test_schedules_page_flags_a_teacher_booked_twice_as_a_conflict(): void
    {
        $admin = $this->adminUser();
        AcademicYear::factory()->create(['is_active' => true]);
        $year = AcademicYear::firstWhere('is_active', true);

        [$firstSchedule, $slot, $subject] = $this->scheduleWithSlot();
        $secondClass = ClassRoom::factory()->create(['academic_year_id' => $year->id]);
        $secondSchedule = Schedule::factory()->create([
            'academic_year_id' => $year->id,
            'class_id' => $secondClass->id,
        ]);

        $teacher = Teacher::factory()->create();
        $this->entryFor($firstSchedule, $slot, $subject, 1, $teacher);
        $this->entryFor($secondSchedule, $slot, $subject, 1, $teacher);

        $response = $this->actingAs($admin)->get(route('schedules.index'));
        $response->assertOk();

        $gridData = $response->viewData('allGridData');
        $conflicts = $response->viewData('conflicts');

        $this->assertTrue($gridData['Monday_'.$slot->id.'_'.$firstSchedule->id]['has_conflict']);
        $this->assertTrue($gridData['Monday_'.$slot->id.'_'.$secondSchedule->id]['has_conflict']);
        $this->assertCount(2, $conflicts);
    }

    public function test_schedules_page_does_not_flag_merged_partners_as_a_conflict(): void
    {
        $admin = $this->adminUser();
        AcademicYear::factory()->create(['is_active' => true]);
        $year = AcademicYear::firstWhere('is_active', true);

        [$firstSchedule, $slot, $subject] = $this->scheduleWithSlot();
        $secondClass = ClassRoom::factory()->create(['academic_year_id' => $year->id]);
        $secondSchedule = Schedule::factory()->create([
            'academic_year_id' => $year->id,
            'class_id' => $secondClass->id,
        ]);

        $teacher = Teacher::factory()->create();
        $mergeGroupId = 'a1b2c3d4-0000-4000-8000-000000000002';

        $this->entryFor($firstSchedule, $slot, $subject, 1, $teacher)
            ->update(['merge_group_id' => $mergeGroupId]);
        $this->entryFor($secondSchedule, $slot, $subject, 1, $teacher)
            ->update(['merge_group_id' => $mergeGroupId]);

        $response = $this->actingAs($admin)->get(route('schedules.index'));
        $response->assertOk();

        $gridData = $response->viewData('allGridData');

        $this->assertFalse($gridData['Monday_'.$slot->id.'_'.$firstSchedule->id]['has_conflict']);
        $this->assertFalse($gridData['Monday_'.$slot->id.'_'.$secondSchedule->id]['has_conflict']);
        $this->assertCount(0, $response->viewData('conflicts'));
    }

    public function test_schedules_grid_exposes_the_hand_cursor_and_drag_handlers(): void
    {
        $admin = $this->adminUser();
        AcademicYear::factory()->create(['is_active' => true]);
        [$schedule, $slot, $subject] = $this->scheduleWithSlot();
        $this->entryFor($schedule, $slot, $subject, 1);

        $response = $this->actingAs($admin)->get(route('schedules.index'));
        $response->assertOk();

        $content = $response->getContent();

        $this->assertStringContainsString('draggable="true"', $content);
        $this->assertStringContainsString('onDragStart($event, dayKey, slot, schedule)', $content);
        $this->assertStringContainsString('onDrop(dayKey, slot, schedule)', $content);
        $this->assertStringContainsString('group-hover:opacity-100', $content);
        $this->assertStringContainsString(route('schedules.move-entry'), $content);
    }
}
