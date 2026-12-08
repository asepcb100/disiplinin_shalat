<?php

namespace App\Observers;

use App\Models\Notification;
use App\Models\Student;
use App\Models\StudentPoint;
use App\Models\Violation;
use App\Services\StudentPointService;

class ViolationObserver
{
    public function __construct(
        protected StudentPointService $pointService
    ) {}

    /**
     * Handle the Violation "created" event.
     */
    public function created(Violation $violation): void
    {
        $studentPoint = $this->recalculate($violation->student_id, $violation->academic_period_id);
        $this->notifyParentsAboutViolation($violation, $studentPoint);
    }

    /**
     * Handle the Violation "updated" event.
     */
    public function updated(Violation $violation): void
    {
        $original = $violation->getOriginal();

        $affected = [
            [$original['student_id'] ?? null, $original['academic_period_id'] ?? null],
            [$violation->student_id, $violation->academic_period_id],
        ];

        $seen = [];

        foreach ($affected as [$studentId, $academicPeriodId]) {
            $key = $studentId.'|'.$academicPeriodId;

            if (! $studentId || ! $academicPeriodId || isset($seen[$key])) {
                continue;
            }

            $seen[$key] = true;

            $this->recalculate($studentId, $academicPeriodId);
        }
    }

    /**
     * Handle the Violation "deleted" event.
     */
    public function deleted(Violation $violation): void
    {
        $this->recalculate($violation->student_id, $violation->academic_period_id);
    }

    /**
     * Recompute the stored point total for one student.
     */
    public function recalculate(?string $studentId, ?string $academicPeriodId): ?StudentPoint
    {
        if (! $studentId) {
            return null;
        }

        $studentPoint = $this->pointService->recalculate($studentId, null, $academicPeriodId);

        if ($studentPoint && ($studentPoint->wasRecentlyCreated || $studentPoint->wasChanged('stage_code') || $studentPoint->wasChanged('level'))) {
            $this->notifyParentsAboutLevel($studentPoint);
        }

        return $studentPoint;
    }

    protected function notifyParentsAboutViolation(Violation $violation, ?StudentPoint $studentPoint = null): void
    {
        $student = $violation->student;

        if (! $student) {
            return;
        }

        $sisaText = $studentPoint ? ' Sisa poin kedisiplinan saat ini: '.$studentPoint->remaining_point.' poin.' : '';

        foreach ($student->parents as $parent) {
            Notification::create([
                'user_id' => $parent->id,
                'title' => 'Catatan Pelanggaran Baru: '.$student->full_name,
                'body' => 'Siswa mendapat catatan pelanggaran dengan potongan poin sebesar '.$violation->point_deducted.'.'.$sisaText,
                'type' => 'violation_recorded',
                'reference_id' => $violation->id,
            ]);
        }
    }

    protected function notifyParentsAboutLevel(StudentPoint $studentPoint): void
    {
        $student = Student::find($studentPoint->student_id);

        if (! $student) {
            return;
        }

        $stageName = $studentPoint->stage?->name ?? strtoupper($studentPoint->stage_code ?? $studentPoint->level);

        $body = $studentPoint->isCritical()
            ? "PERINGATAN KRITIS: Poin kedisiplinan {$student->full_name} telah mencapai batas ({$studentPoint->remaining_point} poin). Harap segera menghadap ke sekolah."
            : "Poin kedisiplinan {$student->full_name} kini tersisa {$studentPoint->remaining_point} poin (Tahap Pembinaan: {$stageName}).";

        foreach ($student->parents as $parent) {
            Notification::create([
                'user_id' => $parent->id,
                'title' => 'Peringatan Poin Kedisiplinan: '.$student->full_name,
                'body' => $body,
                'type' => 'point_warning',
                'reference_id' => $studentPoint->id,
            ]);
        }
    }
}
