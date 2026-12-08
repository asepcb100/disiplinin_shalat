<x-app-layout>
    <div class="p-5 pt-4">

        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('academic-years.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div class="min-w-0">
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Salin Struktur Semester</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">Tujuan: {{ $period->name }}</p>
            </div>
        </div>

        <div class="mb-6 bg-blue-50 border border-blue-100 rounded-2xl p-4 flex items-start gap-3">
            <svg class="w-5 h-5 text-blue-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <p class="text-[11px] font-bold text-blue-800 leading-relaxed">
                Yang disalin: kelas, jadwal pelajaran, jam pelajaran per kelas, dan beban mengajar.
                Data master (guru, siswa, mapel, ruang, jam belajar) tidak disalin karena milik sekolah.
                Kartu siswa dan riwayat kehadiran tetap milik semester lama.
            </p>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden mb-8">
            <div class="p-5">
                <form action="{{ route('academic-years.clone.store', $period) }}" method="POST">
                    @csrf

                    <h3 class="text-[13px] font-black text-gray-900 mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Semester Sumber
                    </h3>

                    <div class="space-y-3 mb-6">
                        <div>
                            <label for="source_period_id" class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Salin Dari <span class="text-red-500">*</span></label>
                            <select name="source_period_id" id="source_period_id" class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all" required>
                                <option value="">-- Pilih Semester Sumber --</option>
                                @foreach($sourcePeriods as $sourcePeriod)
                                    <option value="{{ $sourcePeriod->id }}" @selected(old('source_period_id') === $sourcePeriod->id)>
                                        {{ $sourcePeriod->name }} ({{ $sourcePeriod->class_rooms_count }} kelas)
                                    </option>
                                @endforeach
                            </select>
                            @error('source_period_id') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror

                            @if($sourcePeriods->isEmpty())
                                <p class="text-[11px] font-bold text-amber-600 mt-2">Belum ada semester lain sebagai sumber.</p>
                            @endif
                        </div>

                        <p class="text-[11px] font-bold text-gray-500 leading-relaxed">
                            Semester {{ $period->semester }} {{ $period->academicYear->year_label }} akan menerima salinan kelas, jadwal, jam pelajaran, dan beban mengajar.
                            Semester lain tidak ikut terpengaruh.
                        </p>
                    </div>

                    <h3 class="text-[13px] font-black text-gray-900 mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Siswa
                    </h3>

                    <div class="space-y-3 mb-8">
                        <label class="flex items-start gap-3 p-4 bg-gray-50 rounded-xl cursor-pointer hover:bg-purple-50 border border-transparent transition-colors">
                            <input type="checkbox" name="move_students" value="1" @checked(old('move_students')) class="w-5 h-5 mt-0.5 text-purple-600 bg-white border-gray-300 rounded focus:ring-purple-500 focus:ring-2">
                            <div>
                                <span class="block text-sm font-black text-gray-900">Pindahkan Siswa ke Semester Baru</span>
                                <span class="block text-[11px] font-bold text-gray-500 mt-0.5 leading-relaxed">Opsional. Siswa hanya bisa terdaftar di satu kelas, jadi memindahkan berarti meninggalkan kelas semester lama. Riwayat kehadiran lama tetap aman karena setiap data absensi menyimpan semester dan tahun pelajarannya sendiri.</span>
                            </div>
                        </label>
                    </div>

                    <div class="pt-4 flex flex-col gap-3">
                        <button type="submit" @disabled($sourcePeriods->isEmpty()) class="w-full bg-blue-600 text-white rounded-2xl py-4 text-sm font-black shadow-lg shadow-blue-500/30 hover:bg-blue-700 transition-colors disabled:bg-gray-300 disabled:shadow-none disabled:cursor-not-allowed">
                            Salin Struktur
                        </button>
                        <a href="{{ route('academic-years.index') }}" class="w-full bg-gray-100 text-gray-700 text-center rounded-2xl py-4 text-sm font-black hover:bg-gray-200 transition-colors">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
