<x-app-layout>
    <div class="p-5 pt-4" x-data="{ openSheet: false, selectedStudent: null }">

        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('dashboard') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div class="flex-1">
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Pembinaan Kelas</h2>
                <p class="text-[11px] font-bold text-gray-500 mt-0.5 uppercase tracking-wider">{{ $classRoom?->name ?? 'Wali Kelas' }}</p>
            </div>
        </div>

        @if($classRoom && $studentSanctions->isNotEmpty())
            <!-- Summary Card -->
            @php
                $totalSanctions = $studentSanctions->sum('count');
                $topStudent = $studentSanctions->first();
            @endphp
            <div class="bg-amber-600 rounded-[2rem] border border-amber-500 overflow-hidden shadow-sm mb-6 text-white shadow-lg shadow-amber-500/30">
                <div class="grid grid-cols-2 divide-x divide-amber-500">
                    <div class="p-4 flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/20 rounded-2xl flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <div class="min-w-0">
                            <h4 class="text-[10px] font-bold text-amber-200 uppercase tracking-wider mb-0.5 truncate">Total Pembinaan</h4>
                            <p class="text-lg font-black text-white leading-none">{{ $totalSanctions }}</p>
                        </div>
                    </div>
                    <div class="p-4 flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/20 rounded-2xl flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div class="min-w-0">
                            <h4 class="text-[10px] font-bold text-amber-200 uppercase tracking-wider mb-0.5 truncate">Siswa Terlibat</h4>
                            <p class="text-lg font-black text-white leading-none">{{ $studentSanctions->filter(fn($s) => $s['count'] > 0)->count() }}</p>
                        </div>
                    </div>
                </div>
                @if($topStudent['count'] > 0)
                <div class="p-4 flex items-center gap-3 border-t border-amber-500">
                    <div class="w-10 h-10 bg-white/20 rounded-2xl flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <div class="min-w-0">
                        <h4 class="text-[10px] font-bold text-amber-200 uppercase tracking-wider mb-0.5 truncate">Tertinggi</h4>
                        <p class="text-sm font-black text-white truncate leading-none">{{ $topStudent['student']->full_name }} — {{ $topStudent['count'] }}x</p>
                    </div>
                </div>
                @endif
            </div>

            <!-- Student List -->
            <div class="flex items-center gap-2 mb-3 px-1">
                <div class="w-1 h-4 bg-amber-600 rounded-full"></div>
                <h3 class="text-sm font-black text-gray-900 tracking-tight">Per Siswa</h3>
            </div>

            <div class="space-y-2 mb-8">
                @foreach($studentSanctions as $ss)
                    <button @click="selectedStudent = {{ json_encode([
                        'name' => $ss['student']->full_name,
                        'gender' => $ss['student']->gender,
                        'count' => $ss['count'],
                        'sanctions' => $ss['sanctions']->map(fn($s) => [
                            'date' => $s->sanction_date->format('d M Y'),
                            'type' => $s->sanction_type,
                            'notes' => $s->notes ?? '-',
                            'handler' => $s->handler->name ?? '-',
                            'status' => $s->status,
                            'violation_category' => $s->violation?->category?->name ?? '-',
                        ])->values(),
                    ]) }}; openSheet = true"
                        class="w-full flex items-center gap-4 bg-white p-4 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md hover:border-amber-200 transition-all text-left">
                        <div class="w-11 h-11 rounded-full flex items-center justify-center text-sm font-black shrink-0 {{ $ss['student']->gender === 'male' ? 'bg-blue-100 text-blue-700' : 'bg-pink-100 text-pink-700' }}">
                            {{ strtoupper(substr($ss['student']->full_name, 0, 2)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-black text-gray-900 leading-tight truncate">{{ $ss['student']->full_name }}</p>
                            <p class="text-[10px] font-bold text-gray-400 mt-0.5">{{ $ss['count'] }} pembinaan</p>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-xs font-black {{ $ss['count'] > 3 ? 'bg-amber-100 text-amber-700' : ($ss['count'] > 0 ? 'bg-orange-100 text-orange-600' : 'bg-gray-100 text-gray-400') }}">
                                {{ $ss['count'] }}x
                            </span>
                        </div>
                    </button>
                @endforeach
            </div>

            <!-- Bottom Sheet -->
            <div x-show="openSheet" x-cloak
                class="fixed inset-0 z-[999] flex items-end justify-center sm:items-center"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0">
                <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm" @click="openSheet = false"></div>
                <div class="relative bg-white rounded-t-3xl sm:rounded-3xl shadow-2xl w-full max-w-md max-h-[80vh] overflow-hidden z-10 flex flex-col"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-full sm:translate-y-4 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-full sm:translate-y-4 sm:scale-95">

                    <!-- Sheet Header -->
                    <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center shrink-0">
                        <div>
                            <h3 class="text-sm font-black text-gray-900" x-text="selectedStudent?.name"></h3>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                                <span x-text="selectedStudent?.count"></span> Pembinaan
                            </p>
                        </div>
                        <button @click="openSheet = false" class="text-gray-400 hover:text-gray-600 bg-gray-50 hover:bg-gray-100 p-2 rounded-full transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <!-- Sheet Body -->
                    <div class="overflow-y-auto p-5 space-y-3 flex-1">
                        <template x-if="selectedStudent?.sanctions?.length > 0">
                            <template x-for="(s, i) in selectedStudent.sanctions" :key="i">
                                <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                                    <div class="flex justify-between items-start mb-2">
                                        <div>
                                            <p class="text-[11px] font-black text-gray-900 leading-tight" x-text="s.type"></p>
                                            <p class="text-[10px] font-bold text-gray-400 mt-0.5" x-text="s.date"></p>
                                        </div>
                                        <span class="px-1.5 py-0.5 rounded text-[8px] font-black uppercase"
                                            :class="s.status === 'diproses' ? 'bg-amber-100 text-amber-600' : (s.status === 'selesai' ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-500')"
                                            x-text="s.status"></span>
                                    </div>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="px-2 py-0.5 rounded-lg text-[9px] font-bold bg-red-50 text-red-600" x-text="s.violation_category"></span>
                                    </div>
                                    <p class="text-[10px] font-bold text-gray-500 leading-relaxed mt-2" x-text="s.notes"></p>
                                    <div class="flex items-center gap-2 mt-2">
                                        <span class="text-[9px] font-bold text-gray-400">Ditangani:</span>
                                        <span class="text-[9px] font-bold text-gray-600" x-text="s.handler"></span>
                                    </div>
                                </div>
                            </template>
                        </template>
                        <template x-if="selectedStudent?.sanctions?.length === 0">
                            <div class="py-8 text-center">
                                <p class="text-xs font-bold text-gray-400">Tidak ada pembinaan.</p>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

        @else
            <div class="bg-white rounded-2xl p-8 text-center border border-gray-100 shadow-sm">
                <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>
                <p class="text-xs font-bold text-gray-400">Anda belum ditugaskan sebagai wali kelas.</p>
            </div>
        @endif

        <div class="pb-20"></div>
    </div>
</x-app-layout>
