<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceRule;
use App\Models\ClassRoom;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RfidAttendanceController extends Controller
{
    public function index(Request $request)
    {
        $query = Attendance::with(['student', 'classRoom'])
            ->where('source', 'rfid')
            ->orderByDesc('date')
            ->orderByDesc('check_in_time');

        // Filter tanggal — default hari ini
        if (! $request->hasAny(['date_from', 'date_to', 'class_id', 'status', 'search'])) {
            $request->merge(['date_from' => date('Y-m-d'), 'date_to' => date('Y-m-d')]);
        }

        if ($dateFrom = $request->date_from) {
            $query->where('date', '>=', $dateFrom);
        }

        if ($dateTo = $request->date_to) {
            $query->where('date', '<=', $dateTo);
        }

        if ($classId = $request->class_id) {
            $query->where('class_id', $classId);
        }

        if ($status = $request->status) {
            // Map the frontend values back to DB values
            if ($status === 'present') {
                $query->where('status', 'hadir');
            } elseif ($status === 'late') {
                $query->where('status', 'terlambat');
            } else {
                $query->where('status', $status);
            }
        }

        if ($search = $request->search) {
            $query->whereHas('student', fn ($q) => $q->where('full_name', 'like', "%{$search}%"));
        }

        $attendances = $query->paginate(25)->withQueryString();
        $classRooms = ClassRoom::orderBy('name')->get();

        // Statistik hari ini (atau rentang filter)
        $statsQuery = Attendance::where('source', 'rfid');
        if ($dateFrom = $request->date_from) {
            $statsQuery->where('date', '>=', $dateFrom);
        }
        if ($dateTo = $request->date_to) {
            $statsQuery->where('date', '<=', $dateTo);
        }

        $stats = [
            'hadir' => (clone $statsQuery)->where('status', 'hadir')->count(),
            'terlambat' => (clone $statsQuery)->where('status', 'terlambat')->count(),
            'sudah_pulang' => (clone $statsQuery)->whereNotNull('check_out_time')->count(),
            'total' => (clone $statsQuery)->count(),
        ];

        $todayName = Carbon::now()->locale('id')->translatedFormat('l');
        $rules = AttendanceRule::where('day_name', $todayName)->where('is_active', true)->get();

        return view('rfid-attendances.index', compact('attendances', 'classRooms', 'stats', 'rules'));
    }
}
