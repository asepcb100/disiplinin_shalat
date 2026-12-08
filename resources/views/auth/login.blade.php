<x-layouts.landing>
    <div class="relative w-full min-h-screen lg:h-screen lg:overflow-hidden flex flex-col lg:flex-row bg-white">

        {{-- Left Hero --}}
        <x-landing-hero />

        {{-- Right Panel: Form Login Guru / Staf --}}
        <div class="flex-1 lg:w-[46%] lg:h-screen lg:min-h-0 flex flex-col items-center justify-center px-5 sm:px-10 lg:px-12 py-8 bg-white lg:overflow-y-auto">
            <div class="w-full max-w-md">
                <x-auth-session-status class="mb-5" :status="session('status')" />

                @php
                    $schoolProfile = \App\Models\SchoolProfile::first();
                    $hasLogo = $schoolProfile && $schoolProfile->logo_path && file_exists(public_path($schoolProfile->logo_path));
                @endphp

                {{-- School Identity Card --}}
                <div class="mb-6 bg-white rounded-2xl shadow-[0_1px_3px_rgba(16,24,40,0.06),0_10px_30px_rgba(16,24,40,0.05)] p-4 flex items-center gap-4">                    <div class="shrink-0">
                        @if($hasLogo)
                            <img src="{{ asset($schoolProfile->logo_path) }}" class="w-14 h-14 object-contain" alt="Logo">
                        @else
                            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-teal-600 to-teal-800 text-white flex items-center justify-center shadow-sm">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>
                        @endif
                    </div>
                    <div class="text-left flex-1 min-w-0">
                        <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-orange-50 text-orange-600 text-[10px] font-bold mb-1.5 uppercase tracking-wide">
                            <span class="w-1 h-1 rounded-full bg-orange-500"></span>
                            Portal Resmi Sekolah
                        </div>
                        <h2 class="text-base font-black text-gray-900 uppercase tracking-tight leading-tight mb-1 truncate">
                            {{ $schoolProfile?->name ?? 'SMKN 1 GUNUNG JATI' }}
                        </h2>
                        <p class="text-[11px] font-medium text-gray-500 flex items-start gap-1.5 leading-snug">
                            <svg class="w-3.5 h-3.5 text-orange-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="flex-1 line-clamp-2">{{ $schoolProfile?->address ? $schoolProfile->address . ($schoolProfile->city ? ', ' . $schoolProfile->city : '') : 'Jl. Ki Gede Mayung Blok Dua No. 42, Kec. Gunung Jati, Kab. Cirebon, Jawa Barat' }}</span>
                        </p>
                    </div>
                </div>

                <x-academic-year-badge :active-period="$activePeriod ?? null" accent="orange" />

                <div class="mb-7">
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-orange-50 text-orange-600 text-[10px] font-bold uppercase tracking-wide mb-3">
                        <span class="w-1 h-1 rounded-full bg-orange-500"></span>
                        Portal Guru &amp; Staf
                    </div>
                    <h2 class="text-xl font-black text-gray-900 tracking-tight">Selamat Datang Kembali</h2>
                    <p class="text-xs font-semibold text-gray-400 mt-1">Masuk dengan akun email Anda</p>
                </div>

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Email Address</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </span>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                                placeholder="nama@sekolah.sch.id"
                                class="w-full bg-gray-50 border border-gray-200 rounded-xl pl-11 pr-4 py-3 text-sm font-semibold text-gray-800 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition-all">
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    {{-- Password --}}
                    <div x-data="{ show: false }">
                        <label for="password" class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </span>
                            <input :type="show ? 'text' : 'password'" id="password" name="password" required autocomplete="current-password"
                                placeholder="Masukkan password"
                                class="w-full bg-gray-50 border border-gray-200 rounded-xl pl-11 pr-12 py-3 text-sm font-semibold text-gray-800 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition-all">
                            <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-teal-500 transition-colors focus:outline-none">
                                <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                <svg x-show="show" style="display: none;" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.978 9.978 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path></svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    {{-- Remember --}}
                    <div class="flex items-center justify-between px-1">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                            <input id="remember_me" type="checkbox" class="w-4 h-4 rounded border-gray-300 text-teal-500 shadow-sm focus:ring-teal-500 transition-all cursor-pointer" name="remember">
                            <span class="ms-2 text-xs font-bold text-gray-500 group-hover:text-teal-600 transition-colors">Ingat Saya</span>
                        </label>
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
                    <a href="{{ route('login.student') }}" class="flex items-center justify-center gap-1.5 py-2.5 rounded-xl border border-teal-600/30 text-xs font-bold text-teal-600 hover:bg-teal-600 hover:text-white transition-colors">
                        Masuk sebagai Siswa
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layouts.landing>
