<x-app-layout>
    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6" x-data="studentRewardCart()">
        <!-- Header -->
        <div class="flex items-center gap-4">
            <a href="{{ route('student-rewards.index') }}" class="w-10 h-10 bg-white rounded-2xl flex items-center justify-center shadow-sm border border-slate-200 text-slate-500 hover:text-emerald-600 hover:border-emerald-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h2 class="text-2xl font-black text-slate-800 tracking-tight leading-tight">
                    Beri Reward Siswa (Keranjang / Multi-Siswa)
                </h2>
                <p class="text-xs font-semibold text-slate-500 mt-0.5">
                    Pilih kategori reward dan tambahkan beberapa siswa sekaligus ke dalam keranjang penerima apresiasi.
                </p>
            </div>
        </div>

        @if(session('error'))
            <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl flex items-center justify-between text-sm font-semibold">
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <form action="{{ route('student-rewards.store') }}" method="POST" @submit="syncForm()">
            @csrf

            <!-- Pengaturan Umum Reward -->
            <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm space-y-5 mb-6">
                <h3 class="text-xs font-black text-slate-400 uppercase tracking-wider border-b border-slate-100 pb-3 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>1. Pengaturan Utama Penghargaan</span>
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-2">
                            Kategori Reward <span class="text-rose-500">*</span>
                        </label>
                        <select name="reward_category_id" x-model="selectedCategoryId" @change="onCategoryChange()" class="w-full bg-slate-50 border-transparent rounded-2xl px-4 py-3 text-sm font-bold text-slate-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all" required>
                            <option value="">-- Pilih Kategori Reward --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" data-points="{{ $cat->point_value }}" data-name="{{ $cat->name }}">
                                    {{ $cat->name }} (+{{ $cat->point_value }} Poin)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-2">
                            Tanggal Penghargaan <span class="text-rose-500">*</span>
                        </label>
                        <input type="date" name="date" x-model="date" value="{{ date('Y-m-d') }}" class="w-full bg-slate-50 border-transparent rounded-2xl px-4 py-3 text-sm font-bold text-slate-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all" required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-2">
                            Poin Default Tiap Siswa
                        </label>
                        <div class="relative">
                            <input type="number" name="custom_point" x-model="defaultPoint" @input="updateAllCartPoints()" min="1" class="w-full bg-slate-50 border-transparent rounded-2xl px-4 py-3 text-sm font-black text-emerald-700 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all" placeholder="Poin">
                            <span class="absolute right-4 top-3 text-xs font-bold text-slate-400">Poin</span>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-2">
                        Alasan / Catatan Umum (Diterapkan Otomatis ke Siswa yang Ditambahkan)
                    </label>
                    <input type="text" name="notes" x-model="globalNotes" placeholder="Contoh: Meraih Juara Lomba Cerdas Cermat / Petugas Upacara Bendera HUT RI..." class="w-full bg-slate-50 border-transparent rounded-2xl px-4 py-3 text-sm font-semibold text-slate-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all">
                </div>
            </div>

            <!-- Keranjang Siswa Penerima Reward -->
            <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm space-y-6">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 border-b border-slate-100 pb-3">
                    <h3 class="text-xs font-black text-slate-400 uppercase tracking-wider flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                        <span>2. Keranjang Siswa Penerima Reward (<span x-text="cart.length"></span> Siswa)</span>
                    </h3>
                    <div class="flex items-center gap-2 text-xs font-bold text-slate-500" x-show="cart.length > 0">
                        <span>Total Akumulasi Poin:</span>
                        <span class="px-2.5 py-1 bg-emerald-100 text-emerald-800 rounded-lg font-black" x-text="'+' + totalPoints + ' Poin'"></span>
                    </div>
                </div>

                <!-- Input Autocomplete Siswa -->
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase">
                        Cari & Tambah Siswa ke Keranjang
                    </label>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <div class="md:col-span-2 relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                            <input type="text" x-model="searchQuery" @focus="searchFocused = true" @click.outside="searchFocused = false" placeholder="Ketik nama atau NIS siswa untuk autocomplete..." class="w-full pl-10 bg-slate-50 border-slate-200 rounded-2xl py-3 text-sm font-semibold text-slate-800 focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all shadow-sm">

                            <!-- Dropdown Hasil Pencarian Autocomplete -->
                            <div x-show="searchFocused && searchQuery.trim().length > 0" x-transition style="display: none;" class="absolute z-50 left-0 right-0 mt-2 bg-white border border-slate-100 rounded-2xl shadow-xl max-h-72 overflow-y-auto divide-y divide-slate-100">
                                <template x-if="filteredStudents.length === 0">
                                    <div class="p-4 text-center text-xs font-bold text-slate-400">
                                        Tidak ada siswa yang sesuai dengan kata kunci pencarian.
                                    </div>
                                </template>
                                <template x-for="st in filteredStudents" :key="st.id">
                                    <button type="button" @click="addStudent(st)" class="w-full text-left px-4 py-3 hover:bg-emerald-50 transition-colors flex items-center justify-between group">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-800 font-black text-xs flex items-center justify-center shrink-0" x-text="st.full_name.charAt(0)"></div>
                                            <div>
                                                <p class="text-sm font-black text-slate-800 group-hover:text-emerald-700" x-text="st.full_name"></p>
                                                <p class="text-xs font-semibold text-slate-400">
                                                    NIS: <span x-text="st.nis || '-'"></span> • Kelas: <span class="font-bold text-slate-600" x-text="st.class_room ? st.class_room.name : '-'"></span>
                                                </p>
                                            </div>
                                        </div>
                                        <span class="inline-flex items-center gap-1 text-xs font-black px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 group-hover:bg-emerald-600 group-hover:text-white transition">
                                            <span>+ Tambah</span>
                                        </span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <div>
                            <select x-model="selectedClassFilter" class="w-full bg-slate-50 border-slate-200 rounded-2xl py-3 px-3.5 text-xs font-bold text-slate-700 focus:bg-white focus:border-emerald-500 focus:ring-emerald-200">
                                <option value="">Filter Kelas (Tampilkan Semua)</option>
                                @foreach($classes as $c)
                                    <option value="{{ $c->id }}">Kelas {{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Daftar Baris Siswa (Cart Table) -->
                <div class="space-y-3">
                    <template x-if="cart.length === 0">
                        <div class="text-center py-12 border-2 border-dashed border-slate-200 rounded-3xl bg-slate-50/50">
                            <div class="w-14 h-14 mx-auto rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            </div>
                            <h4 class="text-sm font-black text-slate-700">Keranjang Reward Masih Kosong</h4>
                            <p class="text-xs font-semibold text-slate-400 mt-1 max-w-sm mx-auto">
                                Gunakan kolom pencarian autocomplete di atas untuk menambahkan satu atau lebih siswa ke dalam daftar baris reward.
                            </p>
                        </div>
                    </template>

                    <template x-if="cart.length > 0">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse text-sm">
                                <thead>
                                    <tr class="border-b border-slate-200 text-slate-400 text-xs uppercase font-extrabold">
                                        <th class="py-3 px-3 w-12 text-center">No</th>
                                        <th class="py-3 px-3 min-w-[220px]">Siswa Penerima</th>
                                        <th class="py-3 px-3 w-36">Poin Tambahan</th>
                                        <th class="py-3 px-3 min-w-[240px]">Catatan / Keterangan Spesifik</th>
                                        <th class="py-3 px-3 w-16 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <template x-for="(item, index) in cart" :key="item.id">
                                        <tr class="hover:bg-slate-50/80 transition">
                                            <td class="py-3 px-3 text-center font-black text-slate-400" x-text="index + 1"></td>
                                            <td class="py-3 px-3">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-800 font-black text-xs flex items-center justify-center shrink-0" x-text="item.student.full_name.charAt(0)"></div>
                                                    <div>
                                                        <span class="font-black text-slate-800 block" x-text="item.student.full_name"></span>
                                                        <span class="text-xs text-slate-400">
                                                            NIS: <span x-text="item.student.nis || '-'"></span> • Kelas: <span class="font-bold text-slate-600" x-text="item.student.class_room ? item.student.class_room.name : '-'"></span>
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-3 px-3">
                                                <div class="relative">
                                                    <input type="number" min="1" x-model.number="item.point" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-1.5 text-xs font-black text-emerald-700 focus:border-emerald-500 focus:ring-emerald-200">
                                                    <span class="absolute right-3 top-2 text-[10px] font-bold text-slate-400">Pts</span>
                                                </div>
                                            </td>
                                            <td class="py-3 px-3">
                                                <input type="text" x-model="item.notes" placeholder="Catatan reward untuk siswa ini..." class="w-full bg-white border border-slate-200 rounded-xl px-3 py-1.5 text-xs font-semibold text-slate-800 focus:border-emerald-500 focus:ring-emerald-200">
                                            </td>
                                            <td class="py-3 px-3 text-right">
                                                <button type="button" @click="removeFromCart(index)" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Hapus dari keranjang">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </template>
                </div>

                <!-- Hidden inputs container for form sync -->
                <div id="hidden-inputs-container"></div>

                <!-- Footer Action Buttons -->
                <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row justify-between items-center gap-4">
                    <div class="text-xs font-semibold text-slate-500">
                        * Poin reward akan otomatis dikreditkan dan menambahkan saldo poin siswa tanpa batas atas (>100 poin).
                    </div>
                    <div class="flex items-center gap-3 w-full sm:w-auto">
                        <a href="{{ route('student-rewards.index') }}" class="w-1/2 sm:w-auto px-5 py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold text-center transition">
                            Batal
                        </a>
                        <button type="submit" :disabled="cart.length === 0 || !selectedCategoryId" class="w-1/2 sm:w-auto px-6 py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-700 disabled:opacity-40 disabled:cursor-not-allowed text-white text-xs font-black shadow-lg shadow-emerald-600/25 transition active:scale-95 flex items-center justify-center gap-2">
                            <span>Simpan</span>
                            <span x-text="cart.length > 0 ? cart.length + ' Reward Siswa' : 'Reward'"></span>
                            <span>&rarr;</span>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('studentRewardCart', () => ({
                selectedCategoryId: '{{ old('reward_category_id', $categories->first()?->id ?? '') }}',
                date: '{{ old('date', date('Y-m-d')) }}',
                defaultPoint: {{ $categories->first()?->point_value ?? 10 }},
                globalNotes: '{{ old('notes', '') }}',
                students: @json($students),
                searchQuery: '',
                searchFocused: false,
                selectedClassFilter: '',
                cart: [],

                init() {
                    this.onCategoryChange();
                },

                onCategoryChange() {
                    const sel = document.querySelector('select[name="reward_category_id"]');
                    if (sel && sel.selectedOptions.length > 0) {
                        const opt = sel.selectedOptions[0];
                        const pts = parseInt(opt.getAttribute('data-points')) || 10;
                        const name = opt.getAttribute('data-name') || '';
                        this.defaultPoint = pts;
                        if (!this.globalNotes) {
                            this.globalNotes = name;
                        }
                        this.updateAllCartPoints();
                    }
                },

                updateAllCartPoints() {
                    this.cart.forEach(item => {
                        item.point = this.defaultPoint;
                        if (!item.notes && this.globalNotes) {
                            item.notes = this.globalNotes;
                        }
                    });
                },

                get filteredStudents() {
                    const q = this.searchQuery.trim().toLowerCase();
                    return this.students.filter(s => {
                        const matchesClass = !this.selectedClassFilter || s.class_id === this.selectedClassFilter;
                        if (!matchesClass) return false;
                        if (!q) return true;
                        return s.full_name.toLowerCase().includes(q) ||
                            (s.nis && s.nis.toLowerCase().includes(q)) ||
                            (s.class_room && s.class_room.name.toLowerCase().includes(q));
                    }).slice(0, 40);
                },

                addStudent(st) {
                    if (this.cart.find(i => i.student.id === st.id)) {
                        alert('Siswa ' + st.full_name + ' sudah ada di dalam keranjang.');
                        this.searchQuery = '';
                        this.searchFocused = false;
                        return;
                    }

                    this.cart.push({
                        id: Date.now() + Math.random().toString(36).substr(2, 6),
                        student: st,
                        point: this.defaultPoint,
                        notes: this.globalNotes || ''
                    });

                    this.searchQuery = '';
                    this.searchFocused = false;
                },

                removeFromCart(index) {
                    this.cart.splice(index, 1);
                },

                get totalPoints() {
                    return this.cart.reduce((sum, item) => sum + (parseInt(item.point) || 0), 0);
                },

                syncForm() {
                    const container = document.getElementById('hidden-inputs-container');
                    container.innerHTML = '';

                    this.cart.forEach((item, i) => {
                        const sInput = document.createElement('input');
                        sInput.type = 'hidden';
                        sInput.name = `rewards[${i}][student_id]`;
                        sInput.value = item.student.id;
                        container.appendChild(sInput);

                        const pInput = document.createElement('input');
                        pInput.type = 'hidden';
                        pInput.name = `rewards[${i}][point]`;
                        pInput.value = item.point;
                        container.appendChild(pInput);

                        const nInput = document.createElement('input');
                        nInput.type = 'hidden';
                        nInput.name = `rewards[${i}][notes]`;
                        nInput.value = item.notes || this.globalNotes || '';
                        container.appendChild(nInput);
                    });

                    return true;
                }
            }));
        });
    </script>
</x-app-layout>

