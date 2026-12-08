<?php

namespace App\Http\Controllers;

use App\Models\AcademicPeriod;
use App\Models\ScheduleEntry;
use App\Models\TeacherSubject;
use App\Models\TimeSlot;

class TeacherPanelController extends Controller
{
    public function mySchedule()
    {
        $user = auth()->user();
        $teacher = $user->teacher;

        if (! $teacher) {
            return redirect()->route('dashboard')->with('error', 'Akun tidak terkait dengan data guru.');
        }

        $activePeriod = AcademicPeriod::current();
        if (! $activePeriod) {
            return redirect()->route('dashboard')->with('error', 'Tidak ada periode akademik aktif.');
        }

        $activeYear = $activePeriod->academicYear;

        $dayMapReverse = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday'];
        $days = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'];
        $timeSlots = TimeSlot::orderBy('sequence')->orderBy('start_time')->get();

        $entries = ScheduleEntry::with(['subject', 'room', 'schedule.classRoom'])
            ->whereHas('schedule', fn ($q) => $q->where('academic_period_id', $activePeriod->id))
            ->where('teacher_id', $teacher->id)
            ->get();

        $grid = [];
        foreach ($entries as $entry) {
            $grid[$entry->day_of_week][$entry->time_slot_id][] = $entry;
        }

        return view('teacher.my-schedule', compact('teacher', 'activePeriod', 'activeYear', 'days', 'timeSlots', 'grid'));
    }

    public function mySubjects()
    {
        $user = auth()->user();
        $teacher = $user->teacher;

        if (! $teacher) {
            return redirect()->route('dashboard')->with('error', 'Akun tidak terkait dengan data guru.');
        }

        $activePeriod = AcademicPeriod::current();
        $activeYear = $activePeriod?->academicYear;

        $subjects = TeacherSubject::with(['subject', 'classRoom'])
            ->where('teacher_id', $teacher->id)
            ->when($activePeriod, fn ($q) => $q->whereHas('classRoom', fn ($cq) => $cq->where('academic_period_id', $activePeriod->id)))
            ->orderBy('subject_id')
            ->get()
            ->groupBy('subject_id')
            ->map(fn ($loads) => [
                'subject' => $loads->first()->subject,
                'classes' => $loads->pluck('classRoom')->filter(),
                'hours' => $loads->sum('hours'),
            ])
            ->values();

        return view('teacher.my-subjects', compact('teacher', 'subjects', 'activePeriod', 'activeYear'));
    }

    public function lainnya()
    {
        $user = auth()->user();
        $teacher = $user->teacher;

        return view('teacher.lainnya', compact('user', 'teacher'));
    }
}
