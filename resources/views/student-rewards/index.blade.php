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
            background: #dcfce7 !important;
            color: #15803d !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: #10b981 !important;
            color: #ffffff !important;
            box-shadow: 0 4px 10px rgba(16, 185, 129, 0.25) !important;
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
            background-color: #f0fdf4 !important;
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
            box-shadow: 0 10px 25px -5px rgba(16, 185, 129, 0.15) !important;
            color: #059669 !important;
            font-weight: 800 !important;
            font-size: 13px !important;
            padding: 12px 24px !important;
            z-index: 50 !important;
        }
    </style>
    @endpush

    <div class="p-5 pt-4" x-data="studentRewardPage()">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-500 hover:text-emerald-600 transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div>
                    <h2 class="text-xl font-black text-gray-900 tracking-tight">
                        {{ $isStudent ? 'Catatan Reward & Prestasi Saya' : 'Catatan Reward & Apresiasi Siswa' }}
                    </h2>
                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">
                        {{ $isStudent ? 'Apresiasi Karakter Positif & Poin Kedisiplinan Pribadi' : 'Manajemen Penghargaan & Poin Kedisiplinan Positif' }} &bull; {{ number_format($totalRewards) }} Catatan
                    </p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('student-rewards.leaderboard') }}" class="px-3.5 py-2.5 bg-white hover:bg-amber-50 text-amber-600 rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-sm border border-gray-100">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                    <span>Leaderboard Siswa</span>
                </a>
                @if(!$isStudent)
                    <a href="{{ route('reward-categories.index') }}" class="px-3.5 py-2.5 bg-white hover:bg-emerald-50 text-emerald-700 rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-sm border border-gray-100">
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

        @if(session('success'))
            <div class="bg-emerald-50 text-emerald-800 p-4 rounded-2xl mb-6 text-xs font-bold flex items-center gap-3 shadow-sm">
                <div class="w-7 h-7 bg-emerald-100 rounded-xl flex items-center justify-center shrink-0 text-emerald-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                </div>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 text-red-800 p-4 rounded-2xl mb-6 text-xs font-bold flex items-center gap-3 shadow-sm">
                <div class="w-7 h-7 bg-red-100 rounded-xl flex items-center justify-center shrink-0 text-red-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </div>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{-- Overview Cards --}}
        @if($isStudent)
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 mb-6">
                <!-- 1. Total Catatan Reward -->
                <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-black shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[10px] font-black uppercase tracking-wider text-gray-400">Total Reward Saya</p>
                        <p class="text-xl font-black text-gray-900 leading-tight tabular-nums">{{ number_format($totalRewards) }}</p>
                        <p class="text-[10px] font-bold text-emerald-600 truncate mt-0.5">Catatan Apresiasi</p>
                    </div>
                </div>

                <!-- 2. Total Poin Reward -->
                <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-green-50 text-green-600 flex items-center justify-center font-black shrink-0">
                        <span class="text-xl">🌟</span>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[10px] font-black uppercase tracking-wider text-green-700">Poin Reward Tambahan</p>
                        <p class="text-xl font-black text-green-700 leading-tight tabular-nums">+{{ number_format($totalPointsAwarded) }} <span class="text-xs font-bold text-green-600">Pts</span></p>
                        <p class="text-[10px] font-bold text-green-600 truncate mt-0.5">Uncapped Points</p>
                    </div>
                </div>

                <!-- 3. Saldo Poin Berjalan -->
                <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-black shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[10px] font-black uppercase tracking-wider text-purple-700">Saldo Poin Berjalan</p>
                        <p class="text-xl font-black text-purple-900 leading-tight tabular-nums">{{ $myRemainingPoints }} <span class="text-xs font-bold text-purple-600">Pts</span></p>
                        <p class="text-[10px] font-bold text-purple-600 truncate mt-0.5">100 + Reward - Sanksi</p>
                    </div>
                </div>

                <!-- 4. Peringkat Sekolah -->
                <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-black shrink-0">
                        <span class="text-xl">🏆</span>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[10px] font-black uppercase tracking-wider text-amber-700">Peringkat Sekolah</p>
                        <p class="text-xl font-black text-amber-800 leading-tight tabular-nums">#{{ $myRank }}</p>
                        <p class="text-[10px] font-bold text-amber-600 truncate mt-0.5">dari {{ number_format($totalStudents) }} Siswa</p>
                    </div>
                </div>
            </div>
        @else
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 mb-6">
                <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-black shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[10px] font-black uppercase tracking-wider text-gray-400">Total Catatan Reward</p>
                        <p class="text-xl font-black text-gray-900 leading-tight tabular-nums">{{ number_format($totalRewards) }}</p>
                        <p class="text-[10px] font-bold text-gray-400 truncate mt-0.5">{{ $classes->count() }} Kelas Terdaftar</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-green-50 text-green-600 flex items-center justify-center font-black shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[10px] font-black uppercase tracking-wider text-green-700">Total Poin Diapresiasi</p>
                        <p class="text-xl font-black text-green-700 leading-tight tabular-nums">+{{ number_format($totalPointsAwarded) }} <span class="text-xs font-bold text-green-600">Pts</span></p>
                        <p class="text-[10px] font-bold text-green-600 truncate mt-0.5">Penghargaan Positif</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-black shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[10px] font-black uppercase tracking-wider text-amber-700">Siswa Berprestasi</p>
                        <p class="text-xl font-black text-amber-800 leading-tight tabular-nums">{{ number_format($uniqueStudentsRewarded) }}</p>
                        <p class="text-[10px] font-bold text-amber-600 truncate mt-0.5">Menerima Apresiasi</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-black shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[10px] font-black uppercase tracking-wider text-blue-700">Reward Bulan Ini</p>
                        <p class="text-xl font-black text-blue-900 leading-tight tabular-nums">{{ number_format($monthRewards) }}</p>
                        <p class="text-[10px] font-bold text-blue-600 truncate mt-0.5">{{ now()->translatedFormat('F Y') }}</p>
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
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input type="text" id="dt_search" placeholder="{{ $isStudent ? 'Cari kategori reward, tanggal, catatan...' : 'Cari nama siswa, NIS, kategori, catatan, pemberi reward...' }}"
                        class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border-0 rounded-2xl text-xs font-bold text-gray-800 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-emerald-200 transition-all">
                </div>

                @if(!$isStudent)
                    <div class="w-full sm:w-auto min-w-[170px]">
                        <select id="dt_class" @change="onFilterChange()"
                            class="w-full bg-gray-50 border-0 rounded-2xl px-3.5 py-2.5 text-xs font-bold text-gray-700 focus:bg-white focus:ring-2 focus:ring-emerald-200 transition-all">
                            <option value="">Semua Kelas ({{ $classes->count() }})</option>
                            @foreach($classes as $cr)
                                <option value="{{ $cr->id }}">{{ $cr->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="w-full sm:w-auto min-w-[180px]">
                    <select id="dt_category" @change="onFilterChange()"
                        class="w-full bg-gray-50 border-0 rounded-2xl px-3.5 py-2.5 text-xs font-bold text-gray-700 focus:bg-white focus:ring-2 focus:ring-emerald-200 transition-all">
                        <option value="">Semua Kategori Reward</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }} (+{{ $cat->point_value }})</option>
                        @endforeach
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
                <table id="studentRewardsTable" class="w-full text-left">
                    <thead>
                        <tr>
                            <th class="w-12 text-center" data-orderable="false">No</th>
                            <th>{{ $isStudent ? 'Siswa' : 'Siswa Penerima' }}</th>
                            <th>Kategori Reward</th>
                            <th class="text-center">Poin Tambahan</th>
                            <th>Tanggal</th>
                            <th>Catatan / Alasan</th>
                            <th>Diberikan Oleh</th>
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
        function studentRewardPage() {
            return {
                onFilterChange() {
                    if (window.studentRewardTable) {
                        window.studentRewardTable.ajax.reload();
                    }
                },
                resetFilters() {
                    $('#dt_search').val('');
                    $('#dt_class').val('');
                    $('#dt_category').val('');
                    if (window.studentRewardTable) {
                        window.studentRewardTable.ajax.reload();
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

            if ($.fn.dataTable.isDataTable('#studentRewardsTable')) {
                $('#studentRewardsTable').DataTable().destroy();
            }

            window.studentRewardTable = $('#studentRewardsTable').DataTable({
                processing: true,
                serverSide: true,
                retrieve: true,
                ajax: {
                    url: "{{ route('student-rewards.data') }}",
                    data: function(d) {
                        d.search.value = $('#dt_search').val() || '';
                        d.class_id = $('#dt_class').length ? ($('#dt_class').val() || '') : '';
                        d.category_id = $('#dt_category').val() || '';
                    }
                },
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json',
                    processing: '<div class="flex items-center gap-2"><svg class="animate-spin h-5 w-5 text-emerald-500" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg> <span>Memuat riwayat reward...</span></div>'
                },
                dom: '<"flex flex-wrap items-center justify-between mb-3 text-xs"<"flex items-center gap-2"l>>rt<"flex flex-wrap items-center justify-between mt-4 text-xs"<"text-gray-500 font-bold"i><"mt-2 sm:mt-0"p>>',
                pageLength: 20,
                lengthMenu: [
                    [10, 20, 50, 100],
                    ['10 baris', '20 baris', '50 baris', '100 baris']
                ],
                order: [[4, 'desc']],
                columnDefs: [
                    { orderable: false, targets: @json($isStudent ? [0] : [0, 7]) },
                    { className: "text-center align-middle", targets: [0, 3] },
                    { className: "align-middle", targets: '_all' }
                ]
            });

            $('#dt_search').on('input', debounce(function() {
                window.studentRewardTable.ajax.reload();
            }, 350));
        });
    </script>
    @endpush
</x-app-layout>
