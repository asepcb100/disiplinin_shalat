<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRule;
use Illuminate\Http\Request;

class AttendanceRuleController extends Controller
{
    public function index()
    {
        // 7 Hari dalam seminggu
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        $shifts = ['full', 'pagi', 'sore'];

        // Auto-create jika belum ada
        foreach ($shifts as $shift) {
            foreach ($days as $day) {
                AttendanceRule::firstOrCreate(
                    ['day_name' => $day, 'shift' => $shift],
                    [
                        'checkin_start_time' => '05:30:00',
                        'late_threshold_time' => '07:15:00',
                        'late_tolerance_minutes' => 0,
                        'checkout_start_time' => '14:00:00',
                        'checkout_end_time' => '18:00:00',
                        'is_active' => ! in_array($day, ['Sabtu', 'Minggu']),
                    ]
                );
            }
        }

        $rulesByShift = [];
        foreach ($shifts as $shift) {
            $rulesByShift[$shift] = AttendanceRule::where('shift', $shift)->get()->keyBy('day_name');
        }

        return view('attendance-rules.index', compact('rulesByShift', 'days', 'shifts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'rules' => 'required|array',
            'rules.*.*.checkin_start_time' => 'required|date_format:H:i',
            'rules.*.*.late_threshold_time' => 'required|date_format:H:i',
            'rules.*.*.late_tolerance_minutes' => 'required|integer|min:0',
            'rules.*.*.checkout_start_time' => 'required|date_format:H:i',
            'rules.*.*.checkout_end_time' => 'required|date_format:H:i',
        ]);

        foreach ($request->rules as $shift => $shiftRules) {
            foreach ($shiftRules as $day => $data) {
                AttendanceRule::updateOrCreate(
                    ['day_name' => $day, 'shift' => $shift],
                    [
                        'checkin_start_time' => $data['checkin_start_time'].':00',
                        'late_threshold_time' => $data['late_threshold_time'].':00',
                        'late_tolerance_minutes' => $data['late_tolerance_minutes'],
                        'checkout_start_time' => $data['checkout_start_time'].':00',
                        'checkout_end_time' => $data['checkout_end_time'].':00',
                        'is_active' => isset($data['is_active']) ? 1 : 0,
                    ]
                );
            }
        }

        return redirect()->route('attendance-rules.index')->with('success', 'Pengaturan absensi berhasil disimpan!');
    }
}
