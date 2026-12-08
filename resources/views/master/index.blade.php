<x-app-layout>
    <div class="p-5 pt-4" x-data="{
        search: '',
        open: false,
        menus: [
            { name: 'Absensi', url: '{{ route('attendances.index') }}', category: 'Absensi', icon: 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', color: 'text-emerald-600', bg: 'bg-emerald-100' },
            { name: 'Pelanggaran', url: '{{ route('violations.index') }}', category: 'Kesiswaan', icon: 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z', color: 'text-rose-500', bg: 'bg-rose-100' },
            { name: 'Pembinaan', url: '{{ route('sanctions.index') }}', category: 'Kesiswaan', icon: 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z', color: 'text-amber-600', bg: 'bg-amber-100' },
            { name: 'Kunjungan Rumah', url: '{{ route('home-visits.index') }}', category: 'Kesiswaan', icon: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6', color: 'text-teal-600', bg: 'bg-teal-100' },
            { name: 'Beasiswa Siswa', url: '{{ route('scholarships.index') }}', category: 'Kesiswaan', icon: 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', color: 'text-orange-600', bg: 'bg-orange-100' },
            { name: 'Master Beasiswa', url: '{{ route('scholarship-programs.index') }}', category: 'Kesiswaan', icon: 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10', color: 'text-purple-600', bg: 'bg-purple-100' },
            { name: 'Kategori Pelanggaran', url: '{{ route('violation-categories.index') }}', category: 'Kesiswaan', icon: 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z', color: 'text-orange-500', bg: 'bg-orange-100' },
            { name: 'Tahapan Pembinaan', url: '{{ route('discipline-stages.index') }}', category: 'Kesiswaan', icon: 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', color: 'text-purple-600', bg: 'bg-purple-100' },
            { name: 'Piket Guru', url: '{{ route('duty-schedules.index') }}', category: 'Kesiswaan', icon: 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4', color: 'text-sky-600', bg: 'bg-sky-100' },
            { name: 'Aturan Absensi', url: '{{ route('attendance-rules.index') }}', category: 'Absensi', icon: 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', color: 'text-rose-600', bg: 'bg-rose-100' },
            { name: 'Rekap RFID', url: '{{ route('rfid-attendances.index') }}', category: 'Absensi', icon: 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', color: 'text-emerald-500', bg: 'bg-emerald-100' },
            { name: 'Terminal Scan', url: '{{ route('gate-scan.index') }}', category: 'Absensi', icon: 'M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z', color: 'text-blue-500', bg: 'bg-blue-100' },
            { name: 'Absensi Ekskul', url: '{{ route('extracurricular-attendances.index') }}', category: 'Absensi', icon: 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01', color: 'text-indigo-600', bg: 'bg-indigo-100' },
            { name: 'Jadwal Pelajaran', url: '{{ route('schedules.index') }}', category: 'Akademik', icon: 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', color: 'text-teal-600', bg: 'bg-teal-100' },
            { name: 'Sesi Waktu', url: '{{ route('time-slots.index') }}', category: 'Akademik', icon: 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', color: 'text-slate-500', bg: 'bg-slate-100' },
            { name: 'Mata Pelajaran', url: '{{ route('subjects.index') }}', category: 'Akademik', icon: 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', color: 'text-indigo-500', bg: 'bg-indigo-100' },
            { name: 'Daftar Kelas', url: '{{ route('class-rooms.index') }}', category: 'Akademik', icon: 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4', color: 'text-blue-500', bg: 'bg-blue-100' },
            { name: 'Tahun Ajaran', url: '{{ route('academic-years.index') }}', category: 'Akademik', icon: 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', color: 'text-cyan-600', bg: 'bg-cyan-100' },
            { name: 'Hari Libur', url: '{{ route('holidays.index') }}', category: 'Akademik', icon: 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 000 2v12a2 2 0 002 2z', color: 'text-purple-600', bg: 'bg-purple-100' },
            { name: 'Guru', url: '{{ route('teachers.index') }}', category: 'Data Referensi', icon: 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', color: 'text-pink-500', bg: 'bg-pink-100' },
            { name: 'Siswa', url: '{{ route('students.index') }}', category: 'Data Referensi', icon: 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z', color: 'text-orange-500', bg: 'bg-orange-100' },
            { name: 'Role', url: '{{ route('roles.index') }}', category: 'Data Referensi', icon: 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z', color: 'text-violet-500', bg: 'bg-violet-100' },
            { name: 'Pengguna', url: '{{ route('users.index') }}', category: 'Data Referensi', icon: 'M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4', color: 'text-purple-600', bg: 'bg-purple-100' },
            { name: 'Kartu Pelajar', url: '{{ route('student-cards.index') }}', category: 'Data Referensi', icon: 'M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2', color: 'text-indigo-600', bg: 'bg-indigo-100' },
            { name: 'Laporan', url: '{{ route('reports.attendance') }}', category: 'Lainnya', icon: 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', color: 'text-teal-600', bg: 'bg-teal-100' },
            { name: 'Kelola Dokumentasi', url: '{{ route('admin.docs.index') }}', category: 'Lainnya', icon: 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', color: 'text-orange-600', bg: 'bg-orange-100' },
            { name: 'Profil Admin', url: '{{ route('profile.edit') }}', category: 'Lainnya', icon: 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z', color: 'text-gray-500', bg: 'bg-gray-100' },
            { name: 'Profil Sekolah', url: '{{ route('school-profiles.edit') }}', category: 'Lainnya', icon: 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4', color: 'text-emerald-600', bg: 'bg-emerald-100' }
        ],
        get filteredMenus() {
            if (this.search === '') return [];
            return this.menus.filter(m => m.name.toLowerCase().includes(this.search.toLowerCase()) || m.category.toLowerCase().includes(this.search.toLowerCase()));
        }
    }">

        <!-- Header & Search -->
        <div class="mb-8 relative z-50">
            <div class="flex items-center gap-4 mb-5">
                <a href="{{ route('dashboard') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div>
                    <h2 class="text-2xl font-black text-gray-900 tracking-tight">Data Master</h2>
                    <p class="text-xs font-bold text-gray-500 mt-0.5">Kelola seluruh data aplikasi</p>
                </div>
            </div>

            <!-- Autocomplete Search Menu -->
            <div class="relative w-full" @click.away="open = false">
                <div class="flex items-center w-full bg-white border border-gray-200 rounded-2xl shadow-sm focus-within:ring-2 focus-within:ring-purple-500 focus-within:border-purple-500 transition-all overflow-hidden">
                    <div class="pl-4 pr-2 text-gray-400 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input 
                        type="text" 
                        x-model="search" 
                        @focus="open = true"
                        x-ref="searchInput"
                        placeholder="Cari menu master (Contoh: Absensi, Siswa...)"
                        class="w-full py-3.5 px-2 bg-transparent border-none focus:ring-0 text-sm font-bold text-gray-700 placeholder-gray-300"
                    >
                    <button x-show="search.length > 0" @click="search = ''; $refs.searchInput.focus()" style="display: none;" class="px-4 text-gray-400 hover:text-gray-600 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- Dropdown Suggestions -->
                <div x-show="open && search.length > 0" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 translate-y-1"
                     style="display: none;" 
                     class="absolute top-full left-0 right-0 mt-2 bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden max-h-80 overflow-y-auto">
                    
                    <template x-if="filteredMenus.length === 0">
                        <div class="p-4 text-center text-sm font-medium text-gray-500">
                            Menu tidak ditemukan.
                        </div>
                    </template>

                    <template x-for="menu in filteredMenus" :key="menu.name">
                        <a :href="menu.url" class="flex items-center gap-3 p-3 hover:bg-gray-50 transition-colors border-b border-gray-50 last:border-0">
                            <div :class="`w-10 h-10 rounded-xl flex items-center justify-center shrink-0 ${menu.bg} ${menu.color}`">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="menu.icon"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-gray-900" x-text="menu.name"></h4>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider" x-text="menu.category"></p>
                            </div>
                        </a>
                    </template>
                </div>
            </div>
        </div>

        <!-- KESISWAAN -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-5">
            <div class="flex items-center gap-2 mb-4">
                <div class="w-1 h-4 bg-red-500 rounded-full"></div>
                <h3 class="text-sm font-black text-gray-900 tracking-tight">Kesiswaan</h3>
            </div>
            <div class="grid grid-cols-4 gap-3">
                <a href="{{ route('attendances.index') }}" class="flex flex-col items-center gap-2 group cursor-pointer">
                    <div class="w-14 h-14 bg-emerald-100 rounded-[1rem] flex items-center justify-center text-emerald-600 shadow-sm group-hover:scale-105 transition-transform border border-emerald-200/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-gray-600">Absensi</span>
                </a>
                <a href="{{ route('violations.index') }}" class="flex flex-col items-center gap-2 group cursor-pointer">
                    <div class="w-14 h-14 bg-rose-100 rounded-[1rem] flex items-center justify-center text-rose-500 shadow-sm group-hover:scale-105 transition-transform border border-rose-200/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-gray-600">Pelanggaran</span>
                </a>
                <a href="{{ route('sanctions.index') }}" class="flex flex-col items-center gap-2 group cursor-pointer">
                    <div class="w-14 h-14 bg-amber-100 rounded-[1rem] flex items-center justify-center text-amber-600 shadow-sm group-hover:scale-105 transition-transform border border-amber-200/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-gray-600">Pembinaan</span>
                </a>
                <a href="{{ route('home-visits.index') }}" class="flex flex-col items-center gap-2 group cursor-pointer">
                    <div class="w-14 h-14 bg-teal-100 rounded-[1rem] flex items-center justify-center text-teal-600 shadow-sm group-hover:scale-105 transition-transform border border-teal-200/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-gray-600">Kunjungan</span>
                </a>
                <a href="{{ route('violation-categories.index') }}" class="flex flex-col items-center gap-2 group cursor-pointer">
                    <div class="w-14 h-14 bg-orange-100 rounded-[1rem] flex items-center justify-center text-orange-500 shadow-sm group-hover:scale-105 transition-transform border border-orange-200/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-gray-600">Kategori</span>
                </a>
                <a href="{{ route('discipline-stages.index') }}" class="flex flex-col items-center gap-2 group cursor-pointer">
                    <div class="w-14 h-14 bg-purple-100 rounded-[1rem] flex items-center justify-center text-purple-600 shadow-sm group-hover:scale-105 transition-transform border border-purple-200/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-gray-600 text-center leading-tight">Tahapan<br>Pembinaan</span>
                </a>
                <a href="{{ route('duty-schedules.index') }}" class="flex flex-col items-center gap-2 group cursor-pointer">
                    <div class="w-14 h-14 bg-sky-100 rounded-[1rem] flex items-center justify-center text-sky-600 shadow-sm group-hover:scale-105 transition-transform border border-sky-200/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-gray-600">Piket</span>
                </a>
                <a href="{{ route('extracurriculars.index') }}" class="flex flex-col items-center gap-2 group cursor-pointer">
                    <div class="w-14 h-14 bg-purple-100 rounded-[1rem] flex items-center justify-center text-purple-600 shadow-sm group-hover:scale-105 transition-transform border border-purple-200/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-gray-600">Ekskul</span>
                </a>
                <a href="{{ route('extracurricular-attendances.index') }}" class="flex flex-col items-center gap-2 group cursor-pointer">
                    <div class="w-14 h-14 bg-indigo-100 rounded-[1rem] flex items-center justify-center text-indigo-600 shadow-sm group-hover:scale-105 transition-transform border border-indigo-200/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-gray-600 text-center leading-tight">Absensi<br>Ekskul</span>
                </a>
                <a href="{{ route('attendance-rules.index') }}" class="flex flex-col items-center gap-2 group cursor-pointer">
                    <div class="w-14 h-14 bg-rose-100 rounded-[1rem] flex items-center justify-center text-rose-600 shadow-sm group-hover:scale-105 transition-transform border border-rose-200/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-gray-600 text-center">Aturan<br>Absensi</span>
                </a>
                <a href="{{ route('rfid-attendances.index') }}" class="flex flex-col items-center gap-2 group cursor-pointer">
                    <div class="w-14 h-14 bg-emerald-100 rounded-[1rem] flex items-center justify-center text-emerald-500 shadow-sm group-hover:scale-105 transition-transform border border-emerald-200/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-gray-600 text-center">Rekap<br>RFID</span>
                </a>
                <a href="{{ route('gate-scan.index') }}" class="flex flex-col items-center gap-2 group cursor-pointer">
                    <div class="w-14 h-14 bg-blue-100 rounded-[1rem] flex items-center justify-center text-blue-500 shadow-sm group-hover:scale-105 transition-transform border border-blue-200/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-gray-600 text-center">Terminal<br>Scan</span>
                </a>
            </div>
        </div>

        <!-- AKADEMIK -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-5">
            <div class="flex items-center gap-2 mb-4">
                <div class="w-1 h-4 bg-blue-500 rounded-full"></div>
                <h3 class="text-sm font-black text-gray-900 tracking-tight">Akademik</h3>
            </div>
            <div class="grid grid-cols-4 gap-3">
                <a href="{{ route('schedules.index') }}" class="flex flex-col items-center gap-2 group cursor-pointer">
                    <div class="w-14 h-14 bg-teal-100 rounded-[1rem] flex items-center justify-center text-teal-600 shadow-sm group-hover:scale-105 transition-transform border border-teal-200/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-gray-600">Jadwal</span>
                </a>
                <a href="{{ route('time-slots.index') }}" class="flex flex-col items-center gap-2 group cursor-pointer">
                    <div class="w-14 h-14 bg-slate-100 rounded-[1rem] flex items-center justify-center text-slate-500 shadow-sm group-hover:scale-105 transition-transform border border-slate-200/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-gray-600">Sesi Waktu</span>
                </a>
                <a href="{{ route('subjects.index') }}" class="flex flex-col items-center gap-2 group cursor-pointer">
                    <div class="w-14 h-14 bg-indigo-100 rounded-[1rem] flex items-center justify-center text-indigo-500 shadow-sm group-hover:scale-105 transition-transform border border-indigo-200/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-gray-600">Pelajaran</span>
                </a>
                <a href="{{ route('class-rooms.index') }}" class="flex flex-col items-center gap-2 group cursor-pointer">
                    <div class="w-14 h-14 bg-blue-100 rounded-[1rem] flex items-center justify-center text-blue-500 shadow-sm group-hover:scale-105 transition-transform border border-blue-200/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-gray-600">Kelas</span>
                </a>
                <a href="{{ route('academic-years.index') }}" class="flex flex-col items-center gap-2 group cursor-pointer">
                    <div class="w-14 h-14 bg-cyan-100 rounded-[1rem] flex items-center justify-center text-cyan-600 shadow-sm group-hover:scale-105 transition-transform border border-cyan-200/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-gray-600">Tahun Ajaran</span>
                </a>
                <a href="{{ route('holidays.index') }}" class="flex flex-col items-center gap-2 group cursor-pointer">
                    <div class="w-14 h-14 bg-purple-100 rounded-[1rem] flex items-center justify-center text-purple-600 shadow-sm group-hover:scale-105 transition-transform border border-purple-200/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-gray-600">Hari Libur</span>
                </a>
            </div>
        </div>

        <!-- DATA REFERENSI -->
        <div x-show="filteredMenus.filter(m => m.category === 'Data Referensi').length > 0">
            <div class="flex items-center gap-3 mb-4 mt-8 px-2">
                <div class="w-1 h-6 bg-pink-500 rounded-full"></div>
                <h3 class="text-sm font-black text-gray-900 tracking-tight">Data Referensi</h3>
            </div>
            <div class="grid grid-cols-4 gap-3">
                <a href="{{ route('teachers.index') }}" class="flex flex-col items-center gap-2 group cursor-pointer">
                    <div class="w-14 h-14 bg-pink-100 rounded-[1rem] flex items-center justify-center text-pink-500 shadow-sm group-hover:scale-105 transition-transform border border-pink-200/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-gray-600">Guru</span>
                </a>
                <a href="{{ route('students.index') }}" class="flex flex-col items-center gap-2 group cursor-pointer">
                    <div class="w-14 h-14 bg-orange-100 rounded-[1rem] flex items-center justify-center text-orange-500 shadow-sm group-hover:scale-105 transition-transform border border-orange-200/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-gray-600">Siswa</span>
                </a>
                <a href="{{ route('roles.index') }}" class="flex flex-col items-center gap-2 group cursor-pointer">
                    <div class="w-14 h-14 bg-violet-100 rounded-[1rem] flex items-center justify-center text-violet-500 shadow-sm group-hover:scale-105 transition-transform border border-violet-200/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-gray-600">Role</span>
                </a>
                <a href="{{ route('users.index') }}" class="flex flex-col items-center gap-2 group cursor-pointer">
                    <div class="w-14 h-14 bg-purple-100 rounded-[1rem] flex items-center justify-center text-purple-600 shadow-sm group-hover:scale-105 transition-transform border border-purple-200/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-gray-600">Pengguna</span>
                </a>
                <a href="{{ route('student-cards.index') }}" class="flex flex-col items-center gap-2 group cursor-pointer">
                    <div class="w-14 h-14 bg-indigo-100 rounded-[1rem] flex items-center justify-center text-indigo-600 shadow-sm group-hover:scale-105 transition-transform border border-indigo-200/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-gray-600 text-center">Kartu<br>Pelajar</span>
                </a>
            </div>
        </div>

        <!-- LAPORAN & LAINNYA -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-5">
            <div class="flex items-center gap-2 mb-4">
                <div class="w-1 h-4 bg-teal-500 rounded-full"></div>
                <h3 class="text-sm font-black text-gray-900 tracking-tight">Lainnya</h3>
            </div>
            <div class="grid grid-cols-4 gap-3">
                <a href="{{ route('reports.index') }}" class="flex flex-col items-center gap-2 group cursor-pointer">
                    <div class="w-14 h-14 bg-teal-100 rounded-[1rem] flex items-center justify-center text-teal-600 shadow-sm group-hover:scale-105 transition-transform border border-teal-200/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-gray-600">Laporan</span>
                </a>
                <a href="{{ route('profile.edit') }}" class="flex flex-col items-center gap-2 group cursor-pointer">
                    <div class="w-14 h-14 bg-gray-100 rounded-[1rem] flex items-center justify-center text-gray-500 shadow-sm group-hover:scale-105 transition-transform border border-gray-200/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-gray-600 text-center">Profil Admin</span>
                </a>
                <a href="{{ route('school-profiles.edit') }}" class="flex flex-col items-center gap-2 group cursor-pointer">
                    <div class="w-14 h-14 bg-emerald-100 rounded-[1rem] flex items-center justify-center text-emerald-600 shadow-sm group-hover:scale-105 transition-transform border border-emerald-200/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-gray-600 text-center">Profil Sekolah</span>
                </a>
            </div>
        </div>

    </div>
</x-app-layout>
