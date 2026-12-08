<x-app-layout>
    <div class="p-5 pt-4">

        @php
            $statusBadge = [
                'draft' => ['Draft', 'bg-gray-100 text-gray-600'],
                'scheduled' => ['Terjadwal', 'bg-sky-100 text-sky-700'],
                'ongoing' => ['Berlangsung', 'bg-green-100 text-green-700'],
                'closed' => ['Selesai', 'bg-red-100 text-red-600'],
            ];
            $badge = $statusBadge[$electionPeriod->status] ?? ['-', 'bg-gray-100 text-gray-600'];
        @endphp

        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('election-periods.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-violet-600 hover:border-violet-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div class="flex-1 min-w-0">
                <h2 class="text-xl font-black text-gray-900 tracking-tight truncate">{{ $electionPeriod->title }}</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">Detail Periode Pemilihan</p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('election-periods.edit', $electionPeriod) }}" class="w-10 h-10 bg-white border border-gray-200 rounded-full flex items-center justify-center text-gray-500 hover:text-violet-600 hover:border-violet-300 transition-colors shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                </a>
                <form action="{{ route('election-periods.destroy', $electionPeriod) }}" method="POST" onsubmit="return confirm('Hapus periode pemilihan ini? Tindakan ini tidak dapat dibatalkan.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-10 h-10 bg-white border border-gray-200 rounded-full flex items-center justify-center text-gray-500 hover:text-red-600 hover:border-red-300 transition-colors shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </form>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3.5 rounded-2xl flex items-center gap-3">
                <div class="w-8 h-8 bg-emerald-500 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <span class="font-bold text-sm">{{ session('success') }}</span>
            </div>
        @endif

        <!-- Info Card -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden mb-6">
            <div class="p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider mb-1">Status</p>
                    <span class="text-xs font-black px-3 py-1.5 rounded-xl {{ $badge[1] }}">{{ $badge[0] }}</span>
                    @if ($electionPeriod->is_active)
                        <span class="text-[10px] font-black px-2 py-1 rounded-lg bg-violet-600 text-white ml-1">AKTIF</span>
                    @endif
                </div>
                <div>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider mb-1">Mulai</p>
                    <p class="text-sm font-black text-gray-800">{{ $electionPeriod->start_datetime?->format('d M Y, H:i') }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider mb-1">Selesai</p>
                    <p class="text-sm font-black text-gray-800">{{ $electionPeriod->end_datetime?->format('d M Y, H:i') }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider mb-1">Paslon</p>
                    <p class="text-sm font-black text-gray-800">{{ $electionPeriod->candidates->count() }} pasangan</p>
                </div>
            </div>
            @if ($electionPeriod->description)
                <div class="px-6 pb-6">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider mb-1">Deskripsi</p>
                    <p class="text-sm font-bold text-gray-600 leading-relaxed">{{ $electionPeriod->description }}</p>
                </div>
            @endif
        </div>

        <!-- Candidates Section -->
        <div class="flex items-center justify-between mb-4 px-1">
            <div class="flex items-center gap-2">
                <div class="w-1 h-4 bg-violet-600 rounded-full"></div>
                <h3 class="text-sm font-black text-gray-900 tracking-tight">Daftar Paslon</h3>
            </div>
            <a href="{{ route('election-candidates.create', $electionPeriod) }}" class="flex items-center gap-1.5 bg-violet-600 hover:bg-violet-700 text-white text-xs font-black px-3.5 py-2 rounded-xl transition-colors shadow-sm shadow-violet-500/30">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Paslon
            </a>
        </div>

        <div class="space-y-3">
            @forelse ($electionPeriod->candidates as $candidate)
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex items-center gap-4 min-w-0">
                            @if ($candidate->pair_photo_url || $candidate->chairman_photo_url)
                                <img src="{{ $candidate->pair_photo_url ?? $candidate->chairman_photo_url }}" alt="Paslon {{ $candidate->candidate_number }}" class="w-12 h-14 object-cover rounded-xl border border-gray-100 shadow-sm shrink-0">
                            @endif
                            <div class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0 bg-violet-600 text-white font-black text-lg">
                                {{ $candidate->candidate_number }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-black text-gray-900">{{ $candidate->chairman_name }} <span class="text-gray-400">&amp;</span> {{ $candidate->vice_chairman_name }}</p>
                                <p class="text-[11px] font-bold text-gray-500 mt-0.5">{{ $candidate->programs->count() }} program unggulan</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <a href="{{ route('election-candidates.edit', [$electionPeriod, $candidate]) }}" class="w-9 h-9 bg-gray-50 border border-gray-100 rounded-xl flex items-center justify-center text-gray-500 hover:text-violet-600 hover:border-violet-200 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </a>
                            <form action="{{ route('election-candidates.destroy', [$electionPeriod, $candidate]) }}" method="POST" onsubmit="return confirm('Hapus paslon ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-9 h-9 bg-gray-50 border border-gray-100 rounded-xl flex items-center justify-center text-gray-500 hover:text-red-600 hover:border-red-200 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="mt-4 flex flex-col sm:flex-row gap-4 pl-0 sm:pl-16">
                        <div class="flex-1">
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider mb-2">Program Unggulan</p>
                            <div class="space-y-1.5">
                                @forelse ($candidate->programs as $program)
                                    <div class="flex items-start gap-2">
                                        <div class="w-5 h-5 rounded-lg bg-violet-50 text-violet-600 flex items-center justify-center shrink-0 mt-0.5">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                        </div>
                                        <div>
                                            <p class="text-xs font-black text-gray-800">{{ $program->title }}</p>
                                            @if ($program->description)
                                                <p class="text-[11px] font-bold text-gray-500">{{ $program->description }}</p>
                                            @endif
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-[11px] font-bold text-gray-400">Belum ada program unggulan.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-10 text-center">
                    <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <h4 class="text-sm font-black text-gray-900">Belum ada paslon</h4>
                    <p class="text-xs text-gray-500 font-bold mt-1">Mulai dengan menambahkan pasangan calon pertama.</p>
                </div>
            @endforelse
        </div>

    </div>
</x-app-layout>
