<x-app-layout>
    <div class="pt-8 pb-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <!-- Main Detail Card (Gradient) -->
        <div class="bg-gradient-to-br from-emerald-600 to-emerald-500 rounded-3xl p-6 relative overflow-hidden shadow-lg mb-8">
            <!-- Dotted background pattern -->
            <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 20px 20px;"></div>
            
            <!-- Top Nav -->
            <div class="flex justify-between items-center relative z-10 mb-8">
                <a href="{{ route('subjects.index') }}" class="bg-white/20 hover:bg-white/30 backdrop-blur-md text-white px-4 py-2 rounded-xl text-xs font-black flex items-center gap-2 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    KEMBALI
                </a>
                <div class="bg-white/10 backdrop-blur-md border border-white/20 text-white px-4 py-2 rounded-xl text-xs font-black flex items-center gap-2">
                    <div class="w-1.5 h-1.5 bg-green-400 rounded-full shadow-[0_0_8px_rgba(74,222,128,0.8)]"></div>
                    DETAIL MAPEL
                </div>
            </div>

            <!-- Content -->
            <div class="relative z-10 mb-5">
                <h1 class="text-3xl font-black text-white tracking-tight truncate">{{ $subject->name }}</h1>
                <p class="text-xs font-bold text-emerald-100 uppercase tracking-wider mt-0.5 truncate">Kode: {{ $subject->code }}</p>
                
                <!-- Pills -->
                <div class="flex flex-wrap gap-2 mt-3">
                    <div class="bg-black/20 backdrop-blur-md text-white px-3 py-1.5 rounded-lg text-xs font-bold flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        {{ $subject->hours_per_week }} Jam / Minggu
                    </div>
                    @if($subject->is_active)
                        <div class="bg-green-500/20 border border-green-400/30 backdrop-blur-md text-green-100 px-3 py-1.5 rounded-lg text-xs font-bold flex items-center gap-2">
                            Aktif
                        </div>
                    @else
                        <div class="bg-red-500/20 border border-red-400/30 backdrop-blur-md text-red-100 px-3 py-1.5 rounded-lg text-xs font-bold flex items-center gap-2">
                            Nonaktif
                        </div>
                    @endif
                </div>
            </div>
            
            <div class="relative z-10 pt-4 border-t border-white/20">
                <a href="{{ route('subjects.edit', $subject->id) }}" class="block w-full bg-white text-emerald-600 rounded-xl py-3 text-center text-sm font-black hover:bg-emerald-50 transition-colors shadow-sm">
                    Edit Data Mata Pelajaran
                </a>
            </div>
        </div>

        <!-- Detail Information Card -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex items-center gap-3">
                <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-500">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h3 class="text-base font-black text-gray-900">Informasi Tambahan</h3>
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mt-0.5">Atribut Mata Pelajaran</p>
                </div>
            </div>
            
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-8">
                    <div>
                        <p class="text-[11px] font-black text-gray-400 uppercase tracking-wider mb-1">Kode Unik</p>
                        <p class="text-sm font-bold text-gray-900">{{ $subject->code }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-black text-gray-400 uppercase tracking-wider mb-1">Durasi Mengajar</p>
                        <p class="text-sm font-bold text-gray-900">{{ $subject->hours_per_week }} Jam Pelajaran per Minggu</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-black text-gray-400 uppercase tracking-wider mb-1">Status</p>
                        <p class="text-sm font-bold {{ $subject->is_active ? 'text-green-600' : 'text-red-600' }}">
                            {{ $subject->is_active ? 'Aktif' : 'Tidak Aktif' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-[11px] font-black text-gray-400 uppercase tracking-wider mb-1">Warna Tema</p>
                        <div class="flex items-center gap-2 mt-1">
                            <div class="w-6 h-6 rounded-md shadow-sm border border-gray-200" style="background-color: {{ $subject->color_hex ?? '#10B981' }};"></div>
                            <span class="text-xs font-bold text-gray-600 uppercase">{{ $subject->color_hex ?? 'Default' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
