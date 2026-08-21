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
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Pelanggaran Kelas</h2>
                <p class="text-[11px] font-bold text-gray-500 mt-0.5 uppercase tracking-wider">{{ $classRoom?->name ?? 'Wali Kelas' }}</p>
            </div>
        </div>

        @if($classRoom && $studentViolations->isNotEmpty())
            <!-- Summary Card -->
            @php
                $totalViolations = $studentViolations->sum('count');
                $totalPoints = $studentViolations->sum('total_points');
                $topStudent = $studentViolations->first();
            @endphp
            <div class="bg-red-600 rounded-[2rem] border border-red-500 overflow-hidden shadow-sm mb-6 text-white shadow-lg shadow-red-500/30">
                <div class="grid grid-cols-2 divide-x divide-red-500">
                    <div class="p-4 flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/20 rounded-2xl flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <div class="min-w-0">
                            <h4 class="text-[10px] font-bold text-red-200 uppercase tracking-wider mb-0.5 truncate">Total Pelanggaran</h4>
                            <p class="text-lg font-black text-white leading-none">{{ $totalViolations }}</p>
                        </div>
                    </div>
                    <div class="p-4 flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/20 rounded-2xl flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        </div>
                        <div class="min-w-0">
                            <h4 class="text-[10px] font-bold text-red-200 uppercase tracking-wider mb-0.5 truncate">Total Point</h4>
                            <p class="text-lg font-black text-white leading-none">{{ $totalPoints }}</p>
                        </div>
                    </div>
                </div>
                @if($topStudent['total_points'] > 0)
                <div class="p-4 flex items-center gap-3 border-t border-red-500">
                    <div class="w-10 h-10 bg-white/20 rounded-2xl flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <div class="min-w-0">
                        <h4 class="text-[10px] font-bold text-red-200 uppercase tracking-wider mb-0.5 truncate">Tertinggi</h4>
                        <p class="text-sm font-black text-white truncate leading-none">{{ $topStudent['student']->full_name }} — {{ $topStudent['total_points'] }} pts</p>
                    </div>
                </div>
                @endif
            </div>

            <!-- Student List -->
            <div class="flex items-center gap-2 mb-3 px-1">
                <div class="w-1 h-4 bg-red-600 rounded-full"></div>
                <h3 class="text-sm font-black text-gray-900 tracking-tight">Per Siswa</h3>
            </div>

            <div class="space-y-2 mb-8">
                @foreach($studentViolations as $sv)
                    <button @click="selectedStudent = {{ json_encode([
                        'name' => $sv['student']->full_name,
                        'gender' => $sv['student']->gender,
                        'total_points' => $sv['total_points'],
                        'count' => $sv['count'],
                        'violations' => $sv['violations']->map(fn($v) => [
                            'date' => $v->date->format('d M Y'),
                            'category' => $v->category->name ?? '-',
                            'points' => $v->point_deducted,
                            'description' => $v->description ?? '-',
                            'reporter' => $v->reporter->name ?? '-',
                            'status' => $v->status,
                        ])->values(),
                    ]) }}; openSheet = true"
                        class="w-full flex items-center gap-4 bg-white p-4 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md hover:border-red-200 transition-all text-left">
                        <div class="w-11 h-11 rounded-full flex items-center justify-center text-sm font-black shrink-0 {{ $sv['student']->gender === 'male' ? 'bg-blue-100 text-blue-700' : 'bg-pink-100 text-pink-700' }}">
                            {{ strtoupper(substr($sv['student']->full_name, 0, 2)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-black text-gray-900 leading-tight truncate">{{ $sv['student']->full_name }}</p>
                            <p class="text-[10px] font-bold text-gray-400 mt-0.5">{{ $sv['count'] }} pelanggaran</p>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-xs font-black {{ $sv['total_points'] > 10 ? 'bg-red-100 text-red-700' : ($sv['total_points'] > 0 ? 'bg-amber-100 text-amber-700' : 'bg-gray-100 text-gray-400') }}">
                                {{ $sv['total_points'] }} pts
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
                                <span x-text="selectedStudent?.count"></span> Pelanggaran · <span x-text="selectedStudent?.total_points"></span> Poin
                            </p>
                        </div>
                        <button @click="openSheet = false" class="text-gray-400 hover:text-gray-600 bg-gray-50 hover:bg-gray-100 p-2 rounded-full transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <!-- Sheet Body -->
                    <div class="overflow-y-auto p-5 space-y-3 flex-1">
                        <template x-if="selectedStudent?.violations?.length > 0">
                            <template x-for="(v, i) in selectedStudent.violations" :key="i">
                                <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                                    <div class="flex justify-between items-start mb-2">
                                        <div>
                                            <p class="text-[11px] font-black text-gray-900 leading-tight" x-text="v.category"></p>
                                            <p class="text-[10px] font-bold text-gray-400 mt-0.5" x-text="v.date"></p>
                                        </div>
                                        <span class="px-2 py-0.5 rounded-lg text-[9px] font-black bg-red-100 text-red-700" x-text="v.points + ' pts'"></span>
                                    </div>
                                    <p class="text-[10px] font-bold text-gray-500 leading-relaxed" x-text="v.description"></p>
                                    <div class="flex items-center gap-2 mt-2">
                                        <span class="text-[9px] font-bold text-gray-400">Dilaporkan:</span>
                                        <span class="text-[9px] font-bold text-gray-600" x-text="v.reporter"></span>
                                        <span class="px-1.5 py-0.5 rounded text-[8px] font-black uppercase ml-auto"
                                            :class="v.status === 'aktif' ? 'bg-red-100 text-red-600' : 'bg-gray-100 text-gray-500'"
                                            x-text="v.status"></span>
                                    </div>
                                </div>
                            </template>
                        </template>
                        <template x-if="selectedStudent?.violations?.length === 0">
                            <div class="py-8 text-center">
                                <p class="text-xs font-bold text-gray-400">Tidak ada pelanggaran.</p>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

        @else
            <div class="bg-white rounded-2xl p-8 text-center border border-gray-100 shadow-sm">
                <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <p class="text-xs font-bold text-gray-400">Anda belum ditugaskan sebagai wali kelas.</p>
            </div>
        @endif

        <div class="pb-20"></div>
    </div>
</x-app-layout>
