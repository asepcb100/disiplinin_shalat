@php
    $schoolProfile = \App\Models\SchoolProfile::first();
    $schoolBackground = $schoolProfile && $schoolProfile->image_background && file_exists(public_path($schoolProfile->image_background))
        ? asset($schoolProfile->image_background)
        : asset('images/bg_sekolah.png');
@endphp

<div class="relative lg:w-[54%] min-h-[16vh] lg:min-h-0 lg:h-screen flex flex-col justify-between overflow-hidden bg-cover bg-center"
     style="background-image: url('{{ $schoolBackground }}');">
    <div class="absolute inset-0 bg-gradient-to-br from-teal-950/95 via-teal-900/85 to-cyan-800/70"></div>
    <div class="absolute inset-x-0 bottom-0 h-24 sm:h-48 bg-gradient-to-t from-teal-950/90 to-transparent"></div>

    {{-- Brand --}}
    <div class="relative z-10 p-7 lg:p-10 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/logo_disiplin.png') }}" onerror="this.style.display='none'" class="w-9 h-9 object-contain drop-shadow" alt="Logo Disiplin.in">
            <div>
                <p class="text-white font-black text-xl tracking-tight leading-none">Disiplin<span class="text-orange-400">.in</span></p>
                <p class="text-teal-200/90 text-[10px] font-bold uppercase tracking-widest mt-1">Sistem Informasi Terpadu</p>
            </div>
        </div>
        <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 backdrop-blur border border-white/20 text-teal-50 text-[11px] font-bold">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
            v4.0.0
        </span>
    </div>

    {{-- Hero copy (hidden on mobile, tampil dari sm ke atas) --}}
    <div class="hidden sm:block relative z-10 p-5 sm:p-7 lg:p-10 lg:pb-12">
        <p class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-teal-50 text-xs font-bold mb-3 lg:mb-6">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
            Platform Sekolah Digital
        </p>
        <h1 class="text-xl sm:text-4xl lg:text-[2.5rem] xl:text-[2.8rem] font-black tracking-tight text-white leading-[1.12] mb-3 lg:mb-5">
            Pantau <span class="text-orange-400">Disiplin</span>, Absensi &amp; Jadwal <span class="relative whitespace-nowrap">Realtime<span class="absolute -bottom-1 left-0 w-full h-1 bg-orange-400/70 rounded-full"></span></span>
        </h1>
        <p class="hidden sm:block text-teal-50/90 text-sm lg:text-[15px] font-medium leading-relaxed max-w-md mb-6 lg:mb-8">
            Kelola presensi, pelanggaran, pembinaan, hingga laporan sekolah dalam satu sistem terintegrasi yang aman, akurat, dan mudah diakses.
        </p>

        {{-- Trust items --}}
        <div class="hidden sm:grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3.5 max-w-md">
            <div class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-xl bg-white/10 backdrop-blur border border-white/15 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </span>
                <div>
                    <p class="text-white text-[13px] font-extrabold leading-tight">Aman &amp; Terpercaya</p>
                    <p class="text-teal-200/70 text-[11px] font-semibold leading-tight">Data terenkripsi</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-xl bg-white/10 backdrop-blur border border-white/15 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
                <div>
                    <p class="text-white text-[13px] font-extrabold leading-tight">Realtime</p>
                    <p class="text-teal-200/70 text-[11px] font-semibold leading-tight">Terintegrasi penuh</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-xl bg-white/10 backdrop-blur border border-white/15 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/></svg>
                </span>
                <div>
                    <p class="text-white text-[13px] font-extrabold leading-tight">Akses Mudah</p>
                    <p class="text-teal-200/70 text-[11px] font-semibold leading-tight">Kapan saja, di mana saja</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-xl bg-white/10 backdrop-blur border border-white/15 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </span>
                <div>
                    <p class="text-white text-[13px] font-extrabold leading-tight">Data Akurat</p>
                    <p class="text-teal-200/70 text-[11px] font-semibold leading-tight">Laporan terpercaya</p>
                </div>
            </div>
        </div>
    </div>
</div>
