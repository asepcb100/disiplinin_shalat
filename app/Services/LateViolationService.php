<?php

namespace App\Services;

use App\Models\AcademicPeriod;
use App\Models\Student;
use App\Models\User;
use App\Models\Violation;
use App\Models\ViolationCategory;

class LateViolationService
{
    public function handleLateAttendance(
        Student $student,
        int $minutesLate,
        ?string $sourceNotes = null,
    ): ?Violation {
        $category = ViolationCategory::where('is_late', true)
            ->where('is_active', true)
            ->first();

        if (! $category) {
            return null;
        }

        $alreadyExists = Violation::where('student_id', $student->id)
            ->whereDate('date', today())
            ->where('violation_category_id', $category->id)
            ->exists();

        if ($alreadyExists) {
            return null;
        }

        $admin = User::first();
        $period = AcademicPeriod::current();

        if (! $period) {
            return null;
        }

        return Violation::create([
            'student_id' => $student->id,
            'academic_period_id' => $period->id,
            'violation_category_id' => $category->id,
            'reported_by' => $admin?->id,
            'date' => today()->toDateString(),
            'point_deducted' => $category->point_value,
            'description' => 'Otomatis: Terlambat '.$minutesLate.' menit'
                .($sourceNotes ? " ({$sourceNotes})" : ''),
            'status' => 'tercatat',
        ]);
    }
}
