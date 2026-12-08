<x-app-layout>
    <div class="p-5 pt-4 w-full">

        <!-- Header (Gaya Data Siswa) -->
        <div class="flex items-center gap-3 mb-6">
            <a href="{{ route('scholarships.index') }}"
                class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-500 hover:text-orange-600 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Catat Beasiswa Siswa Baru</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">
                    Pencatatan Penerima Bantuan &bull; Murni Simpan Data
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
            selectedProgramId: '{{ old('scholarship_id', '') }}',
            programs: {{ Js::from($scholarshipPrograms) }},
            amount: '{{ old('amount', '') }}',
            onProgramChange(id) {
                let prog = this.programs.find(p => p.id === id);
                if (prog && prog.default_amount > 0 && !this.amount) {
                    this.amount = prog.default_amount;
                }
            }
        }">
            <form method="POST" action="{{ route('scholarships.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <!-- Siswa Penerima -->
                    <div>
                        <label class="block text-xs font-black text-gray-700 uppercase tracking-wider mb-1.5">
                            Siswa Penerima <span class="text-rose-500">*</span>
                        </label>
                        <select name="student_id" required class="select2-enable w-full text-xs font-bold bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-gray-800 focus:bg-white focus:ring-1 focus:ring-orange-300">
                            <option value="">-- Cari Nama Siswa / NIS / Kelas --</option>
                            @foreach($students as $st)
                                <option value="{{ $st->id }}" {{ old('student_id') === $st->id ? 'selected' : '' }}>
                                    {{ $st->full_name }} ({{ $st->classRoom?->name ?? 'Tanpa Rombel' }} &bull; NIS: {{ $st->nis ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Program Beasiswa -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="block text-xs font-black text-gray-700 uppercase tracking-wider">
                                Program Beasiswa <span class="text-rose-500">*</span>
                            </label>
                            <a href="{{ route('scholarship-programs.create') }}" class="text-[10px] font-black text-orange-600 hover:text-orange-700">
                                + Tambah Program Baru
                            </a>
                        </div>
                        <select name="scholarship_id" x-model="selectedProgramId" @change="onProgramChange($event.target.value)" required class="w-full text-xs font-bold bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-gray-800 focus:bg-white focus:ring-1 focus:ring-orange-300">
                            <option value="">-- Pilih Program Beasiswa --</option>
                            @foreach($scholarshipPrograms as $p)
                                <option value="{{ $p->id }}" {{ old('scholarship_id') === $p->id ? 'selected' : '' }}>
                                    {{ $p->name }} (Sumber: {{ $p->source }} &bull; {{ ucfirst($p->category) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <!-- Tahun Pelajaran -->
                    <div>
                        <label class="block text-xs font-black text-gray-700 uppercase tracking-wider mb-1.5">
                            Tahun Pelajaran <span class="text-rose-500">*</span>
                        </label>
                        <select name="academic_year_id" required class="w-full text-xs font-bold bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-gray-800 focus:bg-white focus:ring-1 focus:ring-orange-300">
                            @foreach($academicYears as $y)
                                <option value="{{ $y->id }}" {{ old('academic_year_id', $activeYear?->id) === $y->id ? 'selected' : '' }}>
                                    {{ $y->year_label }} {{ $y->is_active ? '(Aktif)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Bentuk Bantuan -->
                    <div>
                        <label class="block text-xs font-black text-gray-700 uppercase tracking-wider mb-1.5">
                            Bentuk Bantuan <span class="text-rose-500">*</span>
                        </label>
                        <select name="assistance_type" required class="w-full text-xs font-bold bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-gray-800 focus:bg-white focus:ring-1 focus:ring-orange-300">
                            @foreach($assistanceTypes as $key => $lbl)
                                <option value="{{ $key }}" {{ old('assistance_type', 'tunai') === $key ? 'selected' : '' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <!-- Nominal Bantuan (Rp) -->
                    <div>
                        <label class="block text-xs font-black text-gray-700 uppercase tracking-wider mb-1.5">
                            Nominal Bantuan (Rp) <span class="text-rose-500">*</span>
                        </label>
                        <input type="number" step="0.01" min="0" name="amount" x-model="amount" required placeholder="Contoh: 1000000" class="w-full text-xs font-black bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-gray-800 font-mono focus:bg-white focus:ring-1 focus:ring-orange-300">
                    </div>

                    <!-- Tanggal Penerimaan -->
                    <div>
                        <label class="block text-xs font-black text-gray-700 uppercase tracking-wider mb-1.5">
                            Tanggal Penerimaan <span class="text-rose-500">*</span>
                        </label>
                        <input type="date" name="received_date" value="{{ old('received_date', date('Y-m-d')) }}" required class="w-full text-xs font-bold bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-gray-800 focus:bg-white focus:ring-1 focus:ring-orange-300">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <!-- No Referensi / SK -->
                    <div>
                        <label class="block text-xs font-black text-gray-700 uppercase tracking-wider mb-1.5">
                            Nomor SK / Rekening / Referensi
                        </label>
                        <input type="text" name="reference_number" value="{{ old('reference_number') }}" placeholder="Contoh: SK-102/SMAM/2026 (Opsional)" class="w-full text-xs font-bold bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-gray-800 font-mono focus:bg-white focus:ring-1 focus:ring-orange-300">
                    </div>

                    <!-- Upload Bukti File -->
                    <div>
                        <label class="block text-xs font-black text-gray-700 uppercase tracking-wider mb-1.5">
                            Upload Bukti / Slip Penyerahan (Opsional)
                        </label>
                        <input type="file" name="proof_file" accept=".jpg,.jpeg,.png,.webp,.pdf" class="w-full text-xs font-medium text-gray-500 file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-orange-50 file:text-orange-600 hover:file:bg-orange-100">
                        <span class="text-[10px] text-gray-400 block mt-1">Maks. 3 MB (JPG, PNG, PDF)</span>
                    </div>
                </div>

                <!-- Catatan Tambahan -->
                <div>
                    <label class="block text-xs font-black text-gray-700 uppercase tracking-wider mb-1.5">
                        Catatan Tambahan (Opsional)
                    </label>
                    <textarea name="notes" rows="3" placeholder="Keterangan penyerahan beasiswa, peruntukan dana, atau catatan penting lainnya..." class="w-full text-xs font-medium bg-gray-50 border border-gray-200 rounded-2xl p-4 text-gray-800 focus:bg-white focus:ring-1 focus:ring-orange-300">{{ old('notes') }}</textarea>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('scholarships.index') }}" class="px-5 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-2xl text-xs font-black transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-3 bg-orange-500 hover:bg-orange-600 text-white rounded-2xl text-xs font-black shadow-lg shadow-orange-500/25 transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Simpan Catatan Beasiswa</span>
                    </button>
                </div>
            </form>
        </div>

    </div>
</x-app-layout>

