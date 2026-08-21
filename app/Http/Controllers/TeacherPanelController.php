<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Teacher;
use App\Models\TeacherSubject;
use Illuminate\Http\Request;

class TeacherPanelController extends Controller
{
    public function mySchedule()
    {
        $user = auth()->user();
        $teacher = $user->teacher;

        if (! $teacher) {
            return redirect()->route('dashboard')->with('error', 'Akun tidak terkait dengan data guru.');
        }

        $activeYear = AcademicYear::where('is_active', true)->first();
        if (! $activeYear) {
            return redirect()->route('dashboard')->with('error', 'Tidak ada tahun ajaran aktif.');
        }

        $dayMapReverse = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday'];
        $days = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'];
        $timeSlots = \App\Models\TimeSlot::orderBy('sequence')->orderBy('start_time')->get();

        $entries = \App\Models\ScheduleEntry::with(['subject', 'room', 'schedule.classRoom'])
            ->whereHas('schedule', fn($q) => $q->where('academic_year_id', $activeYear->id))
            ->where('teacher_id', $teacher->id)
            ->get();

        $grid = [];
        foreach ($entries as $entry) {
            $grid[$entry->day_of_week][$entry->time_slot_id][] = $entry;
        }

        return view('teacher.my-schedule', compact('teacher', 'activeYear', 'days', 'timeSlots', 'grid'));
    }

    public function mySubjects()
    {
        $user = auth()->user();
        $teacher = $user->teacher;

        if (! $teacher) {
            return redirect()->route('dashboard')->with('error', 'Akun tidak terkait dengan data guru.');
        }

        $activeYear = AcademicYear::where('is_active', true)->first();

        $subjects = TeacherSubject::with(['subject', 'classRoom'])
            ->where('teacher_id', $teacher->id)
            ->when($activeYear, fn($q) => $q->whereHas('classRoom', fn($cq) => $cq->where('academic_year_id', $activeYear->id)))
            ->orderBy('subject_id')
            ->get()
            ->groupBy('subject_id')
            ->map(fn($loads) => [
                'subject' => $loads->first()->subject,
                'classes' => $loads->pluck('classRoom')->filter(),
                'hours' => $loads->sum('hours'),
            ])
            ->values();

        return view('teacher.my-subjects', compact('teacher', 'subjects', 'activeYear'));
    }

    public function lainnya()
    {
        $user = auth()->user();
        $teacher = $user->teacher;

        return view('teacher.lainnya', compact('user', 'teacher'));
    }
}
