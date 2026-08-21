<?php

namespace Database\Factories;

use App\Models\Room;
use App\Models\Schedule;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TimeSlot;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ScheduleEntry>
 */
class ScheduleEntryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'schedule_id' => Schedule::factory(),
            'time_slot_id' => TimeSlot::factory(),
            'subject_id' => Subject::factory(),
            'teacher_id' => Teacher::factory(),
            'room_id' => Room::factory(),
            'day_of_week' => $this->faker->numberBetween(1, 6),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}
