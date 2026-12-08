<x-app-layout>
    @push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <style>
        .dataTables_wrapper .dataTables_length select {
            border-radius: 0.75rem;
            border: none;
            padding-top: 0.4rem;
            padding-bottom: 0.4rem;
            padding-left: 0.75rem;
            padding-right: 2rem;
            font-size: 0.8125rem;
            font-weight: 700;
            color: #475569;
            background-color: #f1f5f9;
        }
        .dataTables_wrapper .dataTables_filter {
            display: none;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: 0.75rem !important;
            margin: 0 0.15rem;
            padding: 0.35rem 0.75rem !important;
            font-size: 0.75rem !important;
            font-weight: 700 !important;
            border: none !important;
            background: #f8fafc !important;
            color: #475569 !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #fef3c7 !important;
            color: #b45309 !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: #f59e0b !important;
            color: #ffffff !important;
            box-shadow: 0 4px 10px rgba(245, 158, 11, 0.25) !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled,
        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
            opacity: 0.4;
            background: transparent !important;
            color: #94a3b8 !important;
        }

        /* Borderless Clean Table Styling */
        table.dataTable,
        table.dataTable thead,
        table.dataTable tbody,
        table.dataTable thead th,
        table.dataTable tbody td {
            border: none !important;
        }
        table.dataTable {
            border-collapse: separate !important;
            border-spacing: 0 !important;
            font-size: 12px !important;
            width: 100% !important;
        }
        table.dataTable thead th {
            background-color: #f8fafc !important;
            color: #64748b !important;
            font-size: 11px !important;
            font-weight: 800 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.05em !important;
            padding: 0.75rem 0.85rem !important;
            vertical-align: middle;
        }
        table.dataTable thead th:first-child {
            border-top-left-radius: 1rem;
            border-bottom-left-radius: 1rem;
        }
        table.dataTable thead th:last-child {
            border-top-right-radius: 1rem;
            border-bottom-right-radius: 1rem;
        }
        table.dataTable tbody td {
            padding: 0.75rem 0.85rem !important;
            vertical-align: middle;
            font-size: 12px !important;
        }
        table.dataTable tbody tr:nth-child(odd) {
            background-color: #f8fafc !important;
        }
        table.dataTable tbody tr:nth-child(even) {
            background-color: #ffffff !important;
        }
        table.dataTable tbody tr:hover {
            background-color: #fffbeb !important;
        }
        table.dataTable tbody tr td:first-child {
            border-top-left-radius: 0.75rem;
            border-bottom-left-radius: 0.75rem;
        }
        table.dataTable tbody tr td:last-child {
            border-top-right-radius: 0.75rem;
            border-bottom-right-radius: 0.75rem;
        }
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_length {
            font-size: 12px !important;
            font-weight: 700 !important;
            color: #64748b !important;
        }
        .dataTables_processing {
            background: rgba(255, 255, 255, 0.95) !important;
            border: none !important;
            border-radius: 1rem !important;
            box-shadow: 0 10px 25px -5px rgba(245, 158, 11, 0.15) !important;
            color: #d97706 !important;
            font-weight: 800 !important;
            font-size: 13px !important;
            padding: 12px 24px !important;
            z-index: 50 !important;
        }
    </style>
    @endpush

    <div class="p-5 pt-4" x-data="leaderboardPage()">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <a href="{{ $isStudent ? route('dashboard') : route('student-rewards.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-500 hover:text-amber-600 transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div>
                    <h2 class="text-xl font-black text-gray-900 tracking-tight flex items-center gap-2">
                        <span>🏆</span>
                        <span>Leaderboard & Peringkat Siswa Berprestasi</span>
                    </h2>
                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">
                        Peringkat Poin Kedisiplinan & Siswa Teladan &bull; Modal Awal 100 Poin Uncapped (&gt;100)
                    </p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('student-rewards.index') }}" class="px-3.5 py-2.5 bg-white hover:bg-emerald-50 text-emerald-700 rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-sm border border-gray-100">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    <span>{{ $isStudent ? 'Riwayat Reward Saya' : 'Riwayat Reward' }}</span>
                </a>
                @if(!$isStudent)
                    <a href="{{ route('reward-categories.index') }}" class="px-3.5 py-2.5 bg-white hover:bg-slate-50 text-slate-700 rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-sm border border-gray-100">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                        <span>Master Kategori</span>
                    </a>
                    <a href="{{ route('student-rewards.create') }}" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-lg shadow-emerald-600/25">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                        </svg>
                        <span>Beri Reward Siswa (Cart)</span>
                    </a>
                @endif
            </div>
        </div>

        {{-- Overview Cards --}}
        @if($isStudent)
            <!-- Personal Student Points & Rank Cards -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 mb-3">
                <!-- 1. Peringkat Sekolah Siswa -->
                <div class="bg-gradient-to-br from-amber-50 to-orange-50/60 rounded-2xl p-4 border border-amber-200/80 shadow-sm flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-amber-500 text-white flex items-center justify-center font-black shrink-0 shadow-md shadow-amber-500/20">
                        <span class="text-xl">🏆</span>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[10px] font-black uppercase tracking-wider text-amber-800">Peringkat Sekolah Saya</p>
                        <p class="text-2xl font-black text-amber-950 leading-tight tabular-nums">#{{ $myRank ?? '-' }}</p>
                        <p class="text-[10px] font-bold text-amber-700 truncate mt-0.5">dari {{ number_format($totalStudents) }} Siswa</p>
                    </div>
                </div>

                <!-- 2. Saldo Poin Berjalan -->
                <div class="bg-gradient-to-br from-emerald-50 to-teal-50/60 rounded-2xl p-4 border border-emerald-200/80 shadow-sm flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-black shrink-0 shadow-md shadow-emerald-600/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[10px] font-black uppercase tracking-wider text-emerald-800">Saldo Poin Saya</p>
                        <p class="text-2xl font-black text-emerald-950 leading-tight tabular-nums">{{ $myStudentPoint?->remaining_point ?? 100 }} <span class="text-xs font-bold text-emerald-700">Pts</span></p>
                        <p class="text-[10px] font-bold text-emerald-700 truncate mt-0.5">Modal + Reward - Sanksi</p>
                    </div>
                </div>

                <!-- 3. Total Poin Reward Positif -->
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50/60 rounded-2xl p-4 border border-blue-200/80 shadow-sm flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-blue-600 text-white flex items-center justify-center font-black shrink-0 shadow-md shadow-blue-600/20">
                        <span class="text-xl">🌟</span>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[10px] font-black uppercase tracking-wider text-blue-800">Total Reward Diperoleh</p>
                        <p class="text-2xl font-black text-blue-950 leading-tight tabular-nums">+{{ $myStudentPoint?->points_rewarded ?? 0 }} <span class="text-xs font-bold text-blue-700">Pts</span></p>
                        <p class="text-[10px] font-bold text-blue-700 truncate mt-0.5">{{ $myStudentPoint?->total_reward_records ?? 0 }} Apresiasi Karakter</p>
                    </div>
                </div>

                <!-- 4. Status Level Karakter -->
                <div class="bg-gradient-to-br from-purple-50 to-fuchsia-50/60 rounded-2xl p-4 border border-purple-200/80 shadow-sm flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-purple-600 text-white flex items-center justify-center font-black shrink-0 shadow-md shadow-purple-600/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[10px] font-black uppercase tracking-wider text-purple-800">Status Karakter</p>
                        <p class="text-lg font-black text-purple-950 leading-tight truncate">
                            {{ ($myStudentPoint?->remaining_point ?? 100) > 100 ? 'Siswa Teladan' : (($myStudentPoint?->remaining_point ?? 100) >= 90 ? 'Sangat Baik' : 'Tertib') }}
                        </p>
                        <p class="text-[10px] font-bold text-purple-700 truncate mt-0.5">SOP Tahap I (Aman)</p>
                    </div>
                </div>
            </div>

            <!-- Benchmark Info Strip -->
            <div class="mb-6 px-4 py-2.5 rounded-2xl bg-white border border-gray-100 flex flex-wrap items-center justify-between gap-3 text-xs text-gray-500 shadow-xs">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="font-bold text-gray-400 text-[11px] uppercase tracking-wider">Benchmark Sekolah:</span>
                    <span class="inline-flex items-center gap-1 font-bold text-gray-700 bg-gray-50 px-2.5 py-1 rounded-lg">
                        <span>🏆 Tertinggi:</span> <strong class="text-emerald-700 font-mono">{{ number_format($highestScore) }} Pts</strong>
                    </span>
                    <span class="inline-flex items-center gap-1 font-bold text-gray-700 bg-gray-50 px-2.5 py-1 rounded-lg">
                        <span>📊 Rata-rata:</span> <strong class="text-blue-700 font-mono">{{ $averageScore }} Pts</strong>
                    </span>
                    <span class="inline-flex items-center gap-1 font-bold text-gray-700 bg-gray-50 px-2.5 py-1 rounded-lg">
                        <span>🌟 Siswa Teladan (&gt;100):</span> <strong class="text-amber-700 font-mono">{{ number_format($uncappedTopStudents) }} Siswa</strong>
                    </span>
                </div>
                <div class="text-[11px] font-bold text-amber-700">
                    Posisi akun Anda ditandai dengan badge <span class="px-1.5 py-0.5 bg-amber-200 text-amber-900 rounded font-black text-[10px]">Anda</span>
                </div>
            </div>
        @else
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 mb-6">
                <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-black shrink-0">
                        <span class="text-xl">🌟</span>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[10px] font-black uppercase tracking-wider text-amber-700">Siswa Teladan (&gt; 100)</p>
                        <p class="text-xl font-black text-amber-900 leading-tight tabular-nums">{{ number_format($uncappedTopStudents) }}</p>
                        <p class="text-[10px] font-bold text-amber-600 truncate mt-0.5">Poin Melampaui Modal</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-black shrink-0">
                        <span class="text-xl">🏆</span>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[10px] font-black uppercase tracking-wider text-emerald-700">Poin Tertinggi Sekolah</p>
                        <p class="text-xl font-black text-emerald-800 leading-tight tabular-nums">{{ number_format($highestScore) }} <span class="text-xs font-bold text-emerald-600">Pts</span></p>
                        <p class="text-[10px] font-bold text-emerald-600 truncate mt-0.5">Top Ranking #1</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-black shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[10px] font-black uppercase tracking-wider text-blue-700">Rata-rata Poin Siswa</p>
                        <p class="text-xl font-black text-blue-900 leading-tight tabular-nums">{{ $averageScore }} <span class="text-xs font-bold text-blue-600">Pts</span></p>
                        <p class="text-[10px] font-bold text-blue-600 truncate mt-0.5">Seluruh Angkatan</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center font-black shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[10px] font-black uppercase tracking-wider text-gray-400">Total Siswa Aktif</p>
                        <p class="text-xl font-black text-gray-900 leading-tight tabular-nums">{{ number_format($totalStudents) }}</p>
                        <p class="text-[10px] font-bold text-gray-400 truncate mt-0.5">TP {{ $activePeriod?->academicYear?->year_label ?? '2026/2027' }}</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- DataTable Container Card (Borderless) -->
        <div class="bg-white rounded-3xl shadow-sm overflow-hidden mb-8">
            <!-- Table Toolbar -->
            <div class="p-4 bg-white flex flex-wrap items-center gap-3">
                <div class="relative flex-1 min-w-[220px]">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input type="text" id="dt_search" placeholder="Cari nama siswa, NIS, kelas..."
                        class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border-0 rounded-2xl text-xs font-bold text-gray-800 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-amber-200 transition-all">
                </div>

                <div class="w-full sm:w-auto min-w-[170px]">
                    <select id="dt_class" @change="onFilterChange()"
                        class="w-full bg-gray-50 border-0 rounded-2xl px-3.5 py-2.5 text-xs font-bold text-gray-700 focus:bg-white focus:ring-2 focus:ring-amber-200 transition-all">
                        <option value="">Semua Kelas ({{ $classes->count() }})</option>
                        @foreach($classes as $cr)
                            <option value="{{ $cr->id }}">{{ $cr->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="w-full sm:w-auto min-w-[180px]">
                    <select id="dt_level" @change="onFilterChange()"
                        class="w-full bg-gray-50 border-0 rounded-2xl px-3.5 py-2.5 text-xs font-bold text-gray-700 focus:bg-white focus:ring-2 focus:ring-amber-200 transition-all">
                        <option value="">Semua Level Karakter</option>
                        <option value="teladan">🌟 Siswa Teladan (&gt; 100 Poin)</option>
                        <option value="sangat_baik">🟢 Sangat Baik (90 - 100 Poin)</option>
                        <option value="cukup">🟡 Cukup / Tertib (75 - 89 Poin)</option>
                        <option value="pembinaan">🔴 Perlu Pembinaan (&lt; 75 Poin)</option>
                    </select>
                </div>

                <button type="button" @click="resetFilters()"
                    class="px-3.5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-2xl text-xs font-black transition-colors shrink-0 flex items-center gap-1.5" title="Reset Filter">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    <span>Reset</span>
                </button>
            </div>

            <!-- Table Responsive Wrapper -->
            <div class="overflow-x-auto p-4 pt-0">
                <table id="leaderboardTable" class="w-full text-left">
                    <thead>
                        <tr>
                            <th class="w-14 text-center">Peringkat</th>
                            <th>Siswa</th>
                            <th class="text-center">Modal Awal</th>
                            <th class="text-center">Total Reward (+)</th>
                            <th class="text-center">Pelanggaran (-)</th>
                            <th class="text-center">Saldo Poin</th>
                            <th class="text-center">Status / Level</th>
                            @if(!$isStudent)
                                <th class="text-right" data-orderable="false">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script>
        function leaderboardPage() {
            return {
                onFilterChange() {
                    if (window.leaderboardTable) {
                        window.leaderboardTable.ajax.reload();
                    }
                },
                resetFilters() {
                    $('#dt_search').val('');
                    $('#dt_class').val('');
                    $('#dt_level').val('');
                    if (window.leaderboardTable) {
                        window.leaderboardTable.ajax.reload();
                    }
                }
            }
        }

        $(document).ready(function() {
            function debounce(func, wait) {
                let timeout;
                return function() {
                    const context = this, args = arguments;
                    clearTimeout(timeout);
                    timeout = setTimeout(function() {
                        func.apply(context, args);
                    }, wait);
                };
            }

            if ($.fn.dataTable.isDataTable('#leaderboardTable')) {
                $('#leaderboardTable').DataTable().destroy();
            }

            window.leaderboardTable = $('#leaderboardTable').DataTable({
                processing: true,
                serverSide: true,
                retrieve: true,
                ajax: {
                    url: "{{ route('student-rewards.leaderboard.data') }}",
                    data: function(d) {
                        d.search.value = $('#dt_search').val() || '';
                        d.class_id = $('#dt_class').val() || '';
                        d.level = $('#dt_level').val() || '';
                    }
                },
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json',
                    processing: '<div class="flex items-center gap-2"><svg class="animate-spin h-5 w-5 text-amber-500" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg> <span>Memuat peringkat leaderboard...</span></div>'
                },
                dom: '<"flex flex-wrap items-center justify-between mb-3 text-xs"<"flex items-center gap-2"l>>rt<"flex flex-wrap items-center justify-between mt-4 text-xs"<"text-gray-500 font-bold"i><"mt-2 sm:mt-0"p>>',
                pageLength: 10,
                lengthMenu: [
                    [10, 25, 50, 100],
                    ['10 baris', '25 baris', '50 baris', '100 baris']
                ],
                order: [[5, 'desc']],
                columnDefs: [
                    @if(!$isStudent)
                        { orderable: false, targets: [7] },
                    @endif
                    { className: "text-center align-middle", targets: [0, 2, 3, 4, 5, 6] },
                    { className: "align-middle", targets: '_all' }
                ]
            });

            $('#dt_search').on('input', debounce(function() {
                window.leaderboardTable.ajax.reload();
            }, 350));
        });
    </script>
    @endpush
</x-app-layout>
