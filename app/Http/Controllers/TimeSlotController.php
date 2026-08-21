<?php

namespace App\Http\Controllers;

use App\Models\TimeSlot;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TimeSlotController extends Controller
{
    public function index()
    {
        $timeSlots = TimeSlot::orderBy('sequence')->orderBy('start_time')->get();
        return view('time_slots.index', compact('timeSlots'));
    }

    public function data(Request $request)
    {
        $query = TimeSlot::query();

        // Search
        if ($request->has('search') && $request->input('search.value')) {
            $searchValue = $request->input('search.value');
            $query->where('label', 'like', "%{$searchValue}%")
                  ->orWhere('start_time', 'like', "%{$searchValue}%")
                  ->orWhere('end_time', 'like', "%{$searchValue}%");
        }

        $totalRecords = TimeSlot::count();
        $filteredRecords = $query->count();

        // Order
        if ($request->has('order')) {
            $orderColumnIndex = $request->input('order.0.column');
            $orderDirection = $request->input('order.0.dir');
            $columns = ['id', 'sequence', 'start_time', 'end_time', 'label'];
            if (isset($columns[$orderColumnIndex])) {
                $query->orderBy($columns[$orderColumnIndex], $orderDirection);
            }
        } else {
            $query->orderBy('sequence')->orderBy('start_time');
        }

        // Pagination
        if ($request->has('start') && $request->input('length') != -1) {
            $query->skip($request->input('start'))->take($request->input('length'));
        }

        $timeSlots = $query->get();

        $data = [];
        foreach ($timeSlots as $slot) {
            $editUrl = route('time-slots.edit', $slot->id);
            $deleteUrl = route('time-slots.destroy', $slot->id);
            $csrf = csrf_token();
            $actions = '
                <div class="flex items-center gap-1 justify-end">
                    <a href="'.$editUrl.'" class="w-8 h-8 rounded-xl flex items-center justify-center text-gray-400 hover:bg-slate-200 hover:text-slate-700 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                    </a>
                    <form action="'.$deleteUrl.'" method="POST" class="inline" id="delete-form-slot-'.$slot->id.'">
                        <input type="hidden" name="_token" value="'.$csrf.'">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="button" onclick="confirmDelete(\'delete-form-slot-'.$slot->id.'\')" class="w-8 h-8 rounded-full bg-transparent flex items-center justify-center text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </form>
                </div>
            ';

            $badge = '<div class="w-8 h-8 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center font-black text-sm">'.$slot->sequence.'</div>';
            
            $status = $slot->is_break 
                ? '<span class="inline-block px-2 py-0.5 bg-orange-100 text-orange-600 text-[9px] uppercase font-bold rounded-md">Waktu Istirahat</span>' 
                : '<span class="inline-block px-2 py-0.5 bg-blue-50 text-blue-600 text-[9px] uppercase font-bold rounded-md">Jam Aktif KBM</span>';

            $data[] = [
                '<div class="flex items-center justify-center"><input type="checkbox" class="slot-checkbox w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500 cursor-pointer" value="'.$slot->id.'"></div>',
                $badge,
                '<span class="font-bold text-gray-700">'.\Carbon\Carbon::parse($slot->start_time)->format('H:i').'</span>',
                '<span class="font-bold text-gray-700">'.\Carbon\Carbon::parse($slot->end_time)->format('H:i').'</span>',
                '<div class="font-black text-[13px] text-gray-900">'.($slot->label ?? 'Sesi Pelajaran').'</div><div class="mt-1">' . $status . '</div>',
                $actions
            ];
        }

        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data
        ]);
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:time_slots,id'
        ]);

        TimeSlot::whereIn('id', $request->ids)->delete();

        return response()->json(['success' => true, 'message' => 'Data sesi berhasil dihapus secara massal!']);
    }

    public function create()
    {
        $lastSlot = TimeSlot::orderBy('sequence', 'desc')->first();
        $nextSequence = $lastSlot ? $lastSlot->sequence + 1 : 1;
        $nextStartTime = $lastSlot ? \Carbon\Carbon::parse($lastSlot->end_time)->format('H:i') : null;

        return view('time_slots.create', compact('nextSequence', 'nextStartTime'));
    }

    public function store(Request $request)
    {
        $messages = [
            'required' => ':attribute wajib diisi.',
            'date_format' => 'Format :attribute tidak valid. Gunakan format HH:mm.',
            'after' => ':attribute harus setelah waktu mulai.',
        ];

        $attributes = [
            'sequence' => 'Urutan',
            'start_time' => 'Waktu Mulai',
            'end_time' => 'Waktu Selesai',
            'label' => 'Label Sesi',
        ];

        $validated = $request->validate([
            'sequence' => 'required|integer',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'label' => 'nullable|string|max:100',
        ], $messages, $attributes);

        $validated['is_break'] = $request->has('is_break');
        $validated['slot_number'] = TimeSlot::count() + 1; // Basic auto-increment for slot number

        TimeSlot::create($validated);

        return redirect()->route('time-slots.index')->with('success', 'Sesi waktu berhasil ditambahkan!');
    }

    public function show(TimeSlot $timeSlot)
    {
        // For simplicity, redirect to edit
        return redirect()->route('time-slots.edit', $timeSlot->id);
    }

    public function edit(TimeSlot $timeSlot)
    {
        return view('time_slots.edit', compact('timeSlot'));
    }

    public function update(Request $request, TimeSlot $timeSlot)
    {
        $messages = [
            'required' => ':attribute wajib diisi.',
            'date_format' => 'Format :attribute tidak valid. Gunakan format HH:mm.',
            'after' => ':attribute harus setelah waktu mulai.',
        ];

        $attributes = [
            'sequence' => 'Urutan',
            'start_time' => 'Waktu Mulai',
            'end_time' => 'Waktu Selesai',
            'label' => 'Label Sesi',
        ];

        $validated = $request->validate([
            'sequence' => 'required|integer',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'label' => 'nullable|string|max:100',
        ], $messages, $attributes);

        $validated['is_break'] = $request->has('is_break');

        // Extract hours and minutes if needed or let Eloquent cast handle the string "H:i"
        $timeSlot->update($validated);

        return redirect()->route('time-slots.index')->with('success', 'Sesi waktu berhasil diperbarui!');
    }

    public function destroy(TimeSlot $timeSlot)
    {
        $timeSlot->delete();
        return redirect()->route('time-slots.index')->with('success', 'Sesi waktu berhasil dihapus!');
    }
}
