<x-app-layout>
    <div class="p-5 pt-4" x-data="violationCart()">
        <!-- Header -->
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ auth()->user()->hasRole('teacher') ? route('dashboard') : route('violations.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Tambah Pelanggaran (Bulk)</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">Catat banyak pelanggaran sekaligus</p>
            </div>
        </div>

        <form action="{{ route('violations.store') }}" method="POST" enctype="multipart/form-data" @submit="syncForm()">
            @csrf
            
            <!-- Global Config Card -->
            <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden mb-6">
                <div class="p-6">
                    <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-4 border-b border-gray-100 pb-3">Pengaturan Umum</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-2">Kategori Pelanggaran <span class="text-red-500">*</span></label>
                            <select name="violation_category_id" x-model="categoryId" x-ref="categorySelect" id="category-select" class="select2-enable w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-medium text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all @error('violation_category_id') border-red-300 focus:border-red-500 @enderror" required>
                                <option value="">Pilih Kategori (Berlaku untuk semua)</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }} ({{ ucfirst($category->severity) }}) — {{ $category->point_value }} pts</option>
                                @endforeach
                            </select>
                            @error('violation_category_id')
                                <p class="mt-1.5 text-xs font-medium text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-2">Tanggal Kejadian <span class="text-red-500">*</span></label>
                            <input type="date" name="date" x-model="date" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-medium text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all @error('date') border-red-300 focus:border-red-500 @enderror" required>
                            @error('date')
                                <p class="mt-1.5 text-xs font-medium text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cart Section -->
            <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-visible mb-24 relative z-20">
                <div class="p-6">
                    <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-4 border-b border-gray-100 pb-3">Daftar Siswa Pelanggar</h3>
                    
                    <!-- Search & Select Student -->
                    <div class="relative mb-6">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" x-model="searchQuery" @focus="searchFocused = true" @click.outside="searchFocused = false" placeholder="Cari nama atau kelas siswa..." class="w-full pl-11 bg-white border border-gray-200 rounded-2xl py-3.5 text-sm font-medium text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all shadow-sm">
                        
                        <!-- Dropdown Search Results -->
                        <div x-show="searchFocused && searchQuery.length > 0" x-transition style="display: none;" class="absolute z-50 left-0 right-0 mt-2 bg-white border border-gray-100 rounded-2xl shadow-xl max-h-60 overflow-y-auto">
                            <template x-if="filteredStudents.length === 0">
                                <div class="p-4 text-center text-sm font-medium text-gray-400">Siswa tidak ditemukan.</div>
                            </template>
                            <template x-for="student in filteredStudents" :key="student.id">
                                <button type="button" @click="addStudent(student)" class="w-full text-left px-5 py-3 hover:bg-purple-50 border-b border-gray-50 last:border-0 transition-colors flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center shrink-0 font-bold text-xs" x-text="student.full_name.charAt(0)"></div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900" x-text="student.full_name"></p>
                                        <p class="text-[11px] font-medium text-gray-500" x-text="(student.nis || '-') + (student.class_room ? ' • ' + student.class_room.name : '')"></p>
                                    </div>
                                    <svg class="w-5 h-5 text-purple-500 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                </button>
                            </template>
                        </div>
                    </div>

                    <!-- Cart Items -->
                    <div class="space-y-3">
                        <template x-if="cart.length === 0">
                            <div class="text-center py-10 border-2 border-dashed border-gray-100 rounded-3xl">
                                <div class="w-16 h-16 mx-auto rounded-full bg-gray-50 flex items-center justify-center text-gray-300 mb-3">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                </div>
                                <p class="text-sm font-medium text-gray-400">Belum ada siswa yang dipilih.</p>
                                <p class="text-[11px] font-medium text-gray-300 mt-1">Cari dan pilih siswa pada kolom pencarian di atas.</p>
                            </div>
                        </template>

                        <template x-for="(item, index) in cart" :key="item.id">
                            <div class="flex items-start gap-4 p-4 rounded-2xl border border-gray-100 bg-gray-50/50 hover:bg-white hover:shadow-md transition-all group">
                                <div class="w-10 h-10 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center shrink-0 font-black text-sm" x-text="index + 1"></div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-start justify-between gap-2 mb-1">
                                        <div>
                                            <p class="text-sm font-medium text-gray-900 truncate" x-text="item.student.full_name"></p>
                                            <p class="text-[11px] font-medium text-gray-500 mt-0.5" x-text="(item.student.nis || '-') + (item.student.class_room ? ' • ' + item.student.class_room.name : '')"></p>
                                        </div>
                                        <button type="button" @click="removeFromCart(index)" class="text-red-400 hover:text-red-600 p-1 rounded-lg hover:bg-red-50 transition-colors shrink-0">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-x-4 gap-y-2 mt-2">
                                        <button type="button" @click="openModal(index)" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-gray-200 text-xs font-bold text-gray-600 hover:text-purple-600 hover:border-purple-200 transition-colors">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            Ubah Deskripsi &amp; Foto
                                        </button>
                                        
                                        <template x-if="item.description">
                                            <span class="inline-flex items-center gap-1 text-[10px] font-bold text-green-600 bg-green-50 px-2 py-1 rounded-md">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Deskripsi diisi
                                            </span>
                                        </template>
                                        
                                        <template x-if="item.files.length > 0">
                                            <span class="inline-flex items-center gap-1 text-[10px] font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded-md">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg> <span x-text="item.files.length"></span> Foto dilampirkan
                                            </span>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    @error('violations')
                        <p class="mt-3 text-sm font-bold text-red-500 text-center bg-red-50 py-2 rounded-xl">{{ $message }}</p>
                    @enderror

                    <div class="pt-8 flex flex-col gap-3">
                        <div id="hidden-inputs-container"></div>
                        <button type="submit" :disabled="cart.length === 0 || !categoryId" class="w-full bg-purple-600 text-white rounded-2xl py-4 text-sm font-black shadow-lg shadow-purple-500/30 hover:bg-purple-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                            Simpan <span x-text="cart.length"></span> Pelanggaran
                        </button>
                    </div>
                </div>
            </div>
        </form>

        <!-- Modal Input Details -->
        <div x-show="isModalOpen" x-transition.opacity style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div @click="isModalOpen = false" class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"></div>
            
            <div @click.outside="isModalOpen = false" x-show="isModalOpen" x-transition.scale.origin.center class="relative w-full max-w-lg bg-white rounded-[2rem] shadow-2xl p-6">
                <button type="button" @click="isModalOpen = false" class="absolute top-4 right-4 w-10 h-10 rounded-full bg-gray-50 hover:bg-red-50 hover:text-red-500 flex items-center justify-center text-gray-400 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
                
                <h3 class="text-lg font-black text-gray-900 mb-1">Detail Pelanggaran</h3>
                <p class="text-xs font-bold text-gray-500 mb-6" x-text="cart[editingItemIndex]?.student.full_name"></p>
                
                <div class="space-y-5">
                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Deskripsi (Opsional)</label>
                        <textarea x-model="tempDescription" rows="3" placeholder="Tulis catatan spesifik untuk siswa ini..." class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all resize-none"></textarea>
                    </div>

                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Bukti Foto (Opsional)</label>
                        <div @click="$refs.fileInput.click()" class="border-2 border-dashed border-gray-200 rounded-2xl p-6 text-center cursor-pointer hover:border-purple-300 hover:bg-purple-50/30 transition-all">
                            <input type="file" x-ref="fileInput" @change="handleFiles($event)" multiple accept="image/*" class="hidden">
                            <svg class="w-8 h-8 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <p class="text-xs font-bold text-gray-500">Klik untuk memilih foto</p>
                        </div>

                        <!-- Preview Grid -->
                        <div x-show="tempFiles.length > 0" class="flex flex-wrap gap-3 mt-3">
                            <template x-for="(file, index) in tempFiles" :key="index">
                                <div class="relative w-16 h-16 rounded-xl overflow-hidden border border-gray-200 group">
                                    <img :src="file.preview" class="w-full h-full object-cover" alt="Preview">
                                    <button type="button" @click="removeTempFile(index)" class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>
                    
                    <button type="button" @click="saveModal()" class="w-full bg-gray-900 text-white rounded-xl py-3.5 text-sm font-black shadow-md hover:bg-gray-800 transition-colors mt-2">
                        Selesai &amp; Simpan ke Keranjang
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('violationCart', () => ({
                categoryId: '{{ old('violation_category_id') }}',
                date: '{{ old('date', date('Y-m-d')) }}',
                students: @json($students),
                searchQuery: '',
                searchFocused: false,
                cart: [],
                isModalOpen: false,
                editingItemIndex: null,
                
                tempDescription: '',
                tempFiles: [],
                
                init() {
                    this.$nextTick(() => {
                        $('#category-select').on('change', (e) => {
                            this.categoryId = e.target.value;
                        });
                    });
                },

                get filteredStudents() {
                    if (this.searchQuery.trim() === '') return [];
                    const q = this.searchQuery.toLowerCase();
                    return this.students.filter(s => 
                        s.full_name.toLowerCase().includes(q) || 
                        (s.nis && s.nis.toLowerCase().includes(q)) ||
                        (s.nisn && s.nisn.toLowerCase().includes(q)) ||
                        (s.class_room && s.class_room.name.toLowerCase().includes(q))
                    ).slice(0, 50); // Increased limit to 50
                },
                
                addStudent(student) {
                    // Check if already in cart
                    if (this.cart.find(i => i.student.id === student.id)) {
                        this.searchQuery = '';
                        this.searchFocused = false;
                        return; // already added
                    }
                    
                    const index = this.cart.push({
                        id: Date.now() + Math.random().toString(36).substr(2, 9),
                        student: student,
                        description: '',
                        files: []
                    }) - 1;
                    
                    this.searchQuery = '';
                    this.searchFocused = false;
                    this.openModal(index);
                },
                
                openModal(index) {
                    this.editingItemIndex = index;
                    const item = this.cart[index];
                    this.tempDescription = item.description;
                    this.tempFiles = [...item.files];
                    this.isModalOpen = true;
                },
                
                saveModal() {
                    if(this.editingItemIndex !== null) {
                        const item = this.cart[this.editingItemIndex];
                        item.description = this.tempDescription;
                        item.files = [...this.tempFiles];
                    }
                    this.isModalOpen = false;
                },
                
                removeFromCart(index) {
                    this.cart.splice(index, 1);
                },

                handleFiles(event) {
                    const newFiles = Array.from(event.target.files);
                    newFiles.forEach(file => {
                        if (!file.type.startsWith('image/')) return;
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            this.tempFiles.push({ name: file.name, file: file, preview: e.target.result });
                        };
                        reader.readAsDataURL(file);
                    });
                    event.target.value = '';
                },
                
                removeTempFile(index) {
                    this.tempFiles.splice(index, 1);
                },
                
                syncForm() {
                    const container = document.getElementById('hidden-inputs-container');
                    container.innerHTML = '';
                    
                    this.cart.forEach((item, i) => {
                        const sInput = document.createElement('input');
                        sInput.type = 'hidden';
                        sInput.name = `violations[${i}][student_id]`;
                        sInput.value = item.student.id;
                        container.appendChild(sInput);
                        
                        if (item.description) {
                            const dInput = document.createElement('input');
                            dInput.type = 'hidden';
                            dInput.name = `violations[${i}][description]`;
                            dInput.value = item.description;
                            container.appendChild(dInput);
                        }
                        
                        if (item.files.length > 0) {
                            const fInput = document.createElement('input');
                            fInput.type = 'file';
                            fInput.name = `violations[${i}][images][]`;
                            fInput.multiple = true;
                            fInput.style.display = 'none';
                            const dt = new DataTransfer();
                            item.files.forEach(f => dt.items.add(f.file));
                            fInput.files = dt.files;
                            container.appendChild(fInput);
                        }
                    });
                    
                    return true;
                }
            }))
        })
    </script>
</x-app-layout>
