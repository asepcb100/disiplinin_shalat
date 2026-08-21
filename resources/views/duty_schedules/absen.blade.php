<x-app-layout>
    <div class="p-5 pt-4">
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('duty-schedules.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div class="flex-1">
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Absensi Piket</h2>
                <p class="text-[11px] font-bold text-gray-500 mt-0.5 uppercase tracking-wider">
                    {{ \App\Models\DutySchedule::DAYS[$dutySchedule->day_of_week] ?? '' }} &bull; {{ ucfirst($dutySchedule->shift) }} &bull; {{ $dutySchedule->post ?? '-' }}
                </p>
            </div>
        </div>

        @if($dutySchedule->teacher)
            <div class="bg-gradient-to-br from-emerald-500 via-emerald-600 to-teal-600 rounded-3xl p-5 mb-6 shadow-xl shadow-emerald-500/30 text-white relative overflow-hidden">
                <div class="absolute -right-8 -top-8 w-28 h-28 bg-white opacity-10 rounded-full blur-2xl"></div>
                <div class="relative z-10 flex items-center gap-4">
                    <div class="w-14 h-14 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center shrink-0">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-emerald-200 uppercase tracking-widest">Guru Piket</p>
                        <h3 class="text-lg font-black tracking-tight">{{ $dutySchedule->teacher->name ?? '-' }}</h3>
                    </div>
                </div>
            </div>
        @endif

        @if(session('success'))
            <div class="bg-green-50 text-green-700 p-4 rounded-2xl mb-6 text-sm font-bold border border-green-100 flex items-center gap-3">
                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                {{ session('success') }}
            </div>
        @endif

        <!-- Add Log Form -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden mb-6" x-data="absenForm()">
            <div class="px-5 py-3 border-b border-gray-100 flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-black uppercase tracking-wide bg-purple-100 text-purple-700">Tambah Log</span>
            </div>
            <div class="p-5">
                <form action="{{ route('duty-schedules.store-log', $dutySchedule) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Siswa</label>
                        <select name="student_id" class="select2-enable w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all">
                            <option value="">Pilih Siswa (Opsional)</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}">{{ $student->full_name }} — {{ $student->nisn }}{{ $student->classRoom ? ' (' . $student->classRoom->name . ')' : '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Jenis Kegiatan <span class="text-red-500">*</span></label>
                            <select name="activity_type" required class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all @error('activity_type') border-red-300 @enderror">
                                <option value="terlambat" {{ old('activity_type') === 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                                <option value="izin_keluar" {{ old('activity_type') === 'izin_keluar' ? 'selected' : '' }}>Izin Keluar</option>
                                <option value="tamu" {{ old('activity_type') === 'tamu' ? 'selected' : '' }}>Tamu</option>
                                <option value="kejadian_lain" {{ old('activity_type') === 'kejadian_lain' ? 'selected' : '' }}>Kejadian Lain</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Waktu <span class="text-red-500">*</span></label>
                            <input type="time" name="time" value="{{ old('time', date('H:i')) }}" required class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all @error('time') border-red-300 @enderror">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Keterangan</label>
                        <input type="text" name="description" value="{{ old('description') }}" placeholder="Keterangan singkat..." class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all @error('description') border-red-300 @enderror">
                    </div>
                    <button type="submit" class="w-full bg-emerald-600 text-white rounded-2xl py-3.5 text-sm font-black shadow-lg shadow-emerald-500/30 hover:bg-emerald-700 transition-colors">
                        Simpan Log Piket
                    </button>
                </form>
            </div>
        </div>

        <!-- Existing Logs -->
        <div class="flex justify-between items-end mb-3">
            <div class="flex items-center gap-2">
                <div class="w-1 h-4 bg-indigo-500 rounded-full"></div>
                <h3 class="text-base font-black text-gray-900 tracking-tight">Log Hari Ini</h3>
            </div>
            <span class="text-[11px] font-bold text-gray-400">{{ $dutySchedule->logs->count() }} catatan</span>
        </div>

        @if($dutySchedule->logs->isEmpty())
            <div class="bg-white rounded-2xl p-8 text-center border border-gray-100 shadow-sm mb-6">
                <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <p class="text-xs font-bold text-gray-400">Belum ada log piket hari ini.</p>
            </div>
        @else
            <div class="space-y-3 mb-6">
                @foreach($dutySchedule->logs as $log)
                    @php
                        $activityColors = [
                            'terlambat' => 'bg-orange-100 text-orange-700',
                            'izin_keluar' => 'bg-blue-100 text-blue-700',
                            'tamu' => 'bg-purple-100 text-purple-700',
                            'kejadian_lain' => 'bg-gray-100 text-gray-700',
                        ];
                        $activityLabels = [
                            'terlambat' => 'Terlambat',
                            'izin_keluar' => 'Izin Keluar',
                            'tamu' => 'Tamu',
                            'kejadian_lain' => 'Kejadian Lain',
                        ];
                        $isOwn = $log->recorded_by === auth()->id();
                    @endphp
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                        <div class="p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center shrink-0">
                                        <span class="text-indigo-700 font-black text-sm">{{ strtoupper(substr($log->student->full_name ?? '?', 0, 1)) }}</span>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-black text-gray-900 truncate">{{ $log->student->full_name ?? 'Tanpa Siswa' }}</p>
                                        <p class="text-[10px] font-bold text-gray-400">{{ $log->student->nisn ?? '-' }} &bull; {{ $log->student->classRoom->name ?? '-' }}</p>
                                    </div>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-black uppercase tracking-wide shrink-0 {{ $activityColors[$log->activity_type] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ $activityLabels[$log->activity_type] ?? $log->activity_type }}
                                </span>
                            </div>
                            <div class="mt-3 flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <span class="text-[11px] font-bold text-gray-500 flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        {{ $log->time->format('H:i') }}
                                    </span>
                                    @if($log->description)
                                        <span class="text-[10px] font-bold text-gray-400">{{ $log->description }}</span>
                                    @endif
                                    <span class="text-[9px] font-bold text-gray-300">oleh {{ $log->recorder->name ?? '-' }}</span>
                                </div>
                                @if($isOwn)
                                    <div class="flex items-center gap-1">
                                        <form action="{{ route('duty-schedules.update-log', $log) }}" method="POST" class="inline">
                                            @csrf @method('PUT')
                                            <input type="hidden" name="student_id" value="{{ $log->student_id }}">
                                            <input type="hidden" name="activity_type" value="{{ $log->activity_type }}">
                                            <input type="hidden" name="time" value="{{ $log->time->format('H:i') }}">
                                            <input type="hidden" name="description" value="{{ $log->description }}">
                                        </form>
                                        <form action="{{ route('duty-schedules.destroy-log', $log) }}" method="POST" class="inline" onsubmit="return confirm('Hapus log ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="w-6 h-6 rounded flex items-center justify-center text-gray-300 hover:text-red-500 hover:bg-red-50 transition-colors">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="pb-20"></div>
    </div>

    <script>
        function absenForm() {
            return {
                init() {}
            };
        }
    </script>
</x-app-layout>
