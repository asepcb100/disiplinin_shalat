<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentCardRequest;
use App\Http\Requests\UpdateStudentCardRequest;
use App\Models\AcademicPeriod;
use App\Models\ClassRoom;
use App\Models\SchoolProfile;
use App\Models\Student;
use App\Models\StudentCard;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class StudentCardController extends Controller
{
    public function index(Request $request)
    {
        // Auto sync cards for students who don't have a student card record yet
        $activePeriod = AcademicPeriod::current();
        $studentsWithoutCard = Student::doesntHave('cards')->get();
        if ($activePeriod && $studentsWithoutCard->isNotEmpty()) {
            $latestCard = StudentCard::whereYear('created_at', date('Y'))->orderBy('card_number', 'desc')->first();
            $sequence = $latestCard ? intval(substr($latestCard->card_number, -4)) : 0;

            foreach ($studentsWithoutCard as $st) {
                $sequence++;
                $cardNumber = date('Y').'-'.str_pad($sequence, 4, '0', STR_PAD_LEFT);
                $rfidUid = 'RFID-'.$st->nis;
                if (StudentCard::where('rfid_uid', $rfidUid)->exists()) {
                    $rfidUid = 'RFID-'.$st->nis.'-'.rand(10, 99);
                }

                StudentCard::create([
                    'student_id' => $st->id,
                    'rfid_uid' => $rfidUid,
                    'card_number' => $cardNumber,
                    'status' => 'aktif',
                    'issued_date' => now(),
                    'valid_until' => now()->addYears(3),
                    'academic_period_id' => $activePeriod->id,
                ]);
            }
        }

        $query = StudentCard::with(['student.classRoom', 'academicPeriod.academicYear']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('student', function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%");
            })->orWhere('card_number', 'like', "%{$search}%")
                ->orWhere('rfid_uid', 'like', "%{$search}%");
        }

        if ($request->filled('class_id')) {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('class_id', $request->class_id);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('academic_period_id')) {
            $query->where('academic_period_id', $request->academic_period_id);
        }

        $cards = $query->latest()->paginate(9)->withQueryString();

        $totalCards = StudentCard::count();
        $activeCards = StudentCard::where('status', 'aktif')->count();
        $activeQrCodes = StudentCard::whereHas('student', fn ($q) => $q->whereNotNull('nis'))->count();
        $connectedRfid = StudentCard::whereNotNull('rfid_uid')->where('rfid_uid', '!=', '')->count();
        $schoolProfile = SchoolProfile::first();

        if ($request->ajax()) {
            return view('student-cards.partials.list', compact('cards', 'schoolProfile'))->render();
        }

        $classes = ClassRoom::orderBy('grade')->orderBy('name')->get();
        $academicPeriods = AcademicPeriod::with('academicYear')->orderByDesc('start_date')->get();

        return view('student-cards.index', compact(
            'cards', 'classes', 'academicPeriods', 'schoolProfile',
            'totalCards', 'activeCards', 'activeQrCodes', 'connectedRfid'
        ) + [
            // Blade still reads $academicYears; converted in the view pass.
            'academicYears' => $academicPeriods,
        ]);
    }

    public function create()
    {
        $students = Student::with('classRoom')->orderBy('full_name')->get();
        $academicPeriods = AcademicPeriod::with('academicYear')->orderByDesc('start_date')->get();

        return view('student-cards.create', compact('students', 'academicPeriods') + [
            // Blade still reads $academicYears; converted in the view pass.
            'academicYears' => $academicPeriods,
        ]);
    }

    public function store(StoreStudentCardRequest $request)
    {
        $validated = $request->validated();

        // Generate a unique card number (Year-Sequence)
        $latestCard = StudentCard::whereYear('created_at', date('Y'))->orderBy('card_number', 'desc')->first();
        $sequence = $latestCard ? intval(substr($latestCard->card_number, -4)) + 1 : 1;
        $validated['card_number'] = date('Y').'-'.str_pad($sequence, 4, '0', STR_PAD_LEFT);

        StudentCard::create($validated);

        return redirect()->route('student-cards.index')
            ->with('success', 'Kartu Pelajar berhasil diterbitkan.');
    }

    public function show(StudentCard $studentCard)
    {
        $studentCard->load(['student.classRoom', 'academicPeriod.academicYear', 'replacementCard', 'previousCard']);
        $schoolProfile = SchoolProfile::first();

        return view('student-cards.show', compact('studentCard', 'schoolProfile'));
    }

    public function edit(StudentCard $studentCard)
    {
        $students = Student::with('classRoom')->orderBy('full_name')->get();

        return view('student-cards.edit', compact('studentCard', 'students'));
    }

    public function update(UpdateStudentCardRequest $request, StudentCard $studentCard)
    {
        $studentCard->update($request->validated());

        return redirect()->route('student-cards.show', $studentCard->id)
            ->with('success', 'Status kartu berhasil diperbarui.');
    }

    public function printCard(StudentCard $studentCard)
    {
        $studentCard->load(['student.classRoom', 'academicPeriod.academicYear']);
        $schoolProfile = SchoolProfile::first();

        // Mark as printed
        if (! $studentCard->printed_at) {
            $studentCard->update(['printed_at' => now()]);
        }

        $pdf = Pdf::loadView('student-cards.print', [
            'cards' => [$studentCard],
            'schoolProfile' => $schoolProfile,
        ]);

        $pdf->setPaper([0, 0, 243.78, 153.07], 'landscape'); // 8.6cm x 5.4cm in points

        return $pdf->stream('kartu-pelajar-'.$studentCard->student->nis.'.pdf');
    }

    public function printBatch(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:class_rooms,id',
            'status' => 'nullable|in:aktif,hilang,rusak,tidak_berlaku',
        ]);

        $query = StudentCard::with(['student.classRoom', 'academicPeriod.academicYear'])
            ->whereHas('student', function ($q) use ($request) {
                $q->where('class_id', $request->class_id);
            });

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->where('status', 'aktif');
        }

        $cards = $query->get();

        if ($cards->isEmpty()) {
            return back()->with('error', 'Tidak ada kartu pelajar yang ditemukan untuk filter tersebut.');
        }

        $schoolProfile = SchoolProfile::first();

        StudentCard::whereIn('id', $cards->pluck('id'))->update(['printed_at' => now()]);

        $pdf = Pdf::loadView('student-cards.print', compact('cards', 'schoolProfile'));
        $pdf->setPaper([0, 0, 243.78, 153.07], 'landscape'); // 8.6cm x 5.4cm in points

        return $pdf->stream('batch-kartu-pelajar.pdf');
    }
}
