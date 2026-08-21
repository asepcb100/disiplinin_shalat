<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Student;
use App\Models\Attendance;
use App\Models\Notification;
use App\Models\User;
use Carbon\Carbon;

class CheckConsecutiveAbsences extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'kesiswaan:check-absences';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for consecutive absences and send attendance alerts';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $students = Student::all();
        $today = Carbon::today();
        
        // We want to check for 3 consecutive days of 'alpa'
        // For simplicity, we check the last 3 recorded attendance dates for each student
        
        foreach ($students as $student) {
            $lastAbsences = Attendance::where('student_id', $student->id)
                ->orderBy('date', 'desc')
                ->limit(3)
                ->get();
            
            if ($lastAbsences->count() === 3 && $lastAbsences->every(fn($a) => $a->status === 'alpa')) {
                // Check if we already sent a notification today to prevent spam
                $alreadySent = Notification::where('type', 'attendance_alert')
                    ->where('reference_id', $student->id)
                    ->whereDate('created_at', $today)
                    ->exists();

                if (!$alreadySent) {
                    $this->sendAlert($student);
                }
            }
        }

        $this->info('Absences checked successfully.');
    }

    protected function sendAlert(Student $student)
    {
        // Notify parents
        $parentUsers = $student->parents;

        foreach ($parentUsers as $parent) {
            Notification::create([
                'user_id' => $parent->id,
                'title' => 'Peringatan Absensi: ' . $student->full_name,
                'body' => 'Anak Anda tercatat tidak hadir (Alpa) selama 3 hari berturut-turut. Mohon segera hubungi wali kelas.',
                'type' => 'attendance_alert',
                'reference_id' => $student->id,
            ]);
        }

        // We can also notify the homeroom teacher here
        $classRoom = $student->classRoom;
        if ($classRoom && $classRoom->homeroomTeacher && $classRoom->homeroomTeacher->user_id) {
            Notification::create([
                'user_id' => $classRoom->homeroomTeacher->user_id,
                'title' => 'Peringatan Absensi: ' . $student->full_name,
                'body' => 'Siswa ' . $student->full_name . ' tercatat tidak hadir (Alpa) selama 3 hari berturut-turut.',
                'type' => 'attendance_alert',
                'reference_id' => $student->id,
            ]);
        }
    }
}
