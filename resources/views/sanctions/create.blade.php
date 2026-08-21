<x-app-layout>
    <div class="p-5 pt-4">
        <!-- Header -->
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('sanctions.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Tambah Pembinaan</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">Pembinaan Disiplin Baru</p>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden mb-24">
            <div class="p-6">
                <form action="{{ route('sanctions.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Siswa <span class="text-red-500">*</span></label>
                        <select name="student_id" class="select2-enable w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all @error('student_id') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror" required>
                            <option value="">Pilih Siswa</option>
                            @php
                                $allStudents = \App\Models\Student::orderBy('full_name')->get();
                            @endphp
                            @foreach ($allStudents as $student)
                                <option value="{{ $student->id }}" {{ old('student_id', $student_id) == $student->id ? 'selected' : '' }}>{{ $student->full_name }}</option>
                            @endforeach
                        </select>
                        @error('student_id')
                            <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Pelanggaran (Opsional)</label>
                        <select name="violation_id" class="select2-enable w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all @error('violation_id') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">
                            <option value="">Pilih Pelanggaran</option>
                            @php
                                $allViolations = \App\Models\Violation::with('student', 'category')->latest()->get();
                            @endphp
                            @foreach ($allViolations as $v)
                                <option value="{{ $v->id }}" {{ old('violation_id', $violation_id) == $v->id ? 'selected' : '' }}>{{ $v->student->full_name ?? '-' }} - {{ $v->category->name ?? '-' }} ({{ \Carbon\Carbon::parse($v->date)->format('d M Y') }})</option>
                            @endforeach
                        </select>
                        @error('violation_id')
                            <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Tipe Pembinaan <span class="text-red-500">*</span></label>
                        <div class="grid grid-cols-1 sm:grid-cols-5 gap-2">
                            <label class="cursor-pointer">
                                <input type="radio" name="sanction_type" value="teguran_lisan" {{ old('sanction_type') === 'teguran_lisan' ? 'checked' : '' }} class="peer hidden" required>
                                <div class="text-center px-2 py-3 rounded-xl border-2 border-gray-100 peer-checked:border-blue-500 peer-checked:bg-blue-50 transition-all hover:border-gray-200">
                                    <span class="text-[10px] font-black text-gray-700 peer-checked:text-blue-700">Teguran Lisan</span>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="sanction_type" value="teguran_tertulis" {{ old('sanction_type') === 'teguran_tertulis' ? 'checked' : '' }} class="peer hidden">
                                <div class="text-center px-2 py-3 rounded-xl border-2 border-gray-100 peer-checked:border-amber-500 peer-checked:bg-amber-50 transition-all hover:border-gray-200">
                                    <span class="text-[10px] font-black text-gray-700 peer-checked:text-amber-700">Teguran Tertulis</span>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="sanction_type" value="panggilan_ortu" {{ old('sanction_type') === 'panggilan_ortu' ? 'checked' : '' }} class="peer hidden">
                                <div class="text-center px-2 py-3 rounded-xl border-2 border-gray-100 peer-checked:border-orange-500 peer-checked:bg-orange-50 transition-all hover:border-gray-200">
                                    <span class="text-[10px] font-black text-gray-700 peer-checked:text-orange-700">Panggilan Ortu</span>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="sanction_type" value="skorsing" {{ old('sanction_type') === 'skorsing' ? 'checked' : '' }} class="peer hidden">
                                <div class="text-center px-2 py-3 rounded-xl border-2 border-gray-100 peer-checked:border-red-500 peer-checked:bg-red-50 transition-all hover:border-gray-200">
                                    <span class="text-[10px] font-black text-gray-700 peer-checked:text-red-700">Skorsing</span>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="sanction_type" value="dikeluarkan" {{ old('sanction_type') === 'dikeluarkan' ? 'checked' : '' }} class="peer hidden">
                                <div class="text-center px-2 py-3 rounded-xl border-2 border-gray-100 peer-checked:border-red-700 peer-checked:bg-red-100 transition-all hover:border-gray-200">
                                    <span class="text-[10px] font-black text-gray-700 peer-checked:text-red-800">Dikeluarkan</span>
                                </div>
                            </label>
                        </div>
                        @error('sanction_type')
                            <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Tanggal Pembinaan <span class="text-red-500">*</span></label>
                            <input type="date" name="sanction_date" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all @error('sanction_date') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror" value="{{ old('sanction_date', date('Y-m-d')) }}" required>
                            @error('sanction_date')
                                <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Status <span class="text-red-500">*</span></label>
                            <select name="status" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all @error('status') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror" required>
                                <option value="diproses" {{ old('status') === 'diproses' ? 'selected' : '' }}>Diproses</option>
                                <option value="selesai" {{ old('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                            @error('status')
                                <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Catatan (Opsional)</label>
                        <textarea name="notes" rows="3" placeholder="Tambahkan catatan pembinaan..." class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all resize-none @error('notes') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">{{ old('notes') }}</textarea>
                        @error('notes')
                            <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-4 flex flex-col gap-3">
                        <button type="submit" class="w-full bg-purple-600 text-white rounded-2xl py-4 text-sm font-black shadow-lg shadow-purple-500/30 hover:bg-purple-700 transition-colors">
                            Simpan Pembinaan
                        </button>
                        <a href="{{ route('sanctions.index') }}" class="w-full bg-gray-100 text-gray-700 text-center rounded-2xl py-4 text-sm font-black hover:bg-gray-200 transition-colors">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
