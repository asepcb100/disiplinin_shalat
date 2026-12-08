<?php

namespace App\Console\Commands;

use App\Models\Violation;
use App\Observers\ViolationObserver;
use Illuminate\Console\Command;

class RebuildStudentPoints extends Command
{
    protected $signature = 'points:rebuild {--student= : Only rebuild a single student UUID}';

    protected $description = 'Recompute student_points totals from the recorded violations';

    public function handle(ViolationObserver $observer): int
    {
        $pairs = Violation::query()
            ->select('student_id', 'academic_period_id')
            ->distinct()
            ->when($this->option('student'), fn ($query, $studentId) => $query->where('student_id', $studentId))
            ->orderBy('student_id')
            ->orderBy('academic_period_id')
            ->get();

        $rebuilt = 0;

        foreach ($pairs as $pair) {
            $observer->recalculate($pair->student_id, $pair->academic_period_id);
            $rebuilt++;
        }

        $untracked = Violation::query()
            ->whereNull('academic_period_id')
            ->when($this->option('student'), fn ($query, $studentId) => $query->where('student_id', $studentId))
            ->count();

        $this->info("Rebuilt {$rebuilt} student point total(s).");

        if ($untracked > 0) {
            $this->warn("{$untracked} violation(s) have a date outside every academic year and were skipped.");
        }

        return self::SUCCESS;
    }
}
