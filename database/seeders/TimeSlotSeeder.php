<?php

namespace Database\Seeders;

use App\Models\TimeSlot;
use Illuminate\Database\Seeder;

class TimeSlotSeeder extends Seeder
{
    public function run(): void
    {
        $startMinutes = 7 * 60; // 07:00
        $duration = 40;
        $totalSlots = 10;

        for ($i = 1; $i <= $totalSlots; $i++) {
            $startH = intdiv($startMinutes, 60);
            $startM = $startMinutes % 60;

            $endMinutes = $startMinutes + $duration;
            $endH = intdiv($endMinutes, 60);
            $endM = $endMinutes % 60;

            TimeSlot::create([
                'sequence' => $i,
                'slot_number' => $i,
                'start_time' => sprintf('%02d:%02d:00', $startH, $startM),
                'end_time' => sprintf('%02d:%02d:00', $endH, $endM),
                'is_break' => false,
                'label' => "Jam ke-{$i}",
            ]);

            $startMinutes = $endMinutes;
        }
    }
}
