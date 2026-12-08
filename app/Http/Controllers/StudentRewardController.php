<?php

namespace App\Http\Controllers;

use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\RewardCategory;
use App\Models\Student;
use App\Models\StudentPoint;
use App\Models\StudentReward;
use App\Services\StudentPointService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StudentRewardController extends Controller
{
    public function __construct(
        protected StudentPointService $pointService
    ) {}

    /**
     * Display a listing of student rewards with summary statistics.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $isStudent = $user && ($user->hasRole('student') || $user->role === 'student');
        $student = $isStudent ? $user->student : null;
        $activePeriod = AcademicPeriod::current();
        $activeYear = AcademicYear::active();

        if ($isStudent && $student) {
            $totalRewards = StudentReward::where('student_id', $student->id)->count();
            $totalPointsAwarded = (int) StudentReward::where('student_id', $student->id)->sum('point_awarded');
            $uniqueStudentsRewarded = 1;
            $monthRewards = StudentReward::where('student_id', $student->id)
                ->whereMonth('date', now()->month)
                ->whereYear('date', now()->year)
                ->count();

            $studentPoint = $student->points()->where('academic_year_id', $activeYear?->id)->first();
            $myRemainingPoints = $studentPoint ? $studentPoint->remaining_point : (100 + $totalPointsAwarded);
            $myRank = StudentPoint::where('remaining_point', '>', $myRemainingPoints)->count() + 1;
            $totalStudents = StudentPoint::count();
        } else {
            $totalRewards = StudentReward::count();
            $totalPointsAwarded = (int) StudentReward::sum('point_awarded');
            $uniqueStudentsRewarded = StudentReward::distinct('student_id')->count('student_id');
            $monthRewards = StudentReward::whereMonth('date', now()->month)
                ->whereYear('date', now()->year)
                ->count();
            $studentPoint = null;
            $myRemainingPoints = 100;
            $myRank = 1;
            $totalStudents = Student::count();
        }

        $classes = ClassRoom::orderBy('name')->get();
        $categories = RewardCategory::where('is_active', true)->orderBy('name')->get();

        return view('student-rewards.index', compact(
            'totalRewards',
            'totalPointsAwarded',
            'uniqueStudentsRewarded',
            'monthRewards',
            'classes',
            'categories',
            'activePeriod',
            'isStudent',
            'student',
            'studentPoint',
            'myRemainingPoints',
            'myRank',
            'totalStudents'
        ));
    }

    /**
     * Server-side DataTables endpoint for student rewards list.
     */
    public function data(Request $request): JsonResponse
    {
        $user = Auth::user();
        $isStudent = $user && ($user->hasRole('student') || $user->role === 'student');
        $currentStudent = $isStudent ? $user->student : null;

        $query = StudentReward::with(['student.classRoom', 'category', 'awarder']);

        if ($isStudent && $currentStudent) {
            $query->where('student_id', $currentStudent->id);
            $totalRecords = StudentReward::where('student_id', $currentStudent->id)->count();
        } else {
            $totalRecords = StudentReward::count();
        }

        // Search filter
        $searchValue = trim((string) $request->input('search.value', ''));
        if ($searchValue !== '') {
            $query->where(function ($q) use ($searchValue) {
                $q->where('notes', 'like', "%{$searchValue}%")
                    ->orWhereHas('student', function ($sq) use ($searchValue) {
                        $sq->where('full_name', 'like', "%{$searchValue}%")
                            ->orWhere('nis', 'like', "%{$searchValue}%")
                            ->orWhere('nisn', 'like', "%{$searchValue}%");
                    })
                    ->orWhereHas('category', function ($cq) use ($searchValue) {
                        $cq->where('name', 'like', "%{$searchValue}%")
                            ->orWhere('code', 'like', "%{$searchValue}%");
                    })
                    ->orWhereHas('awarder', function ($uq) use ($searchValue) {
                        $uq->where('name', 'like', "%{$searchValue}%");
                    });
            });
        }

        // Filter by class_id (only if not student)
        if (! $isStudent && $request->filled('class_id')) {
            $query->whereHas('student', function ($sq) use ($request) {
                $sq->where('class_id', $request->class_id);
            });
        }

        // Filter by category_id
        if ($request->filled('category_id')) {
            $query->where('reward_category_id', $request->category_id);
        }

        $filteredRecords = (clone $query)->count();

        // Sorting
        $columns = ['date', 'student_id', 'reward_category_id', 'point_awarded', 'date', 'notes', 'awarded_by', 'id'];
        $orderColIndex = $request->input('order.0.column', 0);
        $orderDir = $request->input('order.0.dir', 'desc');
        $orderCol = $columns[$orderColIndex] ?? 'date';
        $query->orderBy($orderCol, $orderDir);

        // Pagination
        $start = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 20);
        if ($length > 0) {
            $query->skip($start)->take($length);
        }

        $rewards = $query->get();

        $data = [];
        $no = $start + 1;

        foreach ($rewards as $r) {
            $student = $r->student;

            $studentHtml = '<div class="min-w-0">
                <span class="font-black text-slate-800 text-xs sm:text-sm block leading-tight truncate">'.e($student?->full_name ?? '-').'</span>
                <span class="text-[11px] text-slate-400 font-bold block mt-0.5">
                    NIS: '.e($student?->nis ?? '-').' &bull; <span class="text-slate-600 font-black">'.e($student?->classRoom?->name ?? '-').'</span>
                </span>
            </div>';

            $categoryHtml = '<div class="min-w-0">
                <span class="font-bold text-slate-800 text-xs block">'.e($r->category?->name ?? 'Reward Apresiasi').'</span>
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 mt-0.5 block">'.e($r->category?->code ?? 'REWARD').'</span>
            </div>';

            $pointHtml = '<span class="px-2.5 py-1 rounded-xl bg-emerald-100 text-emerald-800 text-xs font-black shadow-xs inline-flex items-center gap-1">
                <span>+'.$r->point_awarded.'</span>
                <span class="text-[10px] text-emerald-600 uppercase">Pts</span>
            </span>';

            $dateHtml = '<span class="text-xs font-bold text-slate-700 whitespace-nowrap">'.($r->date ? $r->date->format('d M Y') : '-').'</span>';

            $notesHtml = '<span class="text-xs font-medium text-slate-600 line-clamp-2 max-w-xs block leading-relaxed">'.e($r->notes ?? '-').'</span>';

            $awarderHtml = '<span class="text-xs font-semibold text-slate-500 block">'.e($r->awarder?->name ?? 'Sistem Otomatis').'</span>';

            $row = [
                $no++,
                $studentHtml,
                $categoryHtml,
                $pointHtml,
                $dateHtml,
                $notesHtml,
                $awarderHtml,
            ];

            if (! $isStudent) {
                $editUrl = route('student-rewards.edit', $r->id);
                $destroyUrl = route('student-rewards.destroy', $r->id);
                $csrf = csrf_field();
                $method = method_field('DELETE');

                $actionsHtml = '<div class="flex items-center justify-end gap-1.5">
                    <a href="'.$editUrl.'" class="p-2 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-xl transition" title="Edit Reward">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </a>
                    <form action="'.$destroyUrl.'" method="POST" onsubmit="return confirm(\'Batalkan pemberian reward ini?\');" class="inline m-0">
                        '.$csrf.'
                        '.$method.'
                        <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition" title="Hapus">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>';

                $row[] = $actionsHtml;
            }

            $data[] = $row;
        }

        return response()->json([
            'draw' => (int) $request->input('draw', 1),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data,
        ]);
    }

    /**
     * Show the form for creating a new student reward using cart concept.
     */
    public function create(): View
    {
        $this->ensureNotStudent();

        $activePeriod = AcademicPeriod::current();
        $categories = RewardCategory::where('is_active', true)->orderBy('name')->get();
        $classes = ClassRoom::orderBy('name')->get();
        $students = Student::with('classRoom:id,name')
            ->orderBy('full_name')
            ->get(['id', 'full_name', 'nis', 'nisn', 'class_id']);

        return view('student-rewards.create', compact('categories', 'classes', 'students', 'activePeriod'));
    }

    /**
     * Store a newly created student reward (bulk cart or single).
     */
    public function store(Request $request): RedirectResponse
    {
        $this->ensureNotStudent();

        $request->validate([
            'reward_category_id' => ['required', 'uuid', 'exists:reward_categories,id'],
            'date' => ['required', 'date'],
            // Bulk cart array
            'rewards' => ['nullable', 'array'],
            'rewards.*.student_id' => ['required_with:rewards', 'uuid', 'exists:students,id'],
            'rewards.*.point' => ['nullable', 'integer', 'min:1'],
            'rewards.*.notes' => ['nullable', 'string', 'max:500'],
            // Fallback for single student submission
            'student_id' => ['nullable', 'uuid', 'exists:students,id'],
            'custom_point' => ['nullable', 'integer', 'min:1'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $category = RewardCategory::findOrFail($request->reward_category_id);
        $activePeriod = AcademicPeriod::current();
        $count = 0;
        $affectedStudentIds = [];

        if ($request->filled('rewards') && is_array($request->rewards)) {
            foreach ($request->rewards as $item) {
                if (empty($item['student_id'])) {
                    continue;
                }

                $point = ! empty($item['point']) ? (int) $item['point'] : ($request->custom_point ?: $category->point_value);
                $note = ! empty($item['notes']) ? $item['notes'] : ($request->notes ?: $category->name);

                StudentReward::create([
                    'student_id' => $item['student_id'],
                    'academic_period_id' => $activePeriod?->id,
                    'reward_category_id' => $category->id,
                    'point_awarded' => $point,
                    'date' => $request->date,
                    'notes' => $note,
                    'awarded_by' => Auth::id(),
                ]);

                $affectedStudentIds[] = $item['student_id'];
                $count++;
            }
        } elseif ($request->filled('student_id')) {
            $point = $request->custom_point ?: $category->point_value;
            $note = $request->notes ?: $category->name;

            StudentReward::create([
                'student_id' => $request->student_id,
                'academic_period_id' => $activePeriod?->id,
                'reward_category_id' => $category->id,
                'point_awarded' => $point,
                'date' => $request->date,
                'notes' => $note,
                'awarded_by' => Auth::id(),
            ]);

            $affectedStudentIds[] = $request->student_id;
            $count++;
        } else {
            return redirect()->back()->with('error', 'Silakan pilih minimal satu siswa pada keranjang reward.')->withInput();
        }

        // Recalculate student discipline points for all affected students
        foreach (array_unique($affectedStudentIds) as $stId) {
            $this->pointService->recalculate($stId, null, $activePeriod?->id);
        }

        return redirect()->route('student-rewards.index')->with('success', "Berhasil memberikan reward kepada {$count} siswa.");
    }

    /**
     * Show the form for editing the specified student reward.
     */
    public function edit(StudentReward $studentReward): View
    {
        $this->ensureNotStudent();

        $studentReward->load(['student.classRoom', 'category']);
        $activePeriod = AcademicPeriod::current();
        $categories = RewardCategory::where('is_active', true)->orderBy('name')->get();
        $classes = ClassRoom::orderBy('name')->get();
        $students = Student::with('classRoom:id,name')
            ->orderBy('full_name')
            ->get(['id', 'full_name', 'nis', 'nisn', 'class_id']);

        return view('student-rewards.edit', compact('studentReward', 'categories', 'classes', 'students', 'activePeriod'));
    }

    /**
     * Update the specified student reward.
     */
    public function update(Request $request, StudentReward $studentReward): RedirectResponse
    {
        $this->ensureNotStudent();

        $validated = $request->validate([
            'student_id' => ['required', 'uuid', 'exists:students,id'],
            'reward_category_id' => ['required', 'uuid', 'exists:reward_categories,id'],
            'date' => ['required', 'date'],
            'point_awarded' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $oldStudentId = $studentReward->student_id;
        $periodId = $studentReward->academic_period_id;

        $studentReward->update([
            'student_id' => $validated['student_id'],
            'reward_category_id' => $validated['reward_category_id'],
            'date' => $validated['date'],
            'point_awarded' => $validated['point_awarded'],
            'notes' => $validated['notes'],
        ]);

        // Recalculate student discipline points
        $this->pointService->recalculate($validated['student_id'], null, $periodId);
        if ($oldStudentId !== $validated['student_id']) {
            $this->pointService->recalculate($oldStudentId, null, $periodId);
        }

        return redirect()->route('student-rewards.index')->with('success', 'Data reward siswa berhasil diperbarui.');
    }

    /**
     * Remove the specified student reward.
     */
    public function destroy(StudentReward $studentReward): RedirectResponse
    {
        $this->ensureNotStudent();

        $studentId = $studentReward->student_id;
        $periodId = $studentReward->academic_period_id;

        $studentReward->delete();

        // Recalculate student discipline points
        $this->pointService->recalculate($studentId, null, $periodId);

        return redirect()->route('student-rewards.index')->with('success', 'Catatan reward berhasil dibatalkan dan poin siswa telah diperbarui.');
    }

    /**
     * Restrict student users from creating, modifying, or removing reward records.
     */
    protected function ensureNotStudent(): void
    {
        $user = Auth::user();
        if ($user && ($user->hasRole('student') || $user->role === 'student')) {
            abort(403, 'Akses dibatasi hanya untuk staf guru dan pengelola sekolah.');
        }
    }

    /**
     * Display leaderboard view of top students by points (positive reinforcement).
     */
    public function leaderboard(Request $request): View
    {
        $user = Auth::user();
        $isStudent = $user && ($user->hasRole('student') || $user->role === 'student');
        $student = $isStudent ? $user->student : null;

        $activePeriod = AcademicPeriod::current();
        $activeYear = AcademicYear::active();

        $uncappedTopStudents = StudentPoint::where('remaining_point', '>', 100)->count();
        $highestScore = StudentPoint::max('remaining_point') ?? 100;
        $averageScore = round((float) (StudentPoint::avg('remaining_point') ?? 100), 1);
        $totalStudents = Student::count();

        // Data for logged-in student
        $myStudentPoint = null;
        $myRank = null;
        if ($student) {
            $myStudentPoint = $student->points()->where('academic_year_id', $activeYear?->id)->first();
            $myRemaining = $myStudentPoint ? $myStudentPoint->remaining_point : 100;
            $myRank = StudentPoint::where('remaining_point', '>', $myRemaining)->count() + 1;
        }

        $classes = ClassRoom::orderBy('name')->get();

        return view('student-rewards.leaderboard', compact(
            'uncappedTopStudents',
            'highestScore',
            'averageScore',
            'totalStudents',
            'classes',
            'activePeriod',
            'isStudent',
            'student',
            'myStudentPoint',
            'myRank'
        ));
    }

    /**
     * Server-side DataTables endpoint for student leaderboard.
     */
    public function leaderboardData(Request $request): JsonResponse
    {
        $user = Auth::user();
        $isStudent = $user && ($user->hasRole('student') || $user->role === 'student');
        $currentStudent = $isStudent ? $user->student : null;

        $query = StudentPoint::with(['student.classRoom'])->whereHas('student');
        $totalRecords = StudentPoint::whereHas('student')->count();

        // Search filter
        $searchValue = trim((string) $request->input('search.value', ''));
        if ($searchValue !== '') {
            $query->whereHas('student', function ($sq) use ($searchValue) {
                $sq->where('full_name', 'like', "%{$searchValue}%")
                    ->orWhere('nis', 'like', "%{$searchValue}%")
                    ->orWhere('nisn', 'like', "%{$searchValue}%")
                    ->orWhereHas('classRoom', function ($cq) use ($searchValue) {
                        $cq->where('name', 'like', "%{$searchValue}%");
                    });
            });
        }

        // Filter by class_id
        if ($request->filled('class_id')) {
            $query->whereHas('student', function ($sq) use ($request) {
                $sq->where('class_id', $request->class_id);
            });
        }

        // Filter by level status
        if ($request->filled('level')) {
            $lvl = $request->level;
            if ($lvl === 'teladan') {
                $query->where('remaining_point', '>', 100);
            } elseif ($lvl === 'sangat_baik') {
                $query->whereBetween('remaining_point', [90, 100]);
            } elseif ($lvl === 'cukup') {
                $query->whereBetween('remaining_point', [75, 89]);
            } elseif ($lvl === 'pembinaan') {
                $query->where('remaining_point', '<', 75);
            }
        }

        $filteredRecords = (clone $query)->count();

        // Sorting
        $columns = ['remaining_point', 'student_id', 'starting_point', 'points_rewarded', 'points_deducted', 'remaining_point', 'level', 'id'];
        $orderColIndex = $request->input('order.0.column', 0);
        $orderDir = $request->input('order.0.dir', 'desc');

        if ($orderColIndex == 0 || $orderColIndex == 5) {
            $query->orderBy('remaining_point', $orderDir)->orderBy('points_rewarded', 'desc');
        } else {
            $orderCol = $columns[$orderColIndex] ?? 'remaining_point';
            $query->orderBy($orderCol, $orderDir);
        }

        // Pagination
        $start = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 25);
        if ($length > 0) {
            $query->skip($start)->take($length);
        }

        $points = $query->get();

        $data = [];
        $rankIndex = $start + 1;

        foreach ($points as $sp) {
            $student = $sp->student;
            $isMe = $currentStudent && $student && $currentStudent->id === $student->id;

            // Rank display (Medals for Top 3)
            if ($rankIndex === 1) {
                $rankHtml = '<span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-amber-400 text-amber-950 font-black text-sm shadow-md ring-2 ring-amber-300">🥇</span>';
            } elseif ($rankIndex === 2) {
                $rankHtml = '<span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-slate-200 text-slate-800 font-black text-sm shadow-md ring-2 ring-slate-300">🥈</span>';
            } elseif ($rankIndex === 3) {
                $rankHtml = '<span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-amber-600 text-white font-black text-sm shadow-md ring-2 ring-amber-500">🥉</span>';
            } else {
                $rankHtml = '<span class="text-xs font-black text-slate-500 tabular-nums">#'.$rankIndex.'</span>';
            }

            $isMeBadge = $isMe ? '<span class="ml-1.5 px-2 py-0.5 rounded-md bg-amber-200 text-amber-900 text-[10px] font-black uppercase tracking-wider">Anda</span>' : '';

            $studentHtml = '<div class="min-w-0">
                <span class="font-black '.($isMe ? 'text-amber-900 font-extrabold' : 'text-slate-800').' text-xs sm:text-sm block leading-tight truncate">'.e($student?->full_name ?? '-').$isMeBadge.'</span>
                <span class="text-[11px] text-slate-400 font-bold block mt-0.5">
                    NIS: '.e($student?->nis ?? '-').' &bull; <span class="text-slate-600 font-black">'.e($student?->classRoom?->name ?? '-').'</span>
                </span>
            </div>';

            $startingHtml = '<span class="text-xs font-bold text-slate-500 tabular-nums">'.($sp->starting_point ?? 100).'</span>';

            $rewardHtml = '<span class="px-2 py-0.5 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-black tabular-nums">
                +'.($sp->points_rewarded ?? 0).'
            </span>';

            $deductedHtml = '<span class="px-2 py-0.5 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 text-xs font-black tabular-nums">
                -'.($sp->points_deducted ?? 0).'
            </span>';

            if ($sp->remaining_point > 100) {
                $balanceHtml = '<span class="px-3 py-1.5 rounded-xl bg-gradient-to-r from-amber-400 to-amber-500 text-amber-950 font-black text-xs shadow-sm inline-flex items-center gap-1.5 ring-2 ring-amber-200">
                    <span>⭐</span>
                    <span class="tabular-nums font-black">'.$sp->remaining_point.'</span>
                    <span class="text-[10px] uppercase tracking-wider font-extrabold opacity-80">Pts</span>
                </span>';
            } elseif ($sp->remaining_point >= 85) {
                $balanceHtml = '<span class="px-2.5 py-1 rounded-xl bg-slate-100 text-slate-800 font-black text-xs tabular-nums">
                    '.$sp->remaining_point.' Pts
                </span>';
            } else {
                $balanceHtml = '<span class="px-2.5 py-1 rounded-xl bg-rose-100 text-rose-800 font-black text-xs tabular-nums">
                    '.$sp->remaining_point.' Pts
                </span>';
            }

            if ($sp->remaining_point > 100) {
                $statusHtml = '<span class="px-2.5 py-1 rounded-full text-[11px] font-black bg-amber-100 text-amber-900 border border-amber-300 inline-flex items-center gap-1">
                    <span>🌟</span> Siswa Teladan
                </span>';
            } elseif ($sp->remaining_point >= 90) {
                $statusHtml = '<span class="px-2.5 py-1 rounded-full text-[11px] font-black bg-emerald-100 text-emerald-800 inline-flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Sangat Baik
                </span>';
            } elseif ($sp->remaining_point >= 75) {
                $statusHtml = '<span class="px-2.5 py-1 rounded-full text-[11px] font-black bg-slate-100 text-slate-700 inline-flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Cukup (Tertib)
                </span>';
            } else {
                $statusHtml = '<span class="px-2.5 py-1 rounded-full text-[11px] font-black bg-rose-100 text-rose-800 inline-flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Perlu Pembinaan
                </span>';
            }

            $row = [
                $rankHtml,
                $studentHtml,
                $startingHtml,
                $rewardHtml,
                $deductedHtml,
                $balanceHtml,
                $statusHtml,
            ];

            if (! $isStudent) {
                $createRewardUrl = route('student-rewards.create');
                $actionsHtml = '<div class="flex items-center justify-end">
                    <a href="'.$createRewardUrl.'" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white text-xs font-black transition-all shadow-xs" title="Beri Reward Tambahan">
                        <span>+ Reward</span>
                    </a>
                </div>';
                $row[] = $actionsHtml;
            }

            $data[] = $row;
            $rankIndex++;
        }

        return response()->json([
            'draw' => (int) $request->input('draw', 1),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data,
        ]);
    }
}
