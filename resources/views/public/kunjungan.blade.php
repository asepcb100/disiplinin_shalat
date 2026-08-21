<x-layouts.landing>
    <div class="relative w-full min-h-[100vh] bg-white flex flex-col overflow-x-hidden">

        {{-- ===== TOP BAR ===== --}}
        <div class="bg-[#136F7A] text-white px-5 pt-4 pb-4 flex items-center justify-between shadow-lg sticky top-0 z-30">
            <div class="flex items-center gap-3">
                <a href="{{ route('landing') }}" class="w-9 h-9 bg-white/10 hover:bg-white/20 rounded-xl flex items-center justify-center transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <div>
                    <div class="text-[10px] font-bold opacity-60 uppercase tracking-wider">Informasi Publik</div>
                    <div class="text-base font-black leading-tight">Kunjungan Rumah</div>
                </div>
            </div>
            <div class="text-right">
                <div class="text-[10px] font-bold opacity-60">{{ now()->locale('id')->translatedFormat('l') }}</div>
                <div class="text-sm font-mono font-black clock-top">00:00</div>
            </div>
        </div>

        <div class="relative z-10 flex flex-col flex-1 py-6 px-5">

            <!-- Summary Card -->
            <div class="grid grid-cols-3 gap-2 mb-6">
                <div class="bg-white rounded-2xl p-3 shadow-sm border border-gray-50 text-center">
                    <p class="text-xl font-black text-teal-600">{{ $selesai }}</p>
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider mt-1">Selesai</p>
                </div>
                <div class="bg-white rounded-2xl p-3 shadow-sm border border-gray-50 text-center">
                    <p class="text-xl font-black text-amber-500">{{ $berlangsung }}</p>
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider mt-1">Proses</p>
                </div>
                <div class="bg-white rounded-2xl p-3 shadow-sm border border-gray-50 text-center">
                    <p class="text-xl font-black text-gray-500">{{ $direncanakan }}</p>
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider mt-1">Rencana</p>
                </div>
            </div>

            <form action="{{ route('public.kunjungan') }}" method="GET" class="mb-5">
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama siswa..." class="w-full bg-white/80 backdrop-blur-sm border border-gray-100 rounded-xl pl-10 pr-4 py-3 text-sm font-bold text-gray-700 focus:ring-teal-500 focus:border-teal-500">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                </div>
            </form>

            @if($homeVisits->isEmpty())
                <div class="text-center py-12 text-gray-400">
                    <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    <p class="text-sm font-bold">Belum ada data kunjungan</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($homeVisits as $visit)
                        <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-50 flex flex-col gap-3 relative overflow-hidden">
                            <!-- Status Banner -->
                            <div class="absolute top-0 right-0 px-3 py-1 text-[9px] font-black uppercase text-white rounded-bl-xl
                                {{ $visit->status === 'selesai' ? 'bg-teal-500' : ($visit->status === 'berlangsung' ? 'bg-amber-500' : 'bg-gray-400') }}">
                                {{ $visit->status }}
                            </div>

                            <div>
                                <p class="text-sm font-black text-gray-800 pr-16">{{ $visit->student->full_name }}</p>
                                <p class="text-[11px] font-bold text-gray-500">{{ $visit->student->classRoom?->name }}</p>
                            </div>
                            
                            <div class="bg-gray-50 p-3 rounded-xl border border-gray-100 mt-1">
                                <div class="flex flex-col gap-2">
                                    <div class="flex items-start gap-2">
                                        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        <div>
                                            <p class="text-[10px] font-bold text-gray-400">Rencana Kunjungan</p>
                                            <p class="text-xs font-bold text-gray-700">{{ $visit->planned_date?->format('d M Y') ?? '-' }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-2">
                                        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                        <div>
                                            <p class="text-[10px] font-bold text-gray-400">Alamat</p>
                                            <p class="text-[11px] font-bold text-gray-700 line-clamp-2">{{ $visit->address_visited ?? '-' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <div class="mt-6">
                    {{ $homeVisits->links() }}
                </div>
            @endif

        </div>
    </div>
</x-layouts.landing>
