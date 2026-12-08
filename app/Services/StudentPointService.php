<?php

namespace App\Services;

use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\DisciplineStage;
use App\Models\RewardCategory;
use App\Models\Student;
use App\Models\StudentPoint;
use App\Models\StudentReward;
use App\Models\Violation;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Collection;

class StudentPointService
{
    /**
     * Initialize 100 starting points for a student in an academic year.
     */
    public function initializeForStudent(
        Student $student,
        ?AcademicYear $academicYear = null,
        ?AcademicPeriod $academicPeriod = null,
        ?string $stageCode = null
    ): StudentPoint {
        $academicYear = $academicYear ?? AcademicYear::current();
        $academicPeriod = $academicPeriod ?? AcademicPeriod::current();

        $stageCode = $stageCode ?? (DisciplineStage::forPoints(0)?->stage_code ?? DisciplineStage::orderBy('order')->first()?->stage_code ?? 'kategori_1');

        return StudentPoint::firstOrCreate(
            [
                'student_id' => $student->id,
                'academic_year_id' => $academicYear?->id,
            ],
            [
                'academic_period_id' => $academicPeriod?->id,
                'starting_point' => 100,
                'points_deducted' => 0,
                'points_rewarded' => 0,
                'remaining_point' => 100,
                'total_point' => 0,
                'total_reward_records' => 0,
                'level' => 'aman',
                'stage_code' => $stageCode,
                'last_recalculated_at' => now(),
            ]
        );
    }

    /**
     * Recalculate points for a student in an academic year.
     * Starting point is 100 (capital). Total points can exceed 100 via rewards!
     */
    public function recalculate(string $studentId, ?string $academicYearId = null, ?string $academicPeriodId = null): ?StudentPoint
    {
        if (! $academicYearId && $academicPeriodId) {
            $period = AcademicPeriod::find($academicPeriodId);
            $academicYearId = $period?->academic_year_id;
        }

        if (! $academicYearId) {
            $currentYear = AcademicYear::current();
            $academicYearId = $currentYear?->id;
        }

        if (! $academicYearId) {
            return null;
        }

        // Get all academic period IDs belonging to this academic year (Ganjil + Genap)
        $yearPeriodIds = AcademicPeriod::where('academic_year_id', $academicYearId)->pluck('id');

        // 1. Sum all violation points across the whole academic year
        $totalDeducted = (int) Violation::where('student_id', $studentId)
            ->whereIn('academic_period_id', $yearPeriodIds)
            ->sum('point_deducted');

        // 2. Sum all reward points across the whole academic year
        $totalRewarded = (int) StudentReward::where('student_id', $studentId)
            ->whereIn('academic_period_id', $yearPeriodIds)
            ->sum('point_awarded');

        $totalRewardRecords = (int) StudentReward::where('student_id', $studentId)
            ->whereIn('academic_period_id', $yearPeriodIds)
            ->count();

        $startingPoint = 100;
        $existing = StudentPoint::where('student_id', $studentId)
            ->where('academic_year_id', $academicYearId)
            ->first();

        if ($existing) {
            $startingPoint = $existing->starting_point ?: 100;
        }

        // 3. Calculate remaining points: starting (100) - deducted + rewarded (Uncapped: can exceed 100!)
        $remainingPoint = $startingPoint - $totalDeducted + $totalRewarded;

        // Match discipline stage for sanctions
        $stage = DisciplineStage::forPoints($totalDeducted);
        $stageCode = $stage?->stage_code ?? 'kategori_1';

        // Dynamic level reflecting positive standing
        $level = $this->determineStatusLevel($remainingPoint, $totalDeducted);

        $currentPeriod = AcademicPeriod::current();

        return StudentPoint::updateOrCreate(
            [
                'student_id' => $studentId,
                'academic_year_id' => $academicYearId,
            ],
            [
                'academic_period_id' => $academicPeriodId ?: $currentPeriod?->id,
                'starting_point' => $startingPoint,
                'points_deducted' => $totalDeducted,
                'points_rewarded' => $totalRewarded,
                'remaining_point' => $remainingPoint,
                'total_point' => $totalDeducted,
                'total_reward_records' => $totalRewardRecords,
                'level' => $level,
                'stage_code' => $stageCode,
                'last_recalculated_at' => now(),
            ]
        );
    }

    /**
     * Award on-time attendance reward if student attended on-time and not yet rewarded for this date.
     */
    public function awardOnTimeAttendance(Attendance $attendance): ?StudentReward
    {
        if ($attendance->status !== 'hadir') {
            return null;
        }

        $category = RewardCategory::where('code', 'ON_TIME_ATTENDANCE')
            ->where('is_active', true)
            ->first();

        if (! $category) {
            return null;
        }

        $date = $attendance->date instanceof CarbonInterface
            ? $attendance->date->toDateString()
            : (string) $attendance->date;

        // Check anti-duplication: max 1 reward per student per day for attendance
        $existing = StudentReward::where('student_id', $attendance->student_id)
            ->whereDate('date', $date)
            ->where('reward_category_id', $category->id)
            ->first();

        if ($existing) {
            return $existing;
        }

        $timeStr = $attendance->check_in_time ? $attendance->check_in_time->format('H:i') : '';
        $sourceStr = $attendance->source ? strtoupper($attendance->source) : 'SISTEM';
        $note = 'Hadir tepat waktu'.($timeStr ? " ({$timeStr} WIB via {$sourceStr})" : '');

        $reward = StudentReward::create([
            'student_id' => $attendance->student_id,
            'academic_period_id' => $attendance->academic_period_id,
            'reward_category_id' => $category->id,
            'attendance_id' => $attendance->id,
            'point_awarded' => $category->point_value,
            'date' => $date,
            'notes' => $note,
        ]);

        $this->recalculate($attendance->student_id, null, $attendance->academic_period_id);

        return $reward;
    }

    /**
     * Revoke attendance reward if attendance status was changed from 'hadir' to something else.
     */
    public function revokeAttendanceReward(Attendance $attendance): void
    {
        $deleted = StudentReward::where('attendance_id', $attendance->id)->delete();

        if ($deleted) {
            $this->recalculate($attendance->student_id, null, $attendance->academic_period_id);
        }
    }

    /**
     * Get top-ranked students by points (Leaderboard).
     */
    public function getTopStudents(?string $academicYearId = null, int $limit = 10): Collection
    {
        $academicYearId = $academicYearId ?: AcademicYear::current()?->id;

        return StudentPoint::with(['student.classRoom'])
            ->where('academic_year_id', $academicYearId)
            ->orderByDesc('remaining_point')
            ->orderByDesc('points_rewarded')
            ->take($limit)
            ->get();
    }

    /**
     * Initialize or reset points for all active students for a given academic year.
     */
    public function resetAnnualPoints(AcademicYear $academicYear): int
    {
        $currentPeriod = AcademicPeriod::current();
        $defaultStage = DisciplineStage::forPoints(0) ?? DisciplineStage::orderBy('order')->first();
        $stageCode = $defaultStage?->stage_code ?? 'kategori_1';

        $students = Student::all();
        $count = 0;

        foreach ($students as $student) {
            StudentPoint::updateOrCreate(
                [
                    'student_id' => $student->id,
                    'academic_year_id' => $academicYear->id,
                ],
                [
                    'academic_period_id' => $currentPeriod?->id,
                    'starting_point' => 100,
                    'points_deducted' => 0,
                    'points_rewarded' => 0,
                    'remaining_point' => 100,
                    'total_point' => 0,
                    'total_reward_records' => 0,
                    'level' => 'aman',
                    'stage_code' => $stageCode,
                    'last_recalculated_at' => now(),
                ]
            );
            $count++;
        }

        return $count;
    }

    /**
     * Determine standing level based on remaining points and violations.
     */
    protected function determineStatusLevel(int $remainingPoint, int $totalDeducted): string
    {
        if ($remainingPoint > 100) {
            return 'teladan';
        }

        if ($totalDeducted >= 100) {
            return 'terancam_dikeluarkan';
        }
        if ($totalDeducted >= 75) {
            return 'sp2';
        }
        if ($totalDeducted >= 50) {
            return 'sp1';
        }
        if ($totalDeducted >= 25) {
            return 'peringatan';
        }

        return 'aman';
    }
}
