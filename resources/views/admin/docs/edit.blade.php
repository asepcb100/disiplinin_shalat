<x-app-layout>
    <div class="p-5 pt-4 w-full">

        <!-- Header (Gaya Data Siswa) -->
        <div class="flex items-center gap-3 mb-6">
            <a href="{{ route('admin.docs.index') }}"
                class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-500 hover:text-orange-600 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Edit Panduan Fitur</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">
                    {{ $article->title }} &bull; /docs/{{ $article->slug }}
                </p>
            </div>
        </div>

        @if($errors->any())
            <div class="bg-red-50 text-red-800 p-4 rounded-2xl mb-6 text-xs font-bold space-y-1 shadow-sm">
                <div class="font-black flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span>Terjadi kesalahan input data:</span>
                </div>
                <ul class="list-disc pl-5 font-medium">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-sm" x-data="{
            insertMarkdown(before, after = '') {
                const textarea = document.getElementById('content-editor');
                if (!textarea) return;
                const start = textarea.selectionStart;
                const end = textarea.selectionEnd;
                const selected = textarea.value.substring(start, end);
                const replacement = before + (selected || 'teks') + after;
                textarea.value = textarea.value.substring(0, start) + replacement + textarea.value.substring(end);
                textarea.focus();
                textarea.selectionStart = start + before.length;
                textarea.selectionEnd = start + replacement.length - after.length;
            },
            newScreenshots: []
        }">
            <form method="POST" action="{{ route('admin.docs.update', $article->id) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <!-- Kategori -->
                    <div>
                        <label class="block text-xs font-black text-gray-700 uppercase tracking-wider mb-1.5">
                            Kategori Panduan <span class="text-rose-500">*</span>
                        </label>
                        <select name="category_id" required class="w-full text-xs font-bold bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-gray-800 focus:bg-white focus:ring-1 focus:ring-orange-300">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $article->category_id) === $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Judul Panduan -->
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-black text-gray-700 uppercase tracking-wider mb-1.5">
                            Judul Panduan / Fitur <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="title" value="{{ old('title', $article->title) }}" required class="w-full text-xs font-bold bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-gray-800 focus:bg-white focus:ring-1 focus:ring-orange-300">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <!-- Slug URL -->
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-black text-gray-700 uppercase tracking-wider mb-1.5">
                            Slug URL <span class="text-gray-400 font-normal">(/docs/slug)</span> <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="slug" value="{{ old('slug', $article->slug) }}" required class="w-full text-xs font-mono font-bold bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-gray-800 focus:bg-white focus:ring-1 focus:ring-orange-300">
                    </div>

                    <!-- Badge Opsional -->
                    <div>
                        <label class="block text-xs font-black text-gray-700 uppercase tracking-wider mb-1.5">
                            Badge Khusus (Opsional)
                        </label>
                        <input type="text" name="badge" value="{{ old('badge', $article->badge) }}" placeholder="Contoh: Baru, Update, v2.1" class="w-full text-xs font-bold bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-gray-800 focus:bg-white focus:ring-1 focus:ring-orange-300">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <!-- Target Peran -->
                    <div>
                        <label class="block text-xs font-black text-gray-700 uppercase tracking-wider mb-1.5">
                            Target Pengguna
                        </label>
                        <select name="target_role" class="w-full text-xs font-bold bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-gray-800 focus:bg-white focus:ring-1 focus:ring-orange-300">
                            @foreach($roles as $key => $lbl)
                                <option value="{{ $key }}" {{ old('target_role', $article->target_role) === $key ? 'selected' : '' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Urutan Tampil -->
                    <div>
                        <label class="block text-xs font-black text-gray-700 uppercase tracking-wider mb-1.5">
                            Urutan Menu (Angka)
                        </label>
                        <input type="number" name="order" value="{{ old('order', $article->order) }}" min="0" class="w-full text-xs font-bold bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-gray-800 focus:bg-white focus:ring-1 focus:ring-orange-300">
                    </div>

                    <!-- Status Tayang -->
                    <div class="flex items-center pt-6">
                        <label class="inline-flex items-center cursor-pointer gap-2.5">
                            <input type="checkbox" name="is_published" value="1" {{ old('is_published', $article->is_published) ? 'checked' : '' }} class="w-4 h-4 text-orange-600 bg-gray-100 border-gray-300 rounded focus:ring-orange-500">
                            <span class="text-xs font-bold text-gray-700">Publikasikan (Langsung Tayang di /docs)</span>
                        </label>
                    </div>
                </div>

                <!-- Ringkasan / Summary -->
                <div>
                    <label class="block text-xs font-black text-gray-700 uppercase tracking-wider mb-1.5">
                        Ringkasan Singkat Fitur <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="summary" rows="2" required class="w-full text-xs font-medium bg-gray-50 border border-gray-200 rounded-2xl p-4 text-gray-800 focus:bg-white focus:ring-1 focus:ring-orange-300">{{ old('summary', $article->summary) }}</textarea>
                </div>

                <!-- Featured Screenshot / Cover Hero -->
                <div class="p-4 rounded-2xl bg-gray-50 border border-gray-200/80">
                    <label class="block text-xs font-black text-gray-700 uppercase tracking-wider mb-1">
                        Screenshot Utama / Cover Hero
                    </label>
                    
                    @if($article->featured_image)
                        <div class="mb-3 flex items-center gap-4">
                            <img src="{{ asset('storage/' . $article->featured_image) }}" alt="Cover" class="w-24 h-16 object-cover rounded-xl border border-gray-200 shadow-xs">
                            <div>
                                <span class="text-[10px] font-bold text-gray-400 block">Screenshot aktif saat ini.</span>
                                <span class="text-[10px] text-gray-400">Pilih berkas baru di bawah jika ingin mengganti.</span>
                            </div>
                        </div>
                    @endif

                    <input type="file" name="featured_image" accept="image/*" class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-orange-500 file:text-white hover:file:bg-orange-600">
                </div>

                <!-- Konten Markdown -->
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                        <label class="block text-xs font-black text-gray-700 uppercase tracking-wider">
                            Isi Panduan Lengkap (Format Markdown) <span class="text-rose-500">*</span>
                        </label>
                        <!-- Markdown Toolbar Helpers -->
                        <div class="flex items-center gap-1">
                            <button type="button" @click="insertMarkdown('## ', '\n')" class="px-2 py-1 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 text-[10px] font-black" title="Heading 2">H2</button>
                            <button type="button" @click="insertMarkdown('### ', '\n')" class="px-2 py-1 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 text-[10px] font-black" title="Heading 3">H3</button>
                            <button type="button" @click="insertMarkdown('**', '**')" class="px-2 py-1 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 text-[10px] font-black" title="Tebal">B</button>
                            <button type="button" @click="insertMarkdown('*', '*')" class="px-2 py-1 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 text-[10px] font-black" title="Miring">I</button>
                            <button type="button" @click="insertMarkdown('- ', '\n')" class="px-2 py-1 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 text-[10px] font-black" title="Bullet List">&bull; List</button>
                            <button type="button" @click="insertMarkdown('> **Catatan Penting:**\n> ', '\n')" class="px-2 py-1 rounded-lg bg-teal-50 hover:bg-teal-100 text-teal-700 text-[10px] font-black" title="Quote Callout">Callout</button>
                            <button type="button" @click="insertMarkdown('| Kolom 1 | Kolom 2 |\n| :--- | :--- |\n| Data 1 | Data 2 |\n')" class="px-2 py-1 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 text-[10px] font-black" title="Tabel">Tabel</button>
                        </div>
                    </div>
                    <textarea id="content-editor" name="content" rows="14" required class="w-full text-xs font-mono font-medium bg-gray-50 border border-gray-200 rounded-2xl p-4 text-gray-800 focus:bg-white focus:ring-1 focus:ring-orange-300 leading-relaxed">{{ old('content', $article->content) }}</textarea>
                </div>

                <!-- Existing Screenshots List -->
                @if($article->images->isNotEmpty())
                    <div class="border-t border-gray-100 pt-6">
                        <h3 class="text-xs font-black text-gray-800 uppercase tracking-wider mb-1">Screenshot Langkah Saat Ini ({{ $article->images->count() }})</h3>
                        <p class="text-[11px] font-medium text-gray-400 mb-4">Daftar tangkapan layar panduan visual yang sudah tersimpan.</p>

                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 mb-4">
                            @foreach($article->images as $img)
                                <div class="bg-gray-50 border border-gray-200 rounded-2xl p-3 relative group">
                                    <div class="aspect-video rounded-xl overflow-hidden bg-white border border-gray-200 mb-2">
                                        <img src="{{ asset('storage/' . $img->image_path) }}" alt="Screenshot" class="w-full h-full object-cover">
                                    </div>
                                    <p class="text-[11px] font-bold text-gray-700 line-clamp-1">
                                        {{ $img->caption ?: 'Tanpa keterangan' }}
                                    </p>
                                    
                                    <!-- Delete Screenshot Form Button -->
                                    <button type="submit" form="delete-img-{{ $img->id }}" onclick="return confirm('Hapus screenshot ini?')" class="absolute top-4 right-4 p-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white shadow-sm transition-colors" title="Hapus Gambar Ini">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Tambah Screenshot Baru -->
                <div class="border-t border-gray-100 pt-6">
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <h3 class="text-xs font-black text-gray-800 uppercase tracking-wider">+ Tambah Tangkapan Layar Baru</h3>
                            <p class="text-[11px] font-medium text-gray-400">Tambahkan tangkapan layar tambahan untuk melengkapi panduan.</p>
                        </div>
                        <button type="button" @click="newScreenshots.push({ id: Date.now() })" class="px-3 py-1.5 rounded-xl bg-orange-50 hover:bg-orange-100 text-orange-600 text-xs font-black transition-colors flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                            <span>+ Tambah Baris Screenshot</span>
                        </button>
                    </div>

                    <div class="space-y-3.5">
                        <template x-for="(step, index) in newScreenshots" :key="step.id">
                            <div class="p-4 rounded-2xl bg-gray-50/70 border border-gray-200 flex flex-col sm:flex-row items-start sm:items-center gap-3">
                                <span class="px-2 py-1 rounded-lg bg-orange-100 text-orange-700 text-[10px] font-black shrink-0" x-text="`Baru ${index + 1}`"></span>
                                
                                <div class="flex-1 w-full grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <input type="file" name="screenshots[]" accept="image/*" class="w-full text-xs text-gray-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-[10px] file:font-black file:bg-gray-200 file:text-gray-700 hover:file:bg-gray-300">
                                    <input type="text" name="captions[]" placeholder="Keterangan langkah..." class="w-full text-xs font-bold bg-white border border-gray-200 rounded-xl px-3 py-2 text-gray-700">
                                </div>

                                <button type="button" @click="newScreenshots.splice(index, 1)" class="p-2 text-rose-500 hover:bg-rose-50 rounded-xl transition-colors shrink-0" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100">
                    <a href="{{ route('admin.docs.index') }}" class="px-5 py-2.5 rounded-2xl border border-gray-200 text-xs font-bold text-gray-600 hover:bg-gray-50 transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 rounded-2xl bg-orange-500 hover:bg-orange-600 text-white text-xs font-black shadow-lg shadow-orange-500/25 transition-all">
                        Perbarui Dokumentasi
                    </button>
                </div>
            </form>

            <!-- Hidden Delete Image Forms -->
            @foreach($article->images as $img)
                <form id="delete-img-{{ $img->id }}" method="POST" action="{{ route('admin.docs.destroy-image', $img->id) }}" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
            @endforeach
        </div>

    </div>
</x-app-layout>

