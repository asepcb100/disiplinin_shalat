<x-app-layout>
    <div class="p-5 pt-4">

        {{-- ─── PAGE HEADER ─── --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
            <div class="flex items-center gap-3">
                <a href="{{ route('student-cards.index') }}"
                   class="w-9 h-9 bg-white rounded-xl flex items-center justify-center shadow-sm border border-gray-100 text-gray-400 hover:text-indigo-600 hover:border-indigo-200 transition-all shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-base font-black text-gray-900 leading-tight">Detail Kartu Pelajar</h1>
                    <p class="text-[11px] text-gray-400 font-bold uppercase tracking-widest mt-0.5">{{ $studentCard->card_number }}</p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('student-cards.edit', $studentCard->id) }}"
                   class="inline-flex items-center gap-1.5 bg-white border border-gray-200 text-gray-600 px-3 py-2 rounded-xl text-xs font-bold hover:bg-gray-50 hover:border-gray-300 transition-all shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    <span class="hidden sm:inline">Edit</span>
                </a>

                <form action="{{ route('student-cards.destroy', $studentCard->id) }}" method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus kartu ini?');" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 bg-white border border-red-100 text-red-500 px-3 py-2 rounded-xl text-xs font-bold hover:bg-red-50 hover:border-red-200 transition-all shadow-sm">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        <span class="hidden sm:inline">Hapus</span>
                    </button>
                </form>

                <a href="{{ route('student-cards.print', $studentCard->id) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 bg-indigo-600 text-white px-3 py-2 rounded-xl text-xs font-bold hover:bg-indigo-700 transition-all shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    <span class="hidden sm:inline">Cetak</span>
                </a>
            </div>
        </div>

        {{-- ─── SESSION ALERT ─── --}}
        @if(session('success'))
            <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-2xl mb-5 text-xs font-bold">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @php
            $card    = $studentCard;
            $student = $studentCard->student;
            $schoolName = strtoupper($schoolProfile->name ?? 'Nama Sekolah');
            $hasLogo    = $schoolProfile && $schoolProfile->logo_path && file_exists(public_path($schoolProfile->logo_path));
            $hasPhoto   = $student && $student->photo_path && file_exists(public_path('storage/' . $student->photo_path));
            $nis  = $student->nis  ?? '000000';
            $nisn = $student->nisn ?? '-';
        @endphp

        <div class="flex flex-col xl:flex-row gap-5 items-start">

            {{-- ══════════════════════════════════
                 LEFT — Digital Card Preview
            ══════════════════════════════════ --}}
            <div class="w-full xl:w-[400px] shrink-0 space-y-4">

                {{-- Card Preview Panel --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

                    {{-- Panel header --}}
                    <div class="px-5 py-4 border-b border-gray-50 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-black text-gray-800">Kartu Pelajar Digital</p>
                            <p class="text-[10px] text-gray-400 font-semibold mt-0.5">Preview Tampilan Kartu</p>
                        </div>
                        {{-- Status badge --}}
                        @if($card->status === 'aktif')
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                            </span>
                        @elseif($card->status === 'hilang')
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-red-50 text-red-600 border border-red-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Hilang
                            </span>
                        @elseif($card->status === 'rusak')
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-orange-50 text-orange-600 border border-orange-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span> Rusak
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-gray-100 text-gray-500 border border-gray-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span> Tidak Berlaku
                            </span>
                        @endif
                    </div>

                    {{-- The card itself --}}
                    <div class="p-4">
                        <div class="relative rounded-[1.25rem] overflow-hidden bg-gradient-to-br from-[#0a525c] via-[#0b5c66] to-[#063339] text-white min-h-[190px] flex flex-col justify-between shadow-lg p-4">

                            {{-- Watermark --}}
                            @if($hasLogo)
                                <img src="{{ asset($schoolProfile->logo_path) }}" alt="" class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-40 h-40 object-contain opacity-[0.07] pointer-events-none">
                            @else
                                <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 text-white/5 pointer-events-none">
                                    <svg class="w-40 h-40" fill="currentColor" viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zm-7 9.49V17l7 4 7-4v-4.51L12 17 5 12.49z"/></svg>
                                </div>
                            @endif

                            {{-- Top accent --}}
                            <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-orange-400 via-amber-300 to-teal-300"></div>

                            <div class="relative z-10 space-y-3">
                                {{-- Kop --}}
                                <div class="flex items-center justify-between gap-2 border-b border-white/10 pb-2.5">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <div class="w-8 h-8 rounded-lg bg-white flex items-center justify-center shrink-0 shadow-md p-1">
                                            @if($hasLogo)
                                                <img src="{{ asset($schoolProfile->logo_path) }}" alt="Logo" class="w-full h-full object-contain">
                                            @else
                                                <svg class="w-4.5 h-4.5 text-teal-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                                                </svg>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <div class="text-[10px] font-black text-white uppercase tracking-tight truncate" title="{{ $schoolName }}">{{ $schoolName }}</div>
                                            <div class="text-[8px] font-bold text-amber-300 uppercase tracking-widest">KARTU DIGITAL SISWA</div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Content: Photo + Info + QR --}}
                                <div class="flex items-center gap-3">
                                    {{-- Photo --}}
                                    @if($hasPhoto)
                                        <img src="{{ asset('storage/' . $student->photo_path) }}" alt="{{ $student->full_name }}"
                                             class="w-14 h-14 rounded-full object-cover border-2 border-white/30 shadow-lg shrink-0">
                                    @else
                                        <div class="w-14 h-14 rounded-full bg-white/10 border-2 border-white/20 flex items-center justify-center text-white/50 shrink-0">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                        </div>
                                    @endif

                                    {{-- Info --}}
                                    <div class="flex-1 min-w-0">
                                        <p class="text-[10.5px] font-black text-white uppercase truncate mb-1.5" title="{{ $student->full_name }}">{{ $student->full_name }}</p>
                                        <div class="grid grid-cols-[38px_1fr] gap-x-1.5 gap-y-0.5 text-[9.5px]">
                                            <span class="text-white/50 font-semibold">NIS</span>
                                            <span class="text-white font-bold font-mono truncate">{{ $nis }}</span>

                                            <span class="text-white/50 font-semibold">NISN</span>
                                            <span class="text-white font-bold font-mono truncate">{{ $nisn }}</span>

                                            <span class="text-white/50 font-semibold">Kelas</span>
                                            <span class="text-white font-bold truncate">{{ $student->classRoom?->name ?? '-' }}</span>

                                            <span class="text-white/50 font-semibold self-center">RFID</span>
                                            <span class="inline-block px-2 py-0.5 rounded-full bg-teal-400/20 text-teal-200 font-mono text-[8.5px] font-bold border border-teal-300/30 truncate">
                                                {{ $card->rfid_uid ?? 'RFID-' . $nis }}
                                            </span>
                                        </div>
                                    </div>

                                    {{-- QR --}}
                                    <div class="shrink-0 p-1.5 bg-white rounded-xl shadow-lg flex items-center justify-center">
                                        {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(56)->margin(0)->generate($nis) !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Download button --}}
                    <div class="px-4 pb-4">
                        <a href="{{ route('students.print-card', $student->id) }}" target="_blank"
                           class="flex items-center justify-center gap-2 w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2.5 rounded-xl text-xs font-bold transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Download PDF Kartu
                        </a>
                    </div>
                </div>

            </div>{{-- end left --}}

            {{-- ══════════════════════════════════
                 RIGHT — Info & Actions
            ══════════════════════════════════ --}}
            <div class="w-full xl:flex-1 space-y-4">

                {{-- ─ Informasi Kartu ─ --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-gray-50">
                        <p class="text-xs font-black text-gray-800">Informasi Kartu</p>
                    </div>
                    <div class="px-5 py-1 divide-y divide-gray-50">
                        <div class="flex items-center justify-between py-2.5">
                            <span class="text-xs text-gray-400 font-semibold w-28 shrink-0">Status</span>
                            @if($studentCard->status == 'aktif')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-[10px] font-black bg-emerald-50 text-emerald-700 uppercase tracking-widest">Aktif</span>
                            @elseif($studentCard->status == 'hilang')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-[10px] font-black bg-red-50 text-red-700 uppercase tracking-widest">Hilang</span>
                            @elseif($studentCard->status == 'rusak')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-[10px] font-black bg-orange-50 text-orange-700 uppercase tracking-widest">Rusak</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-[10px] font-black bg-gray-100 text-gray-600 uppercase tracking-widest">Tidak Berlaku</span>
                            @endif
                        </div>
                        <div class="flex items-center justify-between py-2.5">
                            <span class="text-xs text-gray-400 font-semibold w-28 shrink-0">No. Kartu</span>
                            <span class="text-xs font-black text-gray-800">{{ $studentCard->card_number }}</span>
                        </div>
                        <div class="flex items-center justify-between py-2.5">
                            <span class="text-xs text-gray-400 font-semibold w-28 shrink-0">RFID UID</span>
                            <span class="text-[10px] font-black text-indigo-700 bg-indigo-50 px-2 py-1 rounded-lg">{{ $studentCard->rfid_uid }}</span>
                        </div>
                        <div class="flex items-center justify-between py-2.5">
                            <span class="text-xs text-gray-400 font-semibold w-28 shrink-0">Diterbitkan</span>
                            <div class="text-right">
                                <span class="text-xs font-bold text-gray-800">{{ $studentCard->issued_date?->format('d M Y') ?? '-' }}</span>
                                @php
                                    $academicYearLabel = $studentCard->academicPeriod?->academicYear?->name
                                        ?? $studentCard->academicYear?->name
                                        ?? $studentCard->academicPeriod?->name;
                                @endphp
                                @if($academicYearLabel)
                                    <span class="text-[10px] text-gray-400 font-medium ml-1">T.A. {{ $academicYearLabel }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="flex items-center justify-between py-2.5">
                            <span class="text-xs font-semibold text-red-400 w-28 shrink-0">Berlaku s/d</span>
                            <span class="text-xs font-black text-red-500">{{ $studentCard->valid_until?->format('d M Y') ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                {{-- ─ Ubah Status ─ --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-gray-50">
                        <p class="text-xs font-black text-gray-800">Ubah Status Kartu</p>
                    </div>
                    <div class="p-5">
                        <form action="{{ route('student-cards.update', $studentCard->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-4">
                                <label class="block text-xs font-bold text-gray-600 mb-1.5">Pilih Status Baru</label>
                                <select name="status"
                                        class="w-full rounded-xl border-gray-200 text-xs font-bold text-gray-700 shadow-sm focus:border-indigo-400 focus:ring-indigo-400"
                                        {{ $studentCard->status != 'aktif' ? 'disabled' : '' }}>
                                    <option value="aktif"         {{ $studentCard->status == 'aktif'         ? 'selected' : '' }}>Aktif</option>
                                    <option value="hilang"        {{ $studentCard->status == 'hilang'        ? 'selected' : '' }}>Lapor Hilang</option>
                                    <option value="rusak"         {{ $studentCard->status == 'rusak'         ? 'selected' : '' }}>Lapor Rusak</option>
                                    <option value="tidak_berlaku" {{ $studentCard->status == 'tidak_berlaku' ? 'selected' : '' }}>Tarik / Tidak Berlaku</option>
                                </select>
                                @if($studentCard->status != 'aktif')
                                    <p class="mt-1.5 text-[10px] font-bold text-red-500">Status tidak bisa diubah — kartu sudah berstatus <span class="uppercase">{{ $studentCard->status }}</span>.</p>
                                    <input type="hidden" name="status" value="{{ $studentCard->status }}">
                                @endif
                            </div>

                            @if($studentCard->status == 'aktif')
                                <div class="flex items-start gap-2.5 bg-amber-50 border border-amber-100 rounded-xl p-3.5 mb-4">
                                    <svg class="w-4 h-4 text-amber-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                    </svg>
                                    <p class="text-[10.5px] font-semibold text-amber-800 leading-relaxed">
                                        Mengubah status menjadi <span class="font-black text-red-600 uppercase">Hilang</span> atau <span class="font-black text-orange-600 uppercase">Rusak</span> akan menonaktifkan kartu ini. Kartu baru harus diterbitkan.
                                    </p>
                                </div>
                                <div class="flex justify-end">
                                    <button type="submit"
                                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-xl text-xs font-black uppercase tracking-wide transition-colors shadow-sm">
                                        Simpan Perubahan
                                    </button>
                                </div>
                            @endif
                        </form>

                        {{-- Terbitkan pengganti --}}
                        @if($studentCard->status != 'aktif' && !$studentCard->replacementCard)
                            <div class="mt-5 pt-5 border-t border-gray-50">
                                <a href="{{ route('student-cards.create') }}?student_id={{ $studentCard->student_id }}"
                                   class="flex items-center justify-center gap-2 w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2.5 rounded-xl text-xs font-black uppercase tracking-wide transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Terbitkan Kartu Pengganti
                                </a>
                            </div>
                        @endif

                        {{-- Kartu pengganti --}}
                        @if($studentCard->replacementCard)
                            <div class="mt-5 pt-5 border-t border-gray-50">
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Digantikan oleh:</p>
                                <a href="{{ route('student-cards.show', $studentCard->replacementCard->id) }}"
                                   class="flex items-center gap-3 p-3 bg-indigo-50 border border-indigo-100 rounded-xl hover:bg-indigo-100 transition-colors group">
                                    <div class="w-9 h-9 bg-white rounded-lg flex items-center justify-center text-indigo-500 shadow-sm shrink-0 group-hover:scale-105 transition-transform">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs font-black text-indigo-700">{{ $studentCard->replacementCard->card_number }}</p>
                                        <p class="text-[10px] font-semibold text-indigo-400 mt-0.5">Diterbitkan: {{ $studentCard->replacementCard->issued_date?->format('d M Y') ?? '-' }}</p>
                                    </div>
                                </a>
                            </div>
                        @endif

                        {{-- Kartu sebelumnya --}}
                        @if($studentCard->previousCard)
                            <div class="mt-5 pt-5 border-t border-gray-50">
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Pengganti dari:</p>
                                <a href="{{ route('student-cards.show', $studentCard->previousCard->id) }}"
                                   class="flex items-center gap-3 p-3 bg-gray-50 border border-gray-200 rounded-xl hover:bg-gray-100 transition-colors group">
                                    <div class="w-9 h-9 bg-white rounded-lg flex items-center justify-center text-gray-400 shadow-sm shrink-0 group-hover:scale-105 transition-transform">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs font-black text-gray-600">{{ $studentCard->previousCard->card_number }}</p>
                                        <p class="text-[10px] font-semibold text-gray-400 mt-0.5 uppercase">Status lama: {{ $studentCard->previousCard->status }}</p>
                                    </div>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

            </div>{{-- end right --}}
        </div>
    </div>
</x-app-layout>