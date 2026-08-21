<x-app-layout>
    <div class="p-5 pt-4" x-data="presensiForm()">

        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('pembina.ekskul.mine') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-emerald-600 hover:border-emerald-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div class="flex-1 min-w-0">
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Presensi Ekskul</h2>
                <p class="text-[11px] font-bold text-gray-500 mt-0.5 uppercase tracking-wider truncate">{{ $extracurricular->name }} &bull; {{ $extracurricular->code }}</p>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl p-4 flex items-center gap-3 mb-6 shadow-sm">
                <svg class="w-5 h-5 shrink-0 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                <p class="text-xs md:text-sm font-bold">{{ session('success') }}</p>
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-2xl p-4 flex items-center gap-3 mb-6 shadow-sm">
                <svg class="w-5 h-5 shrink-0 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
                <p class="text-xs md:text-sm font-bold">{{ session('error') }}</p>
            </div>
        @endif
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-2xl p-4 flex flex-col gap-1 mb-6 shadow-sm">
                @foreach ($errors->all() as $error)
                    <p class="text-xs md:text-sm font-bold">&bull; {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Buat Sesi Baru -->
        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden mb-6">
            <form action="{{ route('pembina.ekskul.store-session', $extracurricular->id) }}" method="POST" class="p-5">
                @csrf
                <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-4 border-b border-gray-100 pb-3">Buat Sesi Baru</h3>
                <div class="grid grid-cols-1 sm:grid-cols-[auto_1fr_auto] gap-3 items-end">
                    <div>
                        <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-2">Tanggal <span class="text-red-500">*</span></label>
                        <input type="date" name="date" value="{{ old('date', now()->toDateString()) }}" required
                            class="w-full sm:w-auto bg-gray-50 border-transparent rounded-2xl px-4 py-3 text-sm font-medium text-gray-900 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all @error('date') border-red-300 focus:border-red-500 @enderror">
                        @error('date')
                            <p class="mt-1.5 text-xs font-medium text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-2">Agenda</label>
                        <input type="text" name="agenda" value="{{ old('agenda') }}" placeholder="mis. Latihan dasar, Persiapan lomba..."
                            class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3 text-sm font-medium text-gray-900 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all @error('agenda') border-red-300 focus:border-red-500 @enderror">
                        @error('agenda')
                            <p class="mt-1.5 text-xs font-medium text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="w-full sm:w-auto flex items-center justify-center gap-2 px-5 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl text-xs font-black uppercase tracking-wider transition-all shadow-md shadow-emerald-500/30">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Buat Sesi
                    </button>
                </div>
            </form>
        </div>

        @if($sessions->isEmpty())
            <!-- Empty State: No Sessions -->
            <div class="bg-white rounded-2xl p-8 text-center border border-gray-100 shadow-sm">
                <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <p class="text-xs font-bold text-gray-400">Belum ada sesi pertemuan. Buat sesi baru terlebih dahulu.</p>
            </div>
        @elseif($students->isEmpty())
            <!-- Empty State: No Students -->
            <div class="bg-white rounded-2xl p-8 text-center border border-gray-100 shadow-sm">
                <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </div>
                <p class="text-xs font-bold text-gray-400">Belum ada peserta terdaftar dalam ekskul ini.</p>
            </div>
        @else
            <!-- Session Selector -->
            <div class="flex items-center gap-2 mb-3 px-1">
                <div class="w-1 h-4 bg-emerald-600 rounded-full"></div>
                <h3 class="text-sm font-black text-gray-900 tracking-tight">Pilih Sesi Pertemuan</h3>
            </div>

            <div class="flex gap-2 overflow-x-auto pb-2 mb-4 -mx-1 px-1">
                @foreach($sessions as $session)
                    <button type="button" @click="selectedSessionId = '{{ $session->id }}'"
                        class="shrink-0 px-4 py-2.5 rounded-2xl text-left border transition-all"
                        :class="selectedSessionId === '{{ $session->id }}' ? 'bg-emerald-600 text-white border-emerald-600 shadow-md shadow-emerald-500/30' : 'bg-white text-gray-500 border-gray-200 hover:border-emerald-300'">
                        <span class="flex items-center gap-1.5 text-xs font-black leading-tight">
                            {{ \Carbon\Carbon::parse($session->date)->translatedFormat('d M Y') }}
                            @if($session->date->isToday())
                                <span class="px-1.5 py-0.5 rounded-md text-[8px] font-black uppercase tracking-wider {{ $session->id === $todaySession?->id ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-700' }}">Hari Ini</span>
                            @endif
                        </span>
                        <span class="block text-[9px] font-bold mt-0.5 opacity-75" x-show="selectedSessionId !== '{{ $session->id }}'">{{ $session->agenda ?? 'Tanpa Agenda' }}</span>
                        <span class="block text-[9px] font-bold mt-0.5 opacity-90" x-show="selectedSessionId === '{{ $session->id }}'" x-cloak>{{ $session->attendances->count() }} presensi terisi</span>
                    </button>
                @endforeach
            </div>

            <!-- Attendance Forms (one per session, shown when selected) -->
            @foreach($sessions as $session)
                @php
                    $sessionAttendances = $session->attendances->keyBy('student_id');
                @endphp
                <div x-show="selectedSessionId === '{{ $session->id }}'" x-cloak class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden mb-24">
                    <div class="p-5 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
                        <div class="min-w-0">
                            <h3 class="text-base font-black text-gray-900">Isi Presensi Peserta</h3>
                            <p class="text-xs font-bold text-gray-400 mt-0.5 truncate">{{ \Carbon\Carbon::parse($session->date)->translatedFormat('d F Y') }} &bull; {{ $session->agenda ?? 'Tanpa Agenda' }}</p>
                        </div>
                        <div class="text-xs font-black text-emerald-700 bg-emerald-50 px-3 py-1.5 rounded-full border border-emerald-100 shrink-0 ml-3">
                            {{ $students->count() }} Siswa
                        </div>
                    </div>

                    <form action="{{ route('pembina.ekskul.save-attendances', [$extracurricular->id, $session->id]) }}" method="POST">
                        @csrf
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-gray-50 border-b border-gray-100">
                                <tr>
                                    <th class="py-3 px-5 text-[10px] font-black text-gray-400 uppercase tracking-widest">Nama Siswa</th>
                                    <th class="py-3 px-5 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center">Status Kehadiran</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($students as $student)
                                    @php
                                        $currentStatus = isset($sessionAttendances[$student->id]) ? $sessionAttendances[$student->id]->status : 'hadir';
                                    @endphp
                                    <tr class="hover:bg-gray-50/50 transition-colors">
                                        <td class="py-3.5 px-5">
                                            <div class="text-sm font-bold text-gray-900">{{ $student->full_name }}</div>
                                            <div class="text-[11px] font-bold text-gray-400 mt-0.5">{{ $student->classRoom->name ?? '-' }} &bull; NIS: {{ $student->nis }}</div>
                                        </td>
                                        <td class="py-3.5 px-5">
                                            <div class="flex gap-1.5 justify-center flex-wrap">
                                                <label class="cursor-pointer group">
                                                    <input type="radio" name="attendances[{{ $student->id }}][status]" value="hadir" class="peer sr-only" {{ $currentStatus == 'hadir' ? 'checked' : '' }}>
                                                    <div class="px-3 py-1.5 rounded-xl text-xs font-bold border border-gray-200 text-gray-500 peer-checked:bg-emerald-500 peer-checked:text-white peer-checked:border-emerald-500 hover:bg-gray-50 transition-all">
                                                        Hadir
                                                    </div>
                                                </label>
                                                <label class="cursor-pointer group">
                                                    <input type="radio" name="attendances[{{ $student->id }}][status]" value="sakit" class="peer sr-only" {{ $currentStatus == 'sakit' ? 'checked' : '' }}>
                                                    <div class="px-3 py-1.5 rounded-xl text-xs font-bold border border-gray-200 text-gray-500 peer-checked:bg-blue-500 peer-checked:text-white peer-checked:border-blue-500 hover:bg-gray-50 transition-all">
                                                        Sakit
                                                    </div>
                                                </label>
                                                <label class="cursor-pointer group">
                                                    <input type="radio" name="attendances[{{ $student->id }}][status]" value="izin" class="peer sr-only" {{ $currentStatus == 'izin' ? 'checked' : '' }}>
                                                    <div class="px-3 py-1.5 rounded-xl text-xs font-bold border border-gray-200 text-gray-500 peer-checked:bg-amber-500 peer-checked:text-white peer-checked:border-amber-500 hover:bg-gray-50 transition-all">
                                                        Izin
                                                    </div>
                                                </label>
                                                <label class="cursor-pointer group">
                                                    <input type="radio" name="attendances[{{ $student->id }}][status]" value="alpa" class="peer sr-only" {{ $currentStatus == 'alpa' ? 'checked' : '' }}>
                                                    <div class="px-3 py-1.5 rounded-xl text-xs font-bold border border-gray-200 text-gray-500 peer-checked:bg-red-500 peer-checked:text-white peer-checked:border-red-500 hover:bg-gray-50 transition-all">
                                                        Alpa
                                                    </div>
                                                </label>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="py-12 text-center text-gray-400 font-bold text-xs">
                                            Belum ada peserta terdaftar dalam ekstrakurikuler ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <div class="p-4 bg-gray-50 border-t border-gray-100 flex justify-end">
                            <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-black transition-all shadow-md shadow-emerald-500/20">
                                Simpan Presensi
                            </button>
                        </div>
                    </form>
                </div>
            @endforeach
        @endif

        <div class="pb-20"></div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('presensiForm', () => ({
                selectedSessionId: '{{ $todaySession?->id ?? $sessions->first()?->id ?? '' }}',
            }))
        })
    </script>
</x-app-layout>
