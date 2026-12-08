<?php

namespace App\Http\Controllers;

use App\Models\ClassRoom;
use App\Models\Sanction;
use App\Models\Schedule;
use App\Models\Teacher;
use App\Models\TeacherSubject;
use App\Models\Violation;

class WalikelasController extends Controller
{
    public function myClass()
    {
        $user = auth()->user();
        $teacher = $user->teacher;
        $activePeriod = Teacher::workloadPeriod();

        $classRoom = null;
        $students = collect();
        $scheduleEntries = collect();
        $teachers = collect();

        if ($teacher) {
            $classRoom = ClassRoom::with('students.classRoom')
                ->where('homeroom_teacher_id', $teacher->id)
                ->when($activePeriod, fn ($q) => $q->where('academic_period_id', $activePeriod->id))
                ->first();

            if ($classRoom) {
                $students = $classRoom->students()->orderBy('full_name')->get();

                $schedule = Schedule::where('class_id', $classRoom->id)
                    ->when($activePeriod, fn ($q) => $q->where('academic_period_id', $activePeriod->id))
                    ->first();

                if ($schedule) {
                    $scheduleEntries = $schedule->entries()
                        ->with(['timeSlot', 'subject', 'teacher.user', 'room'])
                        ->join('time_slots', 'time_slots.id', '=', 'schedule_entries.time_slot_id')
                        ->orderBy('schedule_entries.day_of_week')
                        ->orderBy('time_slots.sequence')
                        ->select('schedule_entries.*')
                        ->get();
                }

                $teachers = TeacherSubject::where('class_room_id', $classRoom->id)
                    ->with(['teacher.user', 'subject'])
                    ->get()
                    ->groupBy('teacher_id')
                    ->map(function ($loads, $teacherId) {
                        $teacher = $loads->first()->teacher;
                        $subjects = $loads->pluck('subject->name')->filter()->values();

                        return [
                            'teacher' => $teacher,
                            'subjects' => $subjects,
                        ];
                    })
                    ->values();
            }
        }

        $daysLabel = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'];

        return view('walikelas.my-class', compact('classRoom', 'students', 'scheduleEntries', 'teachers', 'activePeriod', 'daysLabel') + [
            // Blade still reads $activeAcademic for the year label; the owning
            // agent switches the view over to the period.
            'activeAcademic' => $activePeriod?->academicYear,
        ]);
    }

    public function myClassViolations()
    {
        $user = auth()->user();
        $teacher = $user->teacher;
        $activePeriod = Teacher::workloadPeriod();

        $classRoom = null;
        $students = collect();
        $studentViolations = collect();

        if ($teacher) {
            $classRoom = ClassRoom::where('homeroom_teacher_id', $teacher->id)
                ->when($activePeriod, fn ($q) => $q->where('academic_period_id', $activePeriod->id))
                ->first();

            if ($classRoom) {
                $students = $classRoom->students()->orderBy('full_name')->get();

                $studentIds = $students->pluck('id');

                $violations = Violation::with(['category', 'reporter'])
                    ->whereIn('student_id', $studentIds)
                    ->orderBy('date', 'desc')
                    ->get()
                    ->groupBy('student_id');

                $studentViolations = $students->map(function ($student) use ($violations) {
                    $vList = $violations->get($student->id, collect());

                    return [
                        'student' => $student,
                        'total_points' => $vList->sum('point_deducted'),
                        'count' => $vList->count(),
                        'violations' => $vList,
                    ];
                })->sortByDesc('total_points')->values();
            }
        }

        return view('walikelas.my-class-violations', compact('classRoom', 'studentViolations'));
    }

    public function myClassSanctions()
    {
        $user = auth()->user();
        $teacher = $user->teacher;
        $activePeriod = Teacher::workloadPeriod();

        $classRoom = null;
        $students = collect();
        $studentSanctions = collect();

        if ($teacher) {
            $classRoom = ClassRoom::where('homeroom_teacher_id', $teacher->id)
                ->when($activePeriod, fn ($q) => $q->where('academic_period_id', $activePeriod->id))
                ->first();

            if ($classRoom) {
                $students = $classRoom->students()->orderBy('full_name')->get();

                $studentIds = $students->pluck('id');

                $sanctions = Sanction::with(['violation.category', 'handler'])
                    ->whereIn('student_id', $studentIds)
                    ->orderBy('sanction_date', 'desc')
                    ->get()
                    ->groupBy('student_id');

                $studentSanctions = $students->map(function ($student) use ($sanctions) {
                    $sList = $sanctions->get($student->id, collect());

                    return [
                        'student' => $student,
                        'count' => $sList->count(),
                        'sanctions' => $sList,
                    ];
                })->sortByDesc('count')->values();
            }
        }

        return view('walikelas.my-class-sanctions', compact('classRoom', 'studentSanctions'));
    }
}
