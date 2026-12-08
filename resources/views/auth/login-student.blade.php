<x-layouts.landing>
    <div class="relative w-full min-h-screen lg:h-screen lg:overflow-hidden flex flex-col lg:flex-row bg-white">

        {{-- Left Hero --}}
        <x-landing-hero />

        {{-- Right Panel: Form Login Siswa --}}
        <div class="flex-1 lg:w-[46%] lg:h-screen lg:min-h-0 flex flex-col items-center justify-center px-5 sm:px-10 lg:px-12 py-8 bg-white lg:overflow-y-auto">
            <div class="w-full max-w-md">
                <x-auth-session-status class="mb-5" :status="session('status')" />

                @php
                    $schoolProfile = \App\Models\SchoolProfile::first();
                    $hasLogo = $schoolProfile && $schoolProfile->logo_path && file_exists(public_path($schoolProfile->logo_path));
                @endphp

                {{-- School Identity Card --}}
                <div class="mb-6 bg-white rounded-2xl shadow-[0_1px_3px_rgba(16,24,40,0.06),0_10px_30px_rgba(16,24,40,0.05)] p-4 flex items-center gap-4">
                    <div class="shrink-0">
                        @if($hasLogo)
                            <img src="{{ asset($schoolProfile->logo_path) }}" class="w-14 h-14 object-contain" alt="Logo">
                        @else
                            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-teal-600 to-teal-800 text-white flex items-center justify-center shadow-sm">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>
                        @endif
                    </div>
                    <div class="text-left flex-1 min-w-0">
                        <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-teal-50 text-teal-700 text-[10px] font-bold mb-1.5 uppercase tracking-wide">
                            <span class="w-1 h-1 rounded-full bg-teal-500"></span>
                            Portal Resmi Sekolah
                        </div>
                        <h2 class="text-base font-black text-gray-900 uppercase tracking-tight leading-tight mb-1 truncate">
                            {{ $schoolProfile?->name ?? 'SMKN 1 GUNUNG JATI' }}
                        </h2>
                        <p class="text-[11px] font-medium text-gray-500 flex items-start gap-1.5 leading-snug">
                            <svg class="w-3.5 h-3.5 text-teal-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="flex-1 line-clamp-2">{{ $schoolProfile?->address ? $schoolProfile->address . ($schoolProfile->city ? ', ' . $schoolProfile->city : '') : 'Jl. Ki Gede Mayung Blok Dua No. 42, Kec. Gunung Jati, Kab. Cirebon, Jawa Barat' }}</span>
                        </p>
                    </div>
                </div>

                <x-academic-year-badge :active-period="$activePeriod ?? null" accent="teal" />

                <div class="mb-7">
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-teal-50 text-teal-700 text-[10px] font-bold uppercase tracking-wide mb-3">
                        <span class="w-1 h-1 rounded-full bg-teal-500"></span>
                        Portal Siswa
                    </div>
                    <h2 class="text-xl font-black text-gray-900 tracking-tight">Selamat Datang Kembali</h2>
                    <p class="text-xs font-semibold text-gray-400 mt-1">Masuk menggunakan NISN/NIS dan tanggal lahir</p>
                </div>

                <form method="POST" action="{{ route('login.student') }}" class="space-y-5">
                    @csrf

                    {{-- NISN / NIS --}}
                    <div>
                        <label for="identifier" class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">NISN / NIS Siswa</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 16a3.001 3.001 0 00-2.83-2M15 11h3m-3 4h2"/></svg>
                            </span>
                            <input id="identifier" type="text" name="identifier" value="{{ old('identifier') }}" required autofocus
                                onkeypress="return /[0-9\.]/.test(String.fromCharCode(event.keyCode || event.which))"
                                placeholder="Contoh: 0061234567"
                                class="w-full bg-gray-50 border border-gray-200 rounded-xl pl-11 pr-4 py-3 text-sm font-semibold text-gray-800 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition-all">
                        </div>
                        <x-input-error :messages="$errors->get('identifier')" class="mt-2" />
                    </div>

                    {{-- Tanggal Lahir --}}
                    <div>
                        <label for="date_of_birth" class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Tanggal Lahir</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </span>
                            <input id="date_of_birth" type="text" onfocus="(this.type='date')" onblur="(this.type=this.value?'date':'text')" name="date_of_birth" value="{{ old('date_of_birth') }}" required
                                placeholder="Pilih tanggal lahir"
                                class="w-full bg-gray-50 border border-gray-200 rounded-xl pl-11 pr-4 py-3 text-sm font-semibold text-gray-800 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition-all">
                        </div>
                        <x-input-error :messages="$errors->get('date_of_birth')" class="mt-2" />
                    </div>

                    {{-- Submit --}}
                    <div class="pt-1">
                        <button type="submit"
                            class="w-full flex items-center justify-center gap-2 py-3.5 bg-teal-600 hover:bg-teal-700 text-white font-black text-sm rounded-xl shadow-md shadow-teal-600/20 transition-all hover:-translate-y-0.5 active:translate-y-0">
                            Masuk
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </div>
                </form>

                <div class="mt-5 grid grid-cols-2 gap-3">
                    <a href="{{ route('landing') }}" class="flex items-center justify-center gap-1.5 py-2.5 rounded-xl border border-gray-200 text-xs font-bold text-gray-500 hover:text-teal-600 hover:border-teal-200 hover:bg-teal-50/50 transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        Halaman Utama
                    </a>
                    <a href="{{ route('login') }}" class="flex items-center justify-center gap-1.5 py-2.5 rounded-xl border border-teal-600/30 text-xs font-bold text-teal-600 hover:bg-teal-600 hover:text-white transition-colors">
                        Masuk sebagai Guru / Staf
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layouts.landing>
