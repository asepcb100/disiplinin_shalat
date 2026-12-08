<x-app-layout>
    <div class="p-5 pt-4 w-full">

        <!-- Header (Gaya Data Siswa) -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <a href="{{ route('scholarships.index') }}"
                    class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-500 hover:text-orange-600 transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div>
                    <h2 class="text-xl font-black text-gray-900 tracking-tight">Detail Catatan Beasiswa</h2>
                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">
                        {{ $scholarship->student?->full_name }} &bull; {{ $scholarship->scholarship?->name }}
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('scholarships.edit', $scholarship->id) }}"
                    class="px-4 py-2.5 bg-orange-500 hover:bg-orange-600 text-white rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-lg shadow-orange-500/25">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    <span>Edit Catatan</span>
                </a>
                <form method="POST" action="{{ route('scholarships.destroy', $scholarship->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus catatan beasiswa ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3.5 py-2.5 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 border border-rose-100">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        <span>Hapus</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Detail Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 w-full">
            
            <!-- Kolom Kiri: Profil Siswa Penerima -->
            <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm flex flex-col items-center text-center">
                @if($scholarship->student?->photo_path && file_exists(public_path('storage/' . $scholarship->student->photo_path)))
                    <img src="{{ asset('storage/' . $scholarship->student->photo_path) }}" alt="{{ $scholarship->student?->full_name }}" class="w-24 h-32 object-cover rounded-2xl shadow-sm border border-gray-100 mb-4">
                @else
                    <div class="w-24 h-24 rounded-2xl bg-orange-50 text-orange-400 flex items-center justify-center font-black text-2xl mb-4 border border-orange-100">
                        {{ strtoupper(substr($scholarship->student?->full_name ?? 'S', 0, 2)) }}
                    </div>
                @endif

                <h3 class="text-base font-black text-gray-900 leading-tight">
                    {{ $scholarship->student?->full_name }}
                </h3>
                <p class="text-xs font-bold text-gray-400 mt-1">
                    NIS: {{ $scholarship->student?->nis ?? '-' }} &bull; NISN: {{ $scholarship->student?->nisn ?? '-' }}
                </p>

                <div class="mt-3 flex items-center gap-2">
                    <span class="px-3 py-1 rounded-xl text-xs font-black uppercase tracking-wider bg-orange-50 text-orange-600 border border-orange-100">
                        Kelas {{ $scholarship->student?->classRoom?->name ?? 'Tanpa Kelas' }}
                    </span>
                    <span class="px-3 py-1 rounded-xl text-xs font-bold bg-gray-100 text-gray-600">
                        {{ $scholarship->student?->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}
                    </span>
                </div>

                <div class="mt-6 w-full pt-6 border-t border-gray-100 text-left space-y-3">
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-gray-400 font-bold">Tahun Pelajaran:</span>
                        <span class="font-extrabold text-gray-800">{{ $scholarship->academicYear?->year_label }}</span>
                    </div>
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-gray-400 font-bold">Dicatat Oleh:</span>
                        <span class="font-extrabold text-gray-800">{{ $scholarship->recorder?->name ?? 'Sistem' }}</span>
                    </div>
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-gray-400 font-bold">Tanggal Catat:</span>
                        <span class="font-extrabold text-gray-800">{{ $scholarship->created_at?->translatedFormat('d F Y, H:i') }}</span>
                    </div>
                </div>

                @if($scholarship->student_id)
                    <div class="mt-6 w-full">
                        <a href="{{ route('students.show', $scholarship->student_id) }}" class="block w-full py-2.5 bg-gray-50 hover:bg-gray-100 text-gray-700 rounded-2xl text-xs font-black transition-colors text-center">
                            Buka Profil Siswa Lengkap &rarr;
                        </a>
                    </div>
                @endif
            </div>

            <!-- Kolom Tengah & Kanan: Detail Bantuan & Berkas -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Rincian Beasiswa -->
                <div class="bg-white rounded-3xl p-6 sm:p-7 border border-gray-100 shadow-sm">
                    <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider mb-5 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-orange-500"></span>
                        Informasi Bantuan Beasiswa
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="p-4 rounded-2xl bg-gray-50 border border-gray-100">
                            <span class="block text-[10px] font-black text-gray-400 uppercase tracking-wider">Program Beasiswa</span>
                            <span class="text-sm font-black text-gray-900 mt-1 block">{{ $scholarship->scholarship?->name ?? '-' }}</span>
                            <span class="text-xs font-bold text-gray-500 mt-0.5 block">Sumber: {{ $scholarship->scholarship?->source ?? '-' }}</span>
                        </div>

                        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-100">
                            <span class="block text-[10px] font-black text-emerald-700 uppercase tracking-wider">Nominal Bantuan</span>
                            <span class="text-lg font-black font-mono text-emerald-800 mt-1 block">Rp {{ number_format($scholarship->amount, 0, ',', '.') }}</span>
                            <span class="text-xs font-bold text-emerald-600 mt-0.5 block">Tersalurkan Langsung</span>
                        </div>

                        <div class="p-4 rounded-2xl bg-gray-50 border border-gray-100">
                            <span class="block text-[10px] font-black text-gray-400 uppercase tracking-wider">Bentuk Penyaluran</span>
                            <span class="text-xs font-black uppercase text-gray-800 mt-1 block">
                                {{ ucfirst(str_replace('_', ' ', $scholarship->assistance_type)) }}
                            </span>
                        </div>

                        <div class="p-4 rounded-2xl bg-gray-50 border border-gray-100">
                            <span class="block text-[10px] font-black text-gray-400 uppercase tracking-wider">Tanggal Diterima</span>
                            <span class="text-xs font-black text-gray-800 mt-1 block">
                                {{ \Carbon\Carbon::parse($scholarship->received_date)->translatedFormat('d F Y') }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-5 p-4 rounded-2xl bg-gray-50 border border-gray-100">
                        <span class="block text-[10px] font-black text-gray-400 uppercase tracking-wider">Nomor Referensi / SK / KIP</span>
                        <span class="text-xs font-mono font-bold text-gray-800 mt-1 block">
                            {{ $scholarship->reference_number ?: '-' }}
                        </span>
                    </div>

                    @if($scholarship->notes)
                        <div class="mt-5">
                            <span class="block text-[10px] font-black text-gray-400 uppercase tracking-wider mb-1.5">Catatan / Keterangan</span>
                            <div class="p-4 rounded-2xl bg-amber-50/50 border border-amber-100 text-xs font-medium text-gray-700 leading-relaxed whitespace-pre-line">
                                {{ $scholarship->notes }}
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Berkas / Bukti Penyaluran -->
                <div class="bg-white rounded-3xl p-6 sm:p-7 border border-gray-100 shadow-sm">
                    <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider mb-4 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-purple-500"></span>
                        Bukti Berkas / Penyaluran
                    </h3>

                    @if($scholarship->proof_file_path)
                        @php
                            $ext = strtolower(pathinfo($scholarship->proof_file_path, PATHINFO_EXTENSION));
                        @endphp

                        @if(in_array($ext, ['jpg', 'jpeg', 'png', 'webp']))
                            <div class="rounded-2xl overflow-hidden border border-gray-200 bg-gray-50 p-2 max-w-xl">
                                <img src="{{ asset('storage/' . $scholarship->proof_file_path) }}" alt="Bukti Beasiswa" class="w-full h-auto max-h-96 object-contain rounded-xl">
                            </div>
                        @else
                            <div class="p-4 rounded-2xl bg-gray-50 border border-gray-100 flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-black">
                                        PDF
                                    </div>
                                    <div>
                                        <p class="text-xs font-black text-gray-900">Dokumen Bukti Beasiswa</p>
                                        <p class="text-[10px] font-bold text-gray-400 uppercase">{{ $ext }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="mt-4">
                            <a href="{{ asset('storage/' . $scholarship->proof_file_path) }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2.5 bg-gray-900 hover:bg-gray-800 text-white rounded-2xl text-xs font-black transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                <span>Buka / Unduh Berkas Lampiran</span>
                            </a>
                        </div>
                    @else
                        <div class="p-6 rounded-2xl bg-gray-50 border border-dashed border-gray-200 text-center text-xs font-bold text-gray-400">
                            Tidak ada berkas bukti yang dilampirkan pada catatan ini.
                        </div>
                    @endif
                </div>
            </div>

        </div>

    </div>
</x-app-layout>

