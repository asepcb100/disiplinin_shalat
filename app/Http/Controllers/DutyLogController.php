<?php

namespace App\Http\Controllers;

use App\Models\AcademicPeriod;
use App\Models\Attendance;
use App\Models\AttendanceRule;
use App\Models\DutyLog;
use App\Services\LateViolationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DutyLogController extends Controller
{
    public function index()
    {
        $logs = DutyLog::with(['schedule.teacher', 'student'])->latest()->get();

        return view('duty_logs.index', compact('logs'));
    }

    public function create()
    {
        return view('duty_logs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'duty_schedule_id' => 'required|exists:duty_schedules,id',
            'student_id' => 'nullable|exists:students,id',
            'activity_type' => 'required|in:terlambat,izin_keluar,tamu,kejadian_lain',
            'time' => 'required|date_format:H:i',
            'description' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $log = DutyLog::create($validated);

            // Sync with attendance if the activity is "terlambat" and a student is selected
            if ($log->activity_type === 'terlambat' && $log->student_id) {
                $this->syncAttendance($log);
            }

            DB::commit();

            return redirect()->route('duty-logs.index')->with('success', 'Duty log created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Failed to create duty log.')->withInput();
        }
    }

    protected function syncAttendance(DutyLog $log)
    {
        $activePeriod = AcademicPeriod::current();
        if (! $activePeriod) {
            return;
        }

        // Ensure we have the student's class room
        $student = $log->student;
        if (! $student || ! $student->class_id) {
            return;
        }

        $schedule = $log->schedule;

        Attendance::updateOrCreate(
            [
                'student_id' => $log->student_id,
                'date' => $schedule->date,
                // Assumes daily attendance doesn't use time_slot_id for this sync
            ],
            [
                'class_id' => $student->class_id,
                'academic_period_id' => $activePeriod->id,
                'status' => 'terlambat',
                'check_in_time' => $log->time,
                'recorded_by' => auth()->id() ?? $schedule->teacher->user_id, // Fallback to scheduled teacher's user_id if not authenticated
                'notes' => 'Otomatis dicatat oleh Guru Piket (Keterlambatan)',
            ]
        );

        // Auto-create violation jika terlambat
        $shift = $student->classRoom->shift ?? 'full';
        $rule = AttendanceRule::getTodayRule($shift);
        $lateThreshold = $rule?->late_threshold_time ?? '07:15:00';
        $minutesLate = max(0, (int) Carbon::parse($lateThreshold)->diffInMinutes(Carbon::parse($log->time)));

        if ($minutesLate > 0) {
            app(LateViolationService::class)->handleLateAttendance($student, $minutesLate, 'Guru Piket');
        }
    }

    public function destroy(DutyLog $dutyLog)
    {
        $dutyLog->delete();

        return redirect()->route('duty-logs.index')->with('success', 'Duty log deleted successfully.');
    }
}
