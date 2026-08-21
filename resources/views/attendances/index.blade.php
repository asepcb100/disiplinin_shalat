<x-app-layout>
    <div class="p-5 pt-4" x-data="attendanceSearch()">
        
        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('master') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div class="flex-1">
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Rekap Kehadiran</h2>
                <p class="text-[11px] font-bold text-gray-500 mt-0.5 uppercase tracking-wider">Daftar Kehadiran Siswa</p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('attendances.create') }}" class="w-10 h-10 bg-purple-600 rounded-full flex items-center justify-center shadow-md shadow-purple-500/30 text-white hover:bg-purple-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                </a>
            </div>
        </div>

        @include('attendances._tabs')

        @if (session('success'))
            <div class="bg-green-50 text-green-700 p-4 rounded-2xl mb-6 text-sm font-bold border border-green-100 flex items-center gap-3">
                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                {{ session('success') }}
            </div>
        @endif

        @if(isset($unrecordedClasses))
            @if($unrecordedClasses->count() > 0)
                <!-- Unrecorded Classes Metric Card -->
                <div class="mb-6 cursor-pointer transform transition-transform hover:scale-[1.01]" @click="showUnrecordedModal = true">
                    <div class="bg-gradient-to-r from-red-500 to-rose-500 rounded-2xl p-5 shadow-lg shadow-red-500/20 text-white flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-2xl font-black">{{ $unrecordedClasses->count() }} Kelas</h3>
                                <p class="text-[11px] font-bold text-white/80 uppercase tracking-wider mt-0.5">Belum Rekap Kehadiran Hari Ini</p>
                            </div>
                        </div>
                        <div>
                            <svg class="w-5 h-5 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </div>
                    </div>
                </div>
                
                <!-- Bottom Sheet Modal for Unrecorded Classes -->
                <div x-show="showUnrecordedModal" style="display: none;" class="fixed inset-0 z-[100] flex items-end sm:items-center justify-center p-0 sm:p-4" x-cloak>
                    <div x-show="showUnrecordedModal" 
                         x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
                         x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
                         class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" @click="showUnrecordedModal = false"></div>
                         
                    <div x-show="showUnrecordedModal" 
                         x-transition:enter="transform transition ease-out duration-300" x-transition:enter-start="translate-y-full sm:translate-y-4 sm:opacity-0" x-transition:enter-end="translate-y-0 sm:opacity-100" 
                         x-transition:leave="transform transition ease-in duration-200" x-transition:leave-start="translate-y-0 sm:opacity-100" x-transition:leave-end="translate-y-full sm:translate-y-4 sm:opacity-0" 
                         class="relative w-full max-w-lg bg-white rounded-t-[2rem] sm:rounded-[2rem] p-6 pb-8 sm:pb-6 shadow-2xl pointer-events-auto flex flex-col max-h-[80vh]">
                        
                        <div class="w-12 h-1.5 bg-gray-200 rounded-full mx-auto mb-6 sm:hidden shrink-0"></div>
                        
                        <div class="flex items-center justify-between mb-4 shrink-0">
                            <div>
                                <h3 class="text-xl font-black text-gray-900">Belum Direkap</h3>
                                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">{{ date('d M Y') }}</p>
                            </div>
                            <button @click="showUnrecordedModal = false" class="w-8 h-8 flex items-center justify-center bg-gray-100 rounded-full text-gray-500 hover:bg-gray-200 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>
                        
                        <div class="overflow-y-auto hide-scrollbar flex-1 -mx-2 px-2 pb-4">
                            <div class="space-y-2">
                                @foreach($unrecordedClasses as $class)
                                    <a href="{{ route('attendances.create', ['class_id' => $class->id]) }}" class="flex items-center justify-between bg-white border border-gray-100 rounded-xl p-4 hover:border-red-200 hover:bg-red-50 transition-colors group">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 bg-red-100 text-red-600 rounded-xl flex items-center justify-center font-black shrink-0">
                                                {{ $class->grade }}
                                            </div>
                                            <div>
                                                <h4 class="text-sm font-black text-gray-900 group-hover:text-red-700">{{ $class->name }}</h4>
                                                <p class="text-[10px] font-bold text-gray-500">{{ $class->students_count }} Siswa</p>
                                            </div>
                                        </div>
                                        <div class="text-red-500 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                        
                        <div class="mt-4 shrink-0">
                            <a href="{{ route('attendances.create') }}" class="flex w-full py-4 items-center justify-center bg-purple-600 text-white rounded-2xl font-black text-sm hover:bg-purple-700 transition-colors shadow-lg shadow-purple-500/30">
                                Mulai Rekap Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <div class="mb-6 bg-teal-50 border border-teal-100 rounded-2xl p-4 flex items-center gap-3 text-teal-700">
                    <div class="w-10 h-10 bg-teal-100 rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-black">Luar Biasa!</h4>
                        <p class="text-[11px] font-bold text-teal-600">Semua kelas sudah direkap kehadirannya hari ini.</p>
                    </div>
                </div>
            @endif
        @endif

        <!-- Search & Filter -->
        <div class="flex gap-2 mb-6">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input type="text" x-model.debounce.500ms="search" placeholder="Cari nama siswa..." class="w-full pl-10 pr-4 py-3 bg-white border border-gray-100 rounded-2xl text-[13px] font-bold text-gray-700 shadow-sm placeholder-gray-400 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all">
            </div>
            <button @click="showFilter = true" class="w-12 h-12 bg-white border border-gray-100 rounded-2xl flex items-center justify-center text-gray-500 shadow-sm hover:bg-purple-50 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0 relative">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                </svg>
                <div x-show="hasActiveFilter" style="display: none;" class="absolute top-2 right-2.5 w-2 h-2 bg-purple-500 rounded-full"></div>
            </button>
        </div>

        <!-- Class Tabs -->
        <div class="flex gap-2 mb-6 overflow-x-auto pb-1 -mx-1 px-1">
            <button @click="classId = ''"
                :class="classId === '' ? 'bg-purple-600 text-white shadow-lg shadow-purple-500/30' : 'bg-white text-gray-600 border border-gray-100 hover:border-purple-200 hover:text-purple-600'"
                class="px-4 py-2.5 rounded-2xl text-xs font-black whitespace-nowrap transition-all shrink-0">
                Semua Kelas
            </button>
            @foreach($classRooms as $cr)
                <button @click="classId = '{{ $cr->id }}'"
                    :class="classId === '{{ $cr->id }}' ? 'bg-purple-600 text-white shadow-lg shadow-purple-500/30' : 'bg-white text-gray-600 border border-gray-100 hover:border-purple-200 hover:text-purple-600'"
                    class="px-4 py-2.5 rounded-2xl text-xs font-black whitespace-nowrap transition-all shrink-0">
                    {{ $cr->name }}
                </button>
            @endforeach
        </div>

        <!-- List Header -->
        <div class="flex justify-between items-end mb-3 px-1">
            <div class="flex items-center gap-2">
                <div class="w-1 h-4 bg-purple-600 rounded-full"></div>
                <h3 class="text-sm font-black text-gray-900 tracking-tight">Daftar Absensi</h3>
            </div>

            <form id="bulk-delete-form" action="{{ route('attendances.bulk-delete') }}" method="POST" class="m-0" x-show="selectedIds.length > 0" style="display: none;">
                @csrf
                <template x-for="id in selectedIds" :key="id">
                    <input type="hidden" name="ids[]" :value="id">
                </template>
                <button type="button" @click="confirmBulkDelete()" class="px-3 py-1.5 bg-red-50 text-red-600 hover:bg-red-100 rounded-xl text-xs font-black transition-colors flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    Hapus Terpilih (<span x-text="selectedIds.length"></span>)
                </button>
            </form>
        </div>

        <!-- List Container -->
        <div id="attendance-list-container">
            @include('attendances.partials.list')
        </div>

        <!-- Filter Modal -->
        <div x-show="showFilter" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
            <div class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm" @click="showFilter = false"></div>
            
            <div class="relative bg-white w-full max-w-[400px] rounded-3xl shadow-2xl overflow-hidden flex flex-col" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="scale-95 opacity-0" x-transition:enter-end="scale-100 opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="scale-100 opacity-100" x-transition:leave-end="scale-95 opacity-0">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-black text-gray-900">Filter Pencarian</h3>
                        <button @click="showFilter = false" class="w-8 h-8 flex items-center justify-center bg-gray-100 rounded-full text-gray-500 hover:bg-gray-200 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Tanggal Mulai</label>
                            <input type="date" x-model="dateFrom" class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all">
                        </div>
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Tanggal Akhir</label>
                            <input type="date" x-model="dateTo" class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all">
                        </div>
                    </div>

                    <div class="mt-8 flex gap-3">
                        <button @click="dateFrom = ''; dateTo = ''; showFilter = false" class="flex-1 py-3.5 bg-gray-100 text-gray-700 rounded-xl text-sm font-black hover:bg-gray-200 transition-colors">
                            Reset
                        </button>
                        <button @click="showFilter = false" class="flex-1 py-3.5 bg-purple-600 text-white rounded-xl text-sm font-black hover:bg-purple-700 transition-colors shadow-lg shadow-purple-500/30">
                            Terapkan
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        function attendanceSearch() {
            return {
                search: '',
                classId: '',
                dateFrom: '{{ request('date_from', date('Y-m-d')) }}',
                dateTo: '{{ request('date_to', date('Y-m-d')) }}',
                showFilter: false,
                showUnrecordedModal: false,
                selectedIds: [],

                get hasActiveFilter() {
                    return this.dateFrom !== '' || this.dateTo !== '';
                },

                get selectAll() {
                    const checkboxes = document.querySelectorAll('#attendance-list-container input[type="checkbox"][x-model="selectedIds"]');
                    if (checkboxes.length === 0) return false;
                    return this.selectedIds.length === checkboxes.length;
                },
                set selectAll(value) {
                    const checkboxes = document.querySelectorAll('#attendance-list-container input[type="checkbox"][x-model="selectedIds"]');
                    if (value) {
                        this.selectedIds = Array.from(checkboxes).map(cb => cb.value);
                    } else {
                        this.selectedIds = [];
                    }
                },

                init() {
                    this.$watch('search', () => { this.fetchData(); this.selectedIds = []; });
                    this.$watch('classId', () => { this.fetchData(); this.selectedIds = []; });
                    this.$watch('dateFrom', () => { this.fetchData(); this.selectedIds = []; });
                    this.$watch('dateTo', () => { this.fetchData(); this.selectedIds = []; });
                },
                fetchData() {
                    let url = new URL('{{ route('attendances.index') }}');
                    if (this.search) url.searchParams.append('search', this.search);
                    if (this.classId) url.searchParams.append('class_id', this.classId);
                    if (this.dateFrom) url.searchParams.append('date_from', this.dateFrom);
                    if (this.dateTo) url.searchParams.append('date_to', this.dateTo);

                    fetch(url, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.text())
                    .then(html => {
                        document.getElementById('attendance-list-container').innerHTML = html;
                    });
                },
                confirmBulkDelete() {
                    Swal.fire({
                        title: 'Hapus ' + this.selectedIds.length + ' Data Absensi?',
                        text: "Data yang dihapus tidak dapat dikembalikan.",
                        icon: 'warning',
                        position: 'bottom',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444',
                        cancelButtonColor: '#f3f4f6',
                        confirmButtonText: 'Ya, Hapus Semua',
                        cancelButtonText: '<span class="text-gray-700">Batal</span>',
                        showClass: { popup: 'animate__animated animate__slideInUp animate__faster' },
                        hideClass: { popup: 'animate__animated animate__slideOutDown animate__faster' },
                        customClass: {
                            popup: 'rounded-t-[2.5rem] pb-8 pt-4 w-full m-0 max-w-full sm:max-w-[400px] sm:rounded-3xl sm:pb-6',
                            title: 'text-xl font-black text-gray-900',
                            htmlContainer: 'text-sm font-bold text-gray-500',
                            actions: 'w-full flex-col gap-2 mt-6 px-4',
                            confirmButton: 'w-full rounded-2xl px-6 py-3.5 font-black text-sm shadow-lg shadow-red-500/30 m-0',
                            cancelButton: 'w-full rounded-2xl px-6 py-3.5 font-black text-sm m-0 border border-gray-200'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.getElementById('bulk-delete-form').submit();
                        }
                    });
                }
            };
        }
    </script>
</x-app-layout>
