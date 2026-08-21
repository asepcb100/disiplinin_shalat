<x-app-layout>
    <div class="p-5 pt-4 h-full flex flex-col space-y-4">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                @php
                    $backUrl = request('from') === 'dashboard' 
                        ? route('extracurricular-attendances.index') 
                        : route('extracurriculars.show', $extracurricular->id);
                @endphp
                <a href="{{ $backUrl }}" class="w-10 h-10 bg-white rounded-2xl flex items-center justify-center shadow-sm border border-gray-200 text-gray-500 hover:text-emerald-600 hover:border-emerald-200 transition-all shrink-0" title="Kembali">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div>
                    <h2 class="text-xl sm:text-2xl font-black text-gray-900 tracking-tight">Sesi: {{ \Carbon\Carbon::parse($session->date)->translatedFormat('d F Y') }}</h2>
                    <p class="text-[11px] font-bold text-gray-500 mt-0.5 uppercase tracking-wider">{{ $extracurricular->name }} &bull; {{ $session->agenda ?? 'Tanpa Agenda' }}</p>
                </div>
            </div>
            
            <form action="{{ route('extracurriculars.sessions.destroy', [$extracurricular->id, $session->id]) }}" method="POST" id="delete-session-form">
                @csrf
                @method('DELETE')
                <button type="button" onclick="confirmDeleteSession()" class="px-4 py-2.5 bg-red-50 text-red-600 hover:bg-red-500 hover:text-white border border-red-200 hover:border-red-500 text-xs font-black rounded-xl transition-all flex items-center gap-2 shadow-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    Hapus Sesi
                </button>
            </form>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl p-4 flex items-center gap-3 shadow-sm">
                <svg class="w-5 h-5 shrink-0 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                <p class="text-xs sm:text-sm font-bold">{{ session('success') }}</p>
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-2xl p-4 flex items-center gap-3 shadow-sm">
                <svg class="w-5 h-5 shrink-0 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
                <p class="text-xs sm:text-sm font-bold">{{ session('error') }}</p>
            </div>
        @endif
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-2xl p-4 flex flex-col gap-1 shadow-sm">
                @foreach ($errors->all() as $error)
                    <p class="text-xs sm:text-sm font-bold">&bull; {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 flex-1 min-h-0">
            <!-- Left: Attendance Form -->
            <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-gray-100 flex flex-col overflow-hidden h-full">
                <div class="p-5 border-b border-gray-100 flex items-center justify-between bg-gray-50/50 shrink-0">
                    <div>
                        <h3 class="text-base font-black text-gray-900">Isi Presensi Peserta</h3>
                        <p class="text-xs font-bold text-gray-400 mt-0.5">Pilih status kehadiran untuk setiap peserta.</p>
                    </div>
                    <div class="text-xs font-black text-[#0F4C5C] bg-teal-50 px-3 py-1.5 rounded-full border border-teal-100">
                        Total: {{ $extracurricular->students->count() }} Siswa
                    </div>
                </div>

                <div class="flex-1 overflow-auto p-0">
                    <form action="{{ route('extracurriculars.sessions.attendances', [$extracurricular->id, $session->id]) }}" method="POST" id="attendance-form">
                        @csrf
                        <table class="w-full text-left border-collapse">
                            <thead class="sticky top-0 bg-gray-50 z-10 border-b border-gray-100">
                                <tr>
                                    <th class="py-3 px-6 text-[10px] font-black text-gray-400 uppercase tracking-widest">Nama Siswa</th>
                                    <th class="py-3 px-6 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center w-64">Status Kehadiran</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($extracurricular->students as $student)
                                    @php
                                        $currentStatus = isset($attendances[$student->id]) ? $attendances[$student->id]->status : 'hadir';
                                    @endphp
                                    <tr class="hover:bg-gray-50/50 transition-colors">
                                        <td class="py-3.5 px-6">
                                            <div class="text-sm font-bold text-gray-900">{{ $student->full_name }}</div>
                                            <div class="text-[11px] font-bold text-gray-400 mt-0.5">{{ $student->classRoom->name ?? '-' }} &bull; NIS: {{ $student->nis }}</div>
                                        </td>
                                        <td class="py-3.5 px-6">
                                            <div class="flex gap-1.5 justify-center">
                                                <label class="cursor-pointer group">
                                                    <input type="radio" name="attendances[{{ $student->id }}][status]" value="hadir" class="peer sr-only" {{ $currentStatus == 'hadir' ? 'checked' : '' }}>
                                                    <div class="px-3 py-1.5 rounded-xl text-xs font-bold border border-gray-200 text-gray-500 peer-checked:bg-emerald-500 peer-checked:text-white peer-checked:border-emerald-500 hover:bg-gray-50 transition-all">
                                                        Hadir
                                                    </div>
                                                </label>
                                                <label class="cursor-pointer group">
                                                    <input type="radio" name="attendances[{{ $student->id }}][status]" value="sakit" class="peer sr-only" {{ $currentStatus == 'sakit' ? 'checked' : '' }}>
                                                    <div class="px-3 py-1.5 rounded-xl text-xs font-bold border border-gray-200 text-gray-500 peer-checked:bg-blue-500 peer-checked:text-white peer-checked:border-blue-500 hover:bg-gray-50 transition-all">
                                                        Sakit
                                                    </div>
                                                </label>
                                                <label class="cursor-pointer group">
                                                    <input type="radio" name="attendances[{{ $student->id }}][status]" value="izin" class="peer sr-only" {{ $currentStatus == 'izin' ? 'checked' : '' }}>
                                                    <div class="px-3 py-1.5 rounded-xl text-xs font-bold border border-gray-200 text-gray-500 peer-checked:bg-amber-500 peer-checked:text-white peer-checked:border-amber-500 hover:bg-gray-50 transition-all">
                                                        Izin
                                                    </div>
                                                </label>
                                                <label class="cursor-pointer group">
                                                    <input type="radio" name="attendances[{{ $student->id }}][status]" value="alpa" class="peer sr-only" {{ $currentStatus == 'alpa' ? 'checked' : '' }}>
                                                    <div class="px-3 py-1.5 rounded-xl text-xs font-bold border border-gray-200 text-gray-500 peer-checked:bg-red-500 peer-checked:text-white peer-checked:border-red-500 hover:bg-gray-50 transition-all">
                                                        Alpa
                                                    </div>
                                                </label>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="py-12 text-center text-gray-400 font-bold text-xs">
                                            Belum ada peserta terdaftar dalam ekstrakurikuler ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </form>
                </div>

                <div class="p-4 bg-gray-50 border-t border-gray-100 flex justify-end shrink-0">
                    <button type="submit" form="attendance-form" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-black transition-all shadow-md shadow-emerald-500/20">
                        Simpan Presensi
                    </button>
                </div>
            </div>

            <!-- Right: Session Photo Documentation -->
            <div class="lg:col-span-1 bg-white rounded-3xl shadow-sm border border-gray-100 flex flex-col overflow-hidden h-full">
                <div class="p-5 border-b border-gray-100 bg-gray-50/50 shrink-0">
                    <h3 class="text-base font-black text-gray-900">Dokumentasi Foto</h3>
                    <p class="text-xs font-bold text-gray-400 mt-0.5">Unggah foto kegiatan sesi ini.</p>
                </div>

                <!-- Form Upload Foto -->
                <div class="p-5 border-b border-gray-100 shrink-0" x-data="imageUploader()">
                    <form action="{{ route('extracurriculars.sessions.images.store', [$extracurricular->id, $session->id]) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-3">
                        @csrf
                        <div class="w-full">
                            <div @click="$refs.fileInput.click()" class="border-2 border-dashed border-gray-200 hover:border-purple-400 rounded-2xl p-4 text-center cursor-pointer transition-colors bg-gray-50/50 hover:bg-purple-50/30">
                                <svg class="w-8 h-8 text-purple-500 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span class="text-xs font-black text-gray-700 block">Pilih / Drag Foto</span>
                                <span class="text-[10px] text-gray-400 font-bold block mt-0.5">JPG, PNG (Maks 2MB per foto)</span>
                            </div>
                            <input type="file" x-ref="fileInput" @change="handleFiles($event)" multiple accept="image/*" class="hidden">
                        </div>

                        <!-- Preview list sebelum di-upload -->
                        <div x-show="files.length > 0" class="space-y-3">
                            <div class="grid grid-cols-3 gap-2">
                                <template x-for="(file, index) in files" :key="index">
                                    <div class="relative rounded-xl overflow-hidden aspect-square border border-gray-200 group">
                                        <img :src="file.preview" class="w-full h-full object-cover">
                                        <button type="button" @click="removeFile(index)" class="absolute top-1 right-1 w-5 h-5 bg-red-500 text-white rounded-full flex items-center justify-center text-[10px] shadow-sm hover:bg-red-600">
                                            &times;
                                        </button>
                                    </div>
                                </template>
                            </div>
                            <button type="submit" class="w-full py-2.5 bg-purple-600 hover:bg-purple-700 text-white font-black text-xs rounded-xl shadow-md shadow-purple-500/20 transition-all">
                                Upload Semua Foto
                            </button>
                        </div>
                        <input type="file" name="images[]" multiple accept="image/*" class="hidden" x-ref="actualInput">
                    </form>
                </div>

                <!-- Existing Images Grid -->
                <div class="flex-1 overflow-auto p-5">
                    @if($images->count() > 0)
                        <div class="grid grid-cols-2 gap-3">
                            @foreach($images as $image)
                                <div class="relative group rounded-2xl overflow-hidden shadow-xs border border-gray-100 aspect-square">
                                    <img src="{{ asset($image->image_path) }}" alt="Dokumentasi" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-gray-900/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                        <form action="{{ route('extracurriculars.sessions.images.destroy', [$extracurricular->id, $session->id, $image->id]) }}" method="POST" id="delete-image-form-{{ $image->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="confirmDeleteImage('delete-image-form-{{ $image->id }}')" class="w-9 h-9 rounded-full bg-red-500 text-white flex items-center justify-center hover:bg-red-600 transition-all shadow-md" title="Hapus Foto">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="h-full flex flex-col items-center justify-center text-center py-10 opacity-60">
                            <svg class="w-10 h-10 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <p class="text-xs font-bold text-gray-400">Belum ada foto dokumentasi.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function confirmDeleteSession() {
            Swal.fire({
                title: 'Hapus Sesi Pertemuan?',
                text: "Semua data presensi siswa dan foto dokumentasi pada sesi ini akan terhapus secara permanen.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#f3f4f6',
                confirmButtonText: 'Ya, Hapus Sesi',
                cancelButtonText: '<span class="text-gray-700">Batal</span>',
                customClass: {
                    popup: 'rounded-[2.5rem] pb-8 pt-4 w-full m-0 max-w-full sm:max-w-[400px] sm:rounded-3xl sm:pb-6',
                    title: 'text-xl font-black text-gray-900',
                    htmlContainer: 'text-sm font-bold text-gray-500',
                    actions: 'w-full flex-col gap-2 mt-6 px-4',
                    confirmButton: 'w-full rounded-2xl px-6 py-3.5 font-black text-sm shadow-lg shadow-red-500/30 m-0',
                    cancelButton: 'w-full rounded-2xl px-6 py-3.5 font-black text-sm m-0 border border-gray-200'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-session-form').submit();
                }
            });
        }

        function confirmDeleteImage(formId) {
            Swal.fire({
                title: 'Hapus Foto Dokumentasi?',
                text: "Foto yang dihapus tidak dapat dikembalikan.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#f3f4f6',
                confirmButtonText: 'Ya, Hapus Foto',
                cancelButtonText: '<span class="text-gray-700">Batal</span>',
                customClass: {
                    popup: 'rounded-[2.5rem] pb-8 pt-4 w-full m-0 max-w-full sm:max-w-[400px] sm:rounded-3xl sm:pb-6',
                    title: 'text-xl font-black text-gray-900',
                    htmlContainer: 'text-sm font-bold text-gray-500',
                    actions: 'w-full flex-col gap-2 mt-6 px-4',
                    confirmButton: 'w-full rounded-2xl px-6 py-3.5 font-black text-sm shadow-lg shadow-red-500/30 m-0',
                    cancelButton: 'w-full rounded-2xl px-6 py-3.5 font-black text-sm m-0 border border-gray-200'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        }

        document.addEventListener('alpine:init', () => {
            Alpine.data('imageUploader', () => ({
                files: [],
                handleFiles(event) {
                    this.processFiles(event.target.files);
                    event.target.value = '';
                },
                processFiles(fileList) {
                    for (let i = 0; i < fileList.length; i++) {
                        let file = fileList[i];
                        if (!file.type.match('image.*')) continue;
                        
                        let previewUrl = URL.createObjectURL(file);
                        this.files.push({
                            file: file,
                            preview: previewUrl
                        });
                    }
                    this.updateActualInput();
                },
                removeFile(index) {
                    URL.revokeObjectURL(this.files[index].preview);
                    this.files.splice(index, 1);
                    this.updateActualInput();
                },
                clearFiles() {
                    this.files.forEach(f => URL.revokeObjectURL(f.preview));
                    this.files = [];
                    this.updateActualInput();
                },
                updateActualInput() {
                    const dataTransfer = new DataTransfer();
                    this.files.forEach(f => {
                        dataTransfer.items.add(f.file);
                    });
                    this.$refs.actualInput.files = dataTransfer.files;
                }
            }));
        });
    </script>
    @endpush
</x-app-layout>
