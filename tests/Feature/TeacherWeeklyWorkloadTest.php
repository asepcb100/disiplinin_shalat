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

class TeacherWeeklyWorkloadTest extends TestCase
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
     * Build a teacher with $classCount teaching loads, each backed by a class of
     * the given academic year.
     */
    private function teacherWithLoads(AcademicYear $year, int $classCount, int $hoursPerLoad): Teacher
    {
        $teacher = Teacher::factory()->create();

        foreach (range(1, $classCount) as $index) {
            $classRoom = ClassRoom::factory()->create([
                'academic_year_id' => $year->id,
                'name' => 'Kelas '.$index,
            ]);

            $teacher->teachingLoads()->create([
                'subject_id' => Subject::factory()->create()->id,
                'class_room_id' => $classRoom->id,
                'hours' => $hoursPerLoad,
            ]);
        }

        return $teacher;
    }

    /**
     * Place $count schedule entries for the teacher in classes of the given year.
     */
    private function scheduleEntries(Teacher $teacher, AcademicYear $year, int $count): void
    {
        $subject = Subject::factory()->create();

        foreach (range(1, $count) as $index) {
            $classRoom = ClassRoom::factory()->create([
                'academic_year_id' => $year->id,
                'name' => 'Jadwal '.$index,
            ]);

            $schedule = Schedule::factory()->create([
                'academic_year_id' => $year->id,
                'class_id' => $classRoom->id,
            ]);

            ScheduleEntry::factory()->create([
                'schedule_id' => $schedule->id,
                'time_slot_id' => TimeSlot::factory()->create()->id,
                'subject_id' => $subject->id,
                'teacher_id' => $teacher->id,
            ]);
        }
    }

    /**
     * Schedule one entry for the teacher on a specific day and time slot.
     */
    private function scheduleEntryOn(
        Teacher $teacher,
        AcademicYear $year,
        int|string $dayOfWeek,
        TimeSlot $timeSlot,
        string $className = 'Kelas Jadwal'
    ): ScheduleEntry {
        $classRoom = ClassRoom::factory()->create([
            'academic_year_id' => $year->id,
            'name' => $className,
        ]);

        $schedule = Schedule::factory()->create([
            'academic_year_id' => $year->id,
            'class_id' => $classRoom->id,
        ]);

        return ScheduleEntry::factory()->create([
            'schedule_id' => $schedule->id,
            'time_slot_id' => $timeSlot->id,
            'teacher_id' => $teacher->id,
            'day_of_week' => $dayOfWeek,
        ]);
    }

    public function test_weekly_teaching_hours_only_counts_the_active_academic_year(): void
    {
        $activeYear = AcademicYear::factory()->create(['is_active' => true]);
        $pastYear = AcademicYear::factory()->create(['is_active' => false]);

        $teacher = $this->teacherWithLoads($activeYear, 2, 4);
        $this->teacherWithLoads($pastYear, 3, 5);

        $this->assertSame(8, $teacher->weeklyTeachingHours());
        $this->assertCount(2, $teacher->teachingLoadsForAcademicYear());
    }

    public function test_scheduled_weekly_hours_only_counts_the_active_academic_year(): void
    {
        $activeYear = AcademicYear::factory()->create(['is_active' => true]);
        $pastYear = AcademicYear::factory()->create(['is_active' => false]);

        $teacher = $this->teacherWithLoads($activeYear, 2, 4);
        $this->scheduleEntries($teacher, $activeYear, 3);
        $this->scheduleEntries($teacher, $pastYear, 4);

        $this->assertSame(3, $teacher->scheduledWeeklyHours());
        $this->assertSame(5, $teacher->remainingWeeklyHours());
    }

    public function test_teaching_load_breakdown_reports_per_class_subject_hours(): void
    {
        $year = AcademicYear::factory()->create(['is_active' => true]);
        $teacher = $this->teacherWithLoads($year, 2, 3);
        $subject = Subject::factory()->create();

        $load = $teacher->teachingLoadsForAcademicYear()->first();
        $load->update(['subject_id' => $subject->id]);

        $schedule = Schedule::factory()->create([
            'academic_year_id' => $year->id,
            'class_id' => $load->class_room_id,
        ]);

        ScheduleEntry::factory()->create([
            'schedule_id' => $schedule->id,
            'time_slot_id' => TimeSlot::factory()->create()->id,
            'subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
        ]);

        $breakdown = $teacher->teachingLoadBreakdown();

        $this->assertCount(2, $breakdown);

        $matched = $breakdown->firstWhere('class_room_id', $load->class_room_id);
        $this->assertSame(3, $matched['target']);
        $this->assertSame(1, $matched['scheduled']);
        $this->assertSame(2, $matched['remaining']);
        $this->assertSame($subject->name, $matched['subject_name']);

        $unmatched = $breakdown->firstWhere('class_room_id', '!=', $load->class_room_id);
        $this->assertSame(0, $unmatched['scheduled']);
        $this->assertSame(3, $unmatched['remaining']);
    }

    public function test_schedules_page_and_teacher_page_report_the_same_workload(): void
    {
        $admin = $this->adminUser();
        $year = AcademicYear::factory()->create([
            'is_active' => true,
            'year_label' => '2026/2027',
            'semester' => 1,
        ]);

        $teacher = $this->teacherWithLoads($year, 3, 4);
        $this->scheduleEntries($teacher, $year, 5);

        $teacherResponse = $this->actingAs($admin)->get(route('teachers.show', $teacher));
        $teacherResponse->assertOk();
        $teacherResponse->assertViewHas('totalTeachingHours', 12);
        $teacherResponse->assertViewHas('scheduledTeachingHours', 5);
        $teacherResponse->assertViewHas('activeYear', fn (AcademicYear $activeYear) => $activeYear->is($year));

        $schedulesResponse = $this->actingAs($admin)->get(route('schedules.index'));
        $schedulesResponse->assertOk();

        $payload = collect($schedulesResponse->viewData('teachersJson'))->firstWhere('id', $teacher->id);

        $this->assertNotNull($payload, 'Teacher payload missing from the schedules page.');
        $this->assertCount(3, $payload['loads']);
        $this->assertSame(
            $teacherResponse->viewData('totalTeachingHours'),
            $payload['total_hours']
        );
        $this->assertSame(
            $teacherResponse->viewData('scheduledTeachingHours'),
            $payload['scheduled_hours']
        );
        $this->assertSame(7, $payload['remaining_hours']);
    }

    public function test_schedules_page_excludes_teaching_loads_from_inactive_years(): void
    {
        $admin = $this->adminUser();
        AcademicYear::factory()->create(['is_active' => true]);
        $pastYear = AcademicYear::factory()->create(['is_active' => false]);

        $teacher = $this->teacherWithLoads($pastYear, 2, 9);

        $response = $this->actingAs($admin)->get(route('schedules.index'));
        $response->assertOk();

        $payload = collect($response->viewData('teachersJson'))->firstWhere('id', $teacher->id);

        $this->assertSame(0, $payload['total_hours']);
        $this->assertCount(0, $payload['loads']);
    }

    public function test_teacher_detail_only_lists_teaching_loads_of_the_active_year(): void
    {
        $admin = $this->adminUser();
        $activeYear = AcademicYear::factory()->create(['is_active' => true]);
        $pastYear = AcademicYear::factory()->create(['is_active' => false]);

        $teacher = $this->teacherWithLoads($activeYear, 1, 6);
        $this->teacherWithLoads($pastYear, 2, 7);

        $response = $this->actingAs($admin)->get(route('teachers.show', $teacher));
        $response->assertOk();
        $response->assertViewHas('totalTeachingHours', 6);
        $response->assertViewHas('classRooms', fn ($classRooms) => $classRooms->count() === 1);
    }

    public function test_weekly_teaching_grid_is_keyed_by_day_and_time_slot(): void
    {
        $year = AcademicYear::factory()->create(['is_active' => true]);
        $teacher = $this->teacherWithLoads($year, 1, 4);
        $firstSlot = TimeSlot::factory()->create(['sequence' => 1]);
        $secondSlot = TimeSlot::factory()->create(['sequence' => 2]);

        $monday = $this->scheduleEntryOn($teacher, $year, 'Monday', $firstSlot);
        $mondaySecond = $this->scheduleEntryOn($teacher, $year, 'Monday', $firstSlot);
        $this->scheduleEntryOn($teacher, $year, 'Friday', $secondSlot);

        $grid = $teacher->weeklyTeachingGrid($year);

        $this->assertSame(
            [$monday->id, $mondaySecond->id],
            array_map(fn ($entry) => $entry->id, $grid['Monday'][$firstSlot->id])
        );
        $this->assertCount(1, $grid['Friday'][$secondSlot->id]);
        $this->assertArrayNotHasKey('Tuesday', $grid);
    }

    public function test_weekly_teaching_grid_defaults_to_the_active_academic_year(): void
    {
        $activeYear = AcademicYear::factory()->create(['is_active' => true]);
        $pastYear = AcademicYear::factory()->create(['is_active' => false]);

        $teacher = $this->teacherWithLoads($activeYear, 1, 4);
        $slot = TimeSlot::factory()->create(['sequence' => 1]);

        $activeEntry = $this->scheduleEntryOn($teacher, $activeYear, 'Tuesday', $slot);
        $this->scheduleEntryOn($teacher, $pastYear, 'Wednesday', $slot);

        $grid = $teacher->weeklyTeachingGrid();

        $this->assertSame([$activeEntry->id], array_map(fn ($entry) => $entry->id, $grid['Tuesday'][$slot->id]));
        $this->assertArrayNotHasKey('Wednesday', $grid);
    }

    public function test_schedule_day_key_normalizes_numeric_and_name_values(): void
    {
        $this->assertSame('Monday', Teacher::scheduleDayKey(1));
        $this->assertSame('Saturday', Teacher::scheduleDayKey('6'));
        $this->assertSame('Friday', Teacher::scheduleDayKey('Friday'));
        $this->assertNull(Teacher::scheduleDayKey(7));
        $this->assertNull(Teacher::scheduleDayKey('Funday'));
        $this->assertNull(Teacher::scheduleDayKey(null));
    }

    public function test_teacher_detail_renders_weekly_grid_instead_of_initials_avatar(): void
    {
        $admin = $this->adminUser();
        $year = AcademicYear::factory()->create(['is_active' => true]);
        $teacher = $this->teacherWithLoads($year, 1, 4);
        $slot = TimeSlot::factory()->create(['sequence' => 1, 'is_break' => false]);
        $this->scheduleEntryOn($teacher, $year, 'Thursday', $slot, 'Kelas X IPA');

        $response = $this->actingAs($admin)->get(route('teachers.show', $teacher));
        $response->assertOk();

        $this->assertStringNotContainsString('ui-avatars.com', $response->getContent());
        $this->assertStringContainsString('Jadwal Mengajar', $response->getContent());

        foreach (array_values(Teacher::SCHEDULE_DAYS) as $dayLabel) {
            $response->assertSee($dayLabel);
        }

        $response->assertViewHas('weeklyTeachingGrid', function (array $grid) use ($slot) {
            return isset($grid['Thursday'][$slot->id])
                && $grid['Thursday'][$slot->id][0]->schedule->classRoom->name === 'Kelas X IPA';
        });
    }
}
