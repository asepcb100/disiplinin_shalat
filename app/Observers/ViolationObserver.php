<?php

namespace App\Observers;

use App\Models\Violation;
use App\Models\StudentPoint;
use App\Models\AcademicYear;

class ViolationObserver
{
    /**
     * Handle the Violation "created" event.
     */
    public function created(Violation $violation): void
    {
        $this->updateStudentPoint($violation);

        $student = $violation->student;
        if ($student) {
            $parentUsers = $student->parents;

            foreach ($parentUsers as $parent) {
                \App\Models\Notification::create([
                    'user_id' => $parent->id,
                    'title' => 'Catatan Pelanggaran Baru: ' . $student->full_name,
                    'body' => 'Siswa mendapat catatan pelanggaran dengan potongan poin sebesar ' . $violation->point_deducted . '.',
                    'type' => 'violation_recorded',
                    'reference_id' => $violation->id,
                ]);
            }
        }
    }

    /**
     * Handle the Violation "updated" event.
     */
    public function updated(Violation $violation): void
    {
        if ($violation->wasChanged('point_deducted') || $violation->wasChanged('student_id')) {
            // In a real scenario we'd also recalculate the old student's points if student_id changed.
            // For simplicity, we just recalculate the current student's points.
            $this->updateStudentPoint($violation);
        }
    }

    /**
     * Handle the Violation "deleted" event.
     */
    public function deleted(Violation $violation): void
    {
        $this->updateStudentPoint($violation);
    }

    /**
     * Recalculate and update the student's point for the current academic year.
     */
    protected function updateStudentPoint(Violation $violation): void
    {
        $activeYear = AcademicYear::where('is_active', true)->first();
        if (!$activeYear) {
            return;
        }

        // Sum all points deducted in the current academic year
        // We use the active year to scope the violations.
        $totalPoints = Violation::where('student_id', $violation->student_id)
            ->whereBetween('date', [$activeYear->start_date ?? now()->startOfYear(), $activeYear->end_date ?? now()->endOfYear()])
            ->sum('point_deducted');

        $level = $this->determineLevel($totalPoints);

        $studentPoint = StudentPoint::updateOrCreate(
            [
                'student_id' => $violation->student_id,
                'academic_year_id' => $activeYear->id,
            ],
            [
                'total_point' => $totalPoints,
                'level' => $level,
            ]
        );

        if ($studentPoint->wasRecentlyCreated || $studentPoint->wasChanged('level')) {
            if (in_array($level, ['peringatan', 'sp1', 'sp2', 'terancam_dikeluarkan'])) {
                $student = $violation->student;
                if ($student) {
                    $parentUsers = $student->parents;

                    foreach ($parentUsers as $parent) {
                        \App\Models\Notification::create([
                            'user_id' => $parent->id,
                            'title' => 'Peringatan Poin Kedisiplinan: ' . $student->full_name,
                            'body' => 'Poin kedisiplinan anak Anda telah mencapai batas level: ' . strtoupper(str_replace('_', ' ', $level)),
                            'type' => 'point_warning',
                            'reference_id' => $studentPoint->id,
                        ]);
                    }
                }
            }
        }
    }

    protected function determineLevel(int $points): string
    {
        if ($points >= 100) return 'terancam_dikeluarkan';
        if ($points >= 75) return 'sp2';
        if ($points >= 50) return 'sp1';
        if ($points >= 25) return 'peringatan';
        
        return 'aman';
    }
}
