<x-app-layout>
    <div class="py-6 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6" x-data="editStudentReward()">
        <!-- Header -->
        <div class="flex items-center gap-4">
            <a href="{{ route('student-rewards.index') }}" class="w-10 h-10 bg-white rounded-2xl flex items-center justify-center shadow-sm border border-slate-200 text-slate-500 hover:text-emerald-600 hover:border-emerald-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h2 class="text-2xl font-black text-slate-800 tracking-tight leading-tight">
                    Edit Data Reward Siswa
                </h2>
                <p class="text-xs font-semibold text-slate-500 mt-0.5">
                    Perbarui informasi penerima reward, poin penghargaan, atau alasan pemberian apresiasi.
                </p>
            </div>
        </div>

        @if(session('error'))
            <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl flex items-center justify-between text-sm font-semibold">
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-100 shadow-sm">
            <form action="{{ route('student-rewards.update', $studentReward->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Siswa Penerima Reward (dengan Autocomplete Ubah Siswa) -->
                <div class="space-y-3">
                    <label class="block text-xs font-bold text-slate-600 uppercase">
                        Siswa Penerima Reward <span class="text-rose-500">*</span>
                    </label>

                    <!-- Kartu Siswa Terpilih -->
                    <div class="flex items-center justify-between p-4 bg-slate-50 rounded-2xl border border-slate-200/80">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-800 font-black text-sm flex items-center justify-center shrink-0" x-text="selectedStudent.full_name ? selectedStudent.full_name.charAt(0) : 'S'"></div>
                            <div>
                                <span class="font-black text-slate-800 text-sm block" x-text="selectedStudent.full_name"></span>
                                <span class="text-xs text-slate-500">
                                    NIS: <span class="font-bold text-slate-700" x-text="selectedStudent.nis || '-'"></span> • Kelas: <span class="font-bold text-slate-700" x-text="selectedStudent.class_name || '-'"></span>
                                </span>
                            </div>
                        </div>
                        <button type="button" @click="showStudentSearch = !showStudentSearch" class="px-3 py-1.5 rounded-xl bg-white border border-slate-200 hover:border-emerald-300 text-slate-700 hover:text-emerald-700 text-xs font-bold transition">
                            <span x-text="showStudentSearch ? 'Tutup Pencarian' : 'Ganti Siswa'"></span>
                        </button>
                    </div>

                    <input type="hidden" name="student_id" :value="selectedStudent.id">

                    <!-- Dropdown Pencarian Siswa (Jika Ingin Mengganti Siswa) -->
                    <div x-show="showStudentSearch" x-transition class="p-4 bg-emerald-50/50 rounded-2xl border border-emerald-100 space-y-3">
                        <div class="relative">
                            <input type="text" x-model="searchQuery" placeholder="Ketik nama atau NIS untuk mengganti siswa..." class="w-full bg-white border-slate-200 rounded-xl py-2.5 px-3.5 text-xs font-semibold text-slate-800 focus:border-emerald-500 focus:ring-emerald-200">
                        </div>
                        <div x-show="searchQuery.trim().length > 0" class="bg-white rounded-xl border border-slate-200 max-h-48 overflow-y-auto divide-y divide-slate-100 shadow-sm">
                            <template x-for="st in filteredStudents" :key="st.id">
                                <button type="button" @click="selectStudent(st)" class="w-full text-left px-3 py-2 text-xs hover:bg-emerald-50 flex items-center justify-between">
                                    <div>
                                        <span class="font-bold text-slate-800" x-text="st.full_name"></span>
                                        <span class="text-slate-400 block text-[11px]" x-text="(st.nis || '-') + ' • ' + (st.class_room ? st.class_room.name : '-')"></span>
                                    </div>
                                    <span class="text-[11px] font-bold text-emerald-600">Pilih &check;</span>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Kategori & Tanggal -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-2">
                            Kategori Reward <span class="text-rose-500">*</span>
                        </label>
                        <select name="reward_category_id" x-model="categoryId" @change="onCategoryChange()" class="w-full bg-slate-50 border-transparent rounded-2xl px-4 py-3 text-sm font-bold text-slate-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" data-points="{{ $cat->point_value }}">
                                    {{ $cat->name }} (+{{ $cat->point_value }} Poin)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-2">
                            Tanggal Penghargaan <span class="text-rose-500">*</span>
                        </label>
                        <input type="date" name="date" value="{{ old('date', $studentReward->date?->format('Y-m-d') ?? date('Y-m-d')) }}" class="w-full bg-slate-50 border-transparent rounded-2xl px-4 py-3 text-sm font-bold text-slate-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all" required>
                    </div>
                </div>

                <!-- Poin Reward -->
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-2">
                        Poin Penghargaan (+) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative max-w-xs">
                        <input type="number" name="point_awarded" x-model.number="pointAwarded" min="1" required class="w-full bg-slate-50 border-transparent rounded-2xl px-4 py-3 text-sm font-black text-emerald-700 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all">
                        <span class="absolute right-4 top-3 text-xs font-bold text-slate-400">Poin</span>
                    </div>
                </div>

                <!-- Catatan / Alasan -->
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-2">
                        Alasan / Catatan Penghargaan
                    </label>
                    <textarea name="notes" rows="3" class="w-full bg-slate-50 border-transparent rounded-2xl px-4 py-3 text-sm font-semibold text-slate-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all" placeholder="Catatan alasan pemberian penghargaan...">{{ old('notes', $studentReward->notes) }}</textarea>
                </div>

                <div class="pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('student-rewards.index') }}" class="px-5 py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black shadow-lg shadow-emerald-600/25 transition active:scale-95">
                        Simpan Perubahan &rarr;
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('editStudentReward', () => ({
                selectedStudent: {
                    id: '{{ $studentReward->student_id }}',
                    full_name: '{{ addslashes($studentReward->student?->full_name ?? '') }}',
                    nis: '{{ $studentReward->student?->nis ?? '' }}',
                    class_name: '{{ $studentReward->student?->classRoom?->name ?? '' }}'
                },
                showStudentSearch: false,
                searchQuery: '',
                categoryId: '{{ $studentReward->reward_category_id }}',
                pointAwarded: {{ $studentReward->point_awarded }},
                students: @json($students),

                get filteredStudents() {
                    const q = this.searchQuery.trim().toLowerCase();
                    if (!q) return [];
                    return this.students.filter(s =>
                        s.full_name.toLowerCase().includes(q) ||
                        (s.nis && s.nis.toLowerCase().includes(q)) ||
                        (s.class_room && s.class_room.name.toLowerCase().includes(q))
                    ).slice(0, 20);
                },

                selectStudent(st) {
                    this.selectedStudent = {
                        id: st.id,
                        full_name: st.full_name,
                        nis: st.nis || '',
                        class_name: st.class_room ? st.class_room.name : ''
                    };
                    this.showStudentSearch = false;
                    this.searchQuery = '';
                },

                onCategoryChange() {
                    const sel = document.querySelector('select[name="reward_category_id"]');
                    if (sel && sel.selectedOptions.length > 0) {
                        const opt = sel.selectedOptions[0];
                        const pts = parseInt(opt.getAttribute('data-points'));
                        if (pts) {
                            this.pointAwarded = pts;
                        }
                    }
                }
            }));
        });
    </script>
</x-app-layout>

