<?php

namespace App\Console\Commands;

use App\Models\AcademicYear;
use App\Models\Student;
use App\Services\StudentPointService;
use Illuminate\Console\Command;

class InitStudentPoints extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'discipline:init-points {--academic-year= : Specific academic year UUID} {--recalculate : Also recalculate existing violations}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Initialize 100 starting discipline points for students in the active academic year';

    /**
     * Execute the console command.
     */
    public function handle(StudentPointService $pointService): int
    {
        $yearId = $this->option('academic-year');
        $academicYear = $yearId ? AcademicYear::find($yearId) : AcademicYear::current();

        if (! $academicYear) {
            $this->error('Tahun pelajaran aktif tidak ditemukan.');

            return self::FAILURE;
        }

        $this->info("Menginisialisasi poin siswa untuk Tahun Pelajaran: {$academicYear->year_label}...");

        $students = Student::all();
        $bar = $this->output->createProgressBar($students->count());
        $bar->start();

        $count = 0;
        $recalcCount = 0;

        foreach ($students as $student) {
            $pointService->initializeForStudent($student, $academicYear);
            $count++;

            if ($this->option('recalculate')) {
                $pointService->recalculate($student->id, $academicYear->id);
                $recalcCount++;
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();

        $this->info("Berhasil menginisialisasi poin untuk {$count} siswa.");
        if ($recalcCount > 0) {
            $this->info("Berhasil merekapitulasi pelanggaran untuk {$recalcCount} siswa.");
        }

        return self::SUCCESS;
    }
}
