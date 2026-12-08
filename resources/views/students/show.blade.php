<x-app-layout>
    <div class="p-5 pt-4">
        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('students.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-orange-600 hover:border-orange-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div class="flex-1">
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Detail Siswa</h2>
                <p class="text-[11px] font-bold text-gray-500 mt-0.5 uppercase tracking-wider">Manajemen Siswa</p>
            </div>
            
            @if($isAdmin)
            <a href="{{ route('students.edit', $student->id) }}" class="bg-white text-orange-600 border border-orange-100 px-4 py-2 rounded-xl text-xs font-black flex items-center gap-2 hover:bg-orange-50 transition-colors shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                <span class="hidden sm:inline">Edit Data</span>
            </a>
            @endif
        </div>

        <!-- Main Wrapper for Tabs -->
        <div x-data="{ infoTab: 'informasi' }">
            <!-- Student Summary Card -->
            <!-- Student Summary Card -->
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden mb-6">
                <div class="p-6 md:p-8">
                    <div class="flex flex-col md:flex-row gap-6 md:gap-8 items-start">
                        <!-- Column 1: Photo & Class -->
                        <div class="flex flex-col items-center md:items-start shrink-0 mx-auto md:mx-0">
                            @if($student->photo_path && file_exists(public_path('storage/' . $student->photo_path)))
                                <div class="w-28 h-36 md:w-32 md:h-40 rounded-2xl overflow-hidden border-2 border-white shadow-md ring-1 ring-gray-200 bg-gray-50">
                                    <img src="{{ asset('storage/' . $student->photo_path) }}" alt="{{ $student->full_name }}" class="w-full h-full object-cover">
                                </div>
                            @else
                                <div class="w-28 h-36 md:w-32 md:h-40 bg-gray-50 border border-gray-200 text-gray-300 rounded-2xl flex flex-col items-center justify-center shadow-xs">
                                    <svg class="w-10 h-10 md:w-12 md:h-12 mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    <span class="text-[9px] font-black uppercase tracking-wider text-gray-400 text-center leading-tight">Tanpa Foto</span>
                                </div>
                            @endif
                            
                            <span class="mt-3 bg-indigo-50 border border-indigo-100 text-indigo-700 rounded-xl px-3 py-1.5 text-[11px] font-black uppercase tracking-wider text-center w-full shadow-2xs">
                                Kelas {{ $student->classRoom ? $student->classRoom->name : '-' }}
                            </span>
                        </div>
                        
                        <!-- Column 2: Identity & Highlights -->
                        <div class="flex-1 min-w-0 w-full">
                            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                                <div>
                                    <h1 class="text-xl md:text-2xl font-black text-gray-900 tracking-tight">{{ $student->full_name }}</h1>
                                    <p class="text-xs font-bold text-gray-400 mt-0.5">NIS: {{ $student->nis }} &bull; NISN: {{ $student->nisn ?? '-' }}</p>
                                </div>
                                @if(isset($studentPoint))
                                    @php
                                        $rem = $studentPoint->remaining_point;
                                        $stage = $studentPoint->stage;
                                        $isCrit = $studentPoint->isCritical();
                                        $badgeBg = $rem >= 70 ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : ($rem >= 40 ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-rose-50 text-rose-800 border-rose-200');
                                        if ($isCrit) {
                                            $badgeBg = 'bg-red-600 text-white border-red-600 animate-pulse';
                                        }
                                    @endphp
                                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-2xl border {{ $badgeBg }} shadow-sm">
                                        <span class="w-2 h-2 rounded-full {{ $isCrit ? 'bg-white' : ($rem >= 70 ? 'bg-emerald-500' : ($rem >= 40 ? 'bg-amber-500' : 'bg-rose-500')) }}"></span>
                                        <span class="text-xs font-black">Sisa Poin: {{ $rem }} Pts</span>
                                        <span class="text-[10px] font-bold opacity-80">&bull; {{ $stage->name ?? 'Kategori I' }}</span>
                                    </div>
                                @endif
                            </div>

                            <!-- 4 KPI Metrics Pills -->
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 mb-5">
                                <div class="bg-amber-50/70 border border-amber-100 rounded-2xl p-3">
                                    <span class="text-[10px] font-black uppercase tracking-wider text-amber-700 block">Poin Reward</span>
                                    <div class="text-base md:text-lg font-black text-amber-900 mt-0.5">+{{ $totalRewardPoints }} <span class="text-[10px] text-amber-700 font-bold">Pts</span></div>
                                    <span class="text-[10px] font-bold text-amber-600/90">{{ $totalRewardsCount }} Prestasi</span>
                                </div>
                                <div class="bg-indigo-50/70 border border-indigo-100 rounded-2xl p-3">
                                    <span class="text-[10px] font-black uppercase tracking-wider text-indigo-700 block">Rata-rata Nilai</span>
                                    <div class="text-base md:text-lg font-black text-indigo-900 mt-0.5">{{ $gradesAvg !== null ? number_format($gradesAvg, 1) : '-' }}</div>
                                    <span class="text-[10px] font-bold text-indigo-600/90">{{ $gradesCount }} Ujian</span>
                                </div>
                                <div class="bg-blue-50/70 border border-blue-100 rounded-2xl p-3">
                                    <span class="text-[10px] font-black uppercase tracking-wider text-blue-700 block">Beasiswa</span>
                                    <div class="text-base md:text-lg font-black text-blue-900 mt-0.5">{{ $student->scholarships->count() }}</div>
                                    <span class="text-[10px] font-bold text-blue-600/90">Program aktif</span>
                                </div>
                                <div class="bg-rose-50/70 border border-rose-100 rounded-2xl p-3">
                                    <span class="text-[10px] font-black uppercase tracking-wider text-rose-700 block">Pelanggaran</span>
                                    <div class="text-base md:text-lg font-black text-rose-900 mt-0.5">{{ $student->violations->count() }}</div>
                                    <span class="text-[10px] font-bold text-rose-600/90">Kasus tercatat</span>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-y-3.5 gap-x-4 pt-3 border-t border-gray-100">
                                <div>
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-0.5">Tempat &amp; Tgl Lahir</p>
                                    @php
                                        $bulanId = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                                        $tglLahirFormat = '';
                                        if ($student->birthplace) $tglLahirFormat .= $student->birthplace . ', ';
                                        
                                        if($student->date_of_birth) {
                                            $d = \Carbon\Carbon::parse($student->date_of_birth);
                                            $tglLahirFormat .= $d->format('d') . ' ' . $bulanId[$d->format('n') - 1] . ' ' . $d->format('Y');
                                        } else {
                                            $tglLahirFormat .= $tglLahirFormat ? '-' : '-';
                                        }
                                        $tglLahirFormat = trim($tglLahirFormat, ', ');
                                    @endphp
                                    <p class="text-xs font-bold text-gray-900">{{ $tglLahirFormat }}</p>
                                </div>
                                <div>
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-0.5">Jenis Kelamin</p>
                                    <p class="text-xs font-bold text-gray-900">{{ $student->gender == 'female' ? 'Perempuan' : 'Laki-laki' }}</p>
                                </div>
                                <div>
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-0.5">Nama Orang Tua</p>
                                    <p class="text-xs font-bold text-gray-900 truncate">{{ $student->parent_name ?? '-' }}</p>
                                </div>
                                <div class="col-span-2 md:col-span-3">
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-0.5">No WA Orang Tua</p>
                                    @if($student->parent_phone)
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-bold text-gray-900">{{ $student->parent_phone }}</span>
                                            @php
                                                $cleanPhone = preg_replace('/[^0-9]/', '', $student->parent_phone);
                                                if (str_starts_with($cleanPhone, '0')) {
                                                    $cleanPhone = '62' . substr($cleanPhone, 1);
                                                }
                                            @endphp
                                            <a href="https://wa.me/{{ $cleanPhone }}" target="_blank" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg bg-emerald-50 text-emerald-700 text-[10px] font-black hover:bg-emerald-100 transition-colors">
                                                <span>Kirim WA</span>
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                            </a>
                                        </div>
                                    @else
                                        <span class="text-xs font-bold text-gray-400">-</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sub-tabs on the card -->
                <div class="flex border-t border-gray-100 bg-gray-50/60 px-4 pt-1">
                    <button @click="infoTab = 'informasi'" :class="infoTab === 'informasi' ? 'border-b-2 border-orange-500 text-orange-600 bg-white font-black' : 'text-gray-500 hover:text-gray-700 font-bold'" class="px-5 py-3 text-xs uppercase tracking-wider transition-all rounded-t-xl">Informasi &amp; Riwayat Akademik</button>
                    <button @click="infoTab = 'kartu'" :class="infoTab === 'kartu' ? 'border-b-2 border-orange-500 text-orange-600 bg-white font-black' : 'text-gray-500 hover:text-gray-700 font-bold'" class="px-5 py-3 text-xs uppercase tracking-wider transition-all rounded-t-xl">Kartu Pelajar Digital</button>
                </div>
            </div> <!-- End of Summary Card -->

            <!-- Kartu Digital Content -->
            <div x-show="infoTab === 'kartu'" style="display: none;" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-6 p-5"
                 x-data="{
                    cardSide: 'front',
                    template: {{ $schoolProfile->card_template ?? 1 }},
                    templates: [
                        { id: 1, label: 'Template 1', desc: 'Tanpa Foto · QR sebagai Identitas' },
                        { id: 2, label: 'Template 2', desc: 'Foto + QR + Ttd Kepsek' },
                        { id: 3, label: 'Template 3', desc: 'Foto + QR sebagai Ttd Kepsek' },
                    ]
                 }">

                @php
                    $schoolName = strtoupper($schoolProfile->name ?? 'Nama Sekolah');
                    $npsn       = $schoolProfile->npsn ?? '';
                    $address    = collect([$schoolProfile->address, $schoolProfile->city])->filter()->implode(', ');
                    $phone      = $schoolProfile->phone ?? '';
                    $principal  = $schoolProfile->principal_name ?? 'Kepala Sekolah';
                    $nip        = $schoolProfile->principal_nip ?? '';
                    $hasLogo    = $schoolProfile->logo_path && file_exists(public_path($schoolProfile->logo_path));
                    $hasPhoto   = $student->photo_path && file_exists(public_path('storage/' . $student->photo_path));
                    $studentName = strtoupper($student->full_name);
                    $ttl = $student->date_of_birth ? \Carbon\Carbon::parse($student->date_of_birth)->translatedFormat('d M Y') : '-';
                    $rules = [
                        'Wajib dibawa setiap hari sekolah',
                        'Dilarang dipinjamkan kepada orang lain',
                        'Jika hilang/rusak segera lapor ke sekolah',
                        'Kartu ini milik sekolah & harus dikembalikan',
                        'Jika ditemukan harap kembalikan ke sekolah',
                    ];
                @endphp

                {{-- ─── TEMPLATE SELECTOR (REMOVED) ─── --}}

                {{-- ─── HEADER & DOWNLOAD ─── --}}
                <div class="flex flex-col sm:flex-row justify-between items-center mb-8 gap-4 border-b border-gray-100 pb-6">
                    <div class="text-center sm:text-left">
                        <h3 class="text-lg font-black text-gray-900">Kartu Pelajar Digital</h3>
                        <p class="text-[11px] font-bold text-gray-500 mt-0.5">Tampilan depan dan belakang</p>
                    </div>
                    <a href="{{ route('students.print-card', $student->id) }}" target="_blank"
                        class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl text-xs font-black flex items-center justify-center gap-2 hover:bg-indigo-700 transition-colors shadow-sm w-full sm:w-auto shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Download PDF Kartu
                    </a>
                </div>

                {{-- ─── CARD DISPLAY ─── --}}
                <div class="w-full pb-6">
                    <div class="flex flex-col items-center gap-10">

                    {{-- ═══════════════════════════════════════════════════
                         TEMPLATE 1 — Tanpa Foto, QR Utama
                    ═══════════════════════════════════════════════════ --}}
                    
                    {{-- T1 DEPAN --}}
                    <div x-show="template === 1"
                        x-transition:enter="transition ease-out duration-250"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        style="display:none;" class="flex flex-col items-center">
                        <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 text-center">Tampak Depan</div>
                        <div style="width:340px;height:215px;border-radius:14px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,0.22),0 8px 20px rgba(0,0,0,0.12);position:relative;font-family:'Inter',sans-serif;">
                            <div style="position:absolute;inset:0;background:linear-gradient(135deg,#1e3a5f 0%,#0f2d52 45%,#1a4a7a 100%);"></div>
                            <div style="position:absolute;top:-50px;right:-50px;width:160px;height:160px;border-radius:50%;background:rgba(255,255,255,0.04);"></div>
                            <div style="position:absolute;bottom:-40px;left:20px;width:130px;height:130px;border-radius:50%;background:rgba(255,215,0,0.05);"></div>
                            <div style="position:absolute;top:0;left:0;right:0;height:4px;background:linear-gradient(90deg,#f59e0b,#fbbf24,#f59e0b);"></div>
                            <div style="position:relative;z-index:10;padding:13px 15px 0;display:flex;flex-direction:column;height:100%;">
                                {{-- Kop --}}
                                <div style="display:flex;align-items:center;gap:9px;padding-bottom:9px;border-bottom:1px solid rgba(255,255,255,0.15);margin-bottom:10px;">
                                    @if($hasLogo)
                                    <img src="{{ asset($schoolProfile->logo_path) }}" style="width:34px;height:34px;object-fit:contain;background:white;border-radius:4px;padding:2px;" alt="Logo">
                                    @else
                                    <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#f59e0b,#fbbf24);display:flex;align-items:center;justify-content:center;">
                                        <svg width="17" height="17" fill="white" viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zm-7 9.49V17l7 4 7-4v-4.51L12 17 5 12.49z"/></svg>
                                    </div>
                                    @endif
                                    <div style="flex:1;">
                                        <div style="color:#fbbf24;font-size:7.5px;font-weight:900;text-transform:uppercase;letter-spacing:0.1em;">Kartu Pelajar</div>
                                        <div style="color:white;font-size:10px;font-weight:800;line-height:1.2;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:220px;">{{ $schoolName }}</div>
                                        @if($address)<div style="color:rgba(255,255,255,0.7);font-size:5.5px;line-height:1.2;margin-top:1px;max-width:220px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $address }}</div>@endif
                                        @if($npsn)<div style="color:rgba(255,255,255,0.4);font-size:6px;margin-top:1px;">NPSN: {{ $npsn }}</div>@endif
                                    </div>
                                </div>
                                {{-- Body: QR Besar · Identitas --}}
                                <div style="display:flex;gap:12px;flex:1;align-items:center;">
                                    {{-- QR Besar --}}
                                    <div style="flex-shrink:0;width:75px;height:75px;border-radius:10px;background:white;padding:5px;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(0,0,0,0.3);">
                                        <div style="width:100%;height:100%;border-radius:4px;position:relative;overflow:hidden;">
                                            <div style="position:absolute;inset:0;background:repeating-linear-gradient(45deg,#0f2d52 0px,#0f2d52 2px,white 2px,white 4px);opacity:0.9;"></div>
                                            <div style="position:absolute;inset:0;background:repeating-linear-gradient(-45deg,#0f2d52 0px,#0f2d52 2px,transparent 2px,transparent 4px);opacity:0.8;"></div>
                                            <div style="position:absolute;top:4px;left:4px;width:16px;height:16px;border:4px solid #0f2d52;border-radius:3px;background:white;"></div>
                                            <div style="position:absolute;top:4px;right:4px;width:16px;height:16px;border:4px solid #0f2d52;border-radius:3px;background:white;"></div>
                                            <div style="position:absolute;bottom:4px;left:4px;width:16px;height:16px;border:4px solid #0f2d52;border-radius:3px;background:white;"></div>
                                        </div>
                                    </div>
                                    {{-- Identitas --}}
                                    <div style="flex:1;display:flex;flex-direction:column;gap:5px;">
                                        <div>
                                            <div style="color:rgba(255,255,255,0.45);font-size:6px;text-transform:uppercase;letter-spacing:0.07em;">Nama Lengkap</div>
                                            <div style="color:white;font-size:9.5px;font-weight:800;line-height:1.2;margin-top:1px;">{{ $studentName }}</div>
                                        </div>
                                        <div>
                                            <div style="color:rgba(255,255,255,0.45);font-size:6px;text-transform:uppercase;letter-spacing:0.07em;">NIS / NISN</div>
                                            <div style="color:#fbbf24;font-size:8.5px;font-weight:700;margin-top:1px;">{{ $student->nis }} / {{ $student->nisn ?? '-' }}</div>
                                        </div>
                                        <div>
                                            <div style="color:rgba(255,255,255,0.45);font-size:6px;text-transform:uppercase;letter-spacing:0.07em;">Kelas</div>
                                            <div style="color:white;font-size:8px;font-weight:700;margin-top:1px;">{{ $student->classRoom?->name ?? '-' }}</div>
                                        </div>
                                        <div>
                                            <div style="color:rgba(255,255,255,0.45);font-size:6px;text-transform:uppercase;letter-spacing:0.07em;">T.T.L</div>
                                            <div style="color:white;font-size:7.5px;font-weight:600;margin-top:1px;">{{ $ttl }}</div>
                                        </div>
                                    </div>
                                </div>
                                <div style="padding:7px 0 10px;display:flex;align-items:center;justify-content:space-between;">
                                    <div style="color:rgba(255,255,255,0.35);font-size:5.5px;text-transform:uppercase;letter-spacing:0.06em;">Berlaku selama menjadi siswa aktif</div>
                                    <div style="color:rgba(255,255,255,0.35);font-size:5.5px;font-style:italic;">Scan QR untuk verifikasi</div>
                                </div>
                            </div>
                            <div style="position:absolute;bottom:0;left:0;right:0;height:3px;background:linear-gradient(90deg,#f59e0b,#fbbf24,#f59e0b);"></div>
                        </div>
                    </div>

                    {{-- T1 BELAKANG (shared back for template 1) --}}
                    <div x-show="template === 1"
                        x-transition:enter="transition ease-out duration-250"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        style="display:none;" class="flex flex-col items-center">
                        <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 text-center">Tampak Belakang</div>
                        <div style="width:340px;height:215px;border-radius:14px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,0.22),0 8px 20px rgba(0,0,0,0.12);position:relative;font-family:'Inter',sans-serif;">
                            <div style="position:absolute;inset:0;background:linear-gradient(135deg,#0f2d52 0%,#1e3a5f 60%,#0a1f3a 100%);"></div>
                            <div style="position:absolute;top:0;left:0;right:0;height:4px;background:linear-gradient(90deg,#f59e0b,#fbbf24,#f59e0b);"></div>
                            <div style="position:absolute;bottom:0;left:0;right:0;height:3px;background:linear-gradient(90deg,#f59e0b,#fbbf24,#f59e0b);"></div>
                            <div style="position:relative;z-index:10;padding:13px 15px;display:flex;flex-direction:column;height:100%;box-sizing:border-box;">
                                <div style="text-align:center;margin-bottom:9px;">
                                    <div style="color:#fbbf24;font-size:8.5px;font-weight:900;text-transform:uppercase;letter-spacing:0.15em;">Tata Tertib & Ketentuan</div>
                                    <div style="height:1px;background:linear-gradient(90deg,transparent,rgba(255,255,255,0.2),transparent);margin-top:5px;"></div>
                                </div>
                                <div style="display:flex;gap:10px;flex:1;">
                                    <div style="flex:1;display:flex;flex-direction:column;gap:4px;">
                                        @foreach($rules as $i => $rule)
                                        <div style="display:flex;align-items:flex-start;gap:5px;">
                                            <div style="width:12px;height:12px;border-radius:50%;background:rgba(245,158,11,0.2);border:1px solid rgba(245,158,11,0.4);display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:0.5px;">
                                                <span style="color:#fbbf24;font-size:6px;font-weight:900;">{{ $i+1 }}</span>
                                            </div>
                                            <span style="color:rgba(255,255,255,0.75);font-size:6.5px;line-height:1.4;">{{ $rule }}</span>
                                        </div>
                                        @endforeach
                                    </div>
                                    <div style="display:flex;flex-direction:column;align-items:center;justify-content:space-between;width:76px;flex-shrink:0;">
                                        <div style="width:58px;height:58px;border-radius:8px;background:white;padding:4px;display:flex;align-items:center;justify-content:center;">
                                            <div style="width:100%;height:100%;position:relative;overflow:hidden;border-radius:3px;">
                                                <div style="position:absolute;inset:0;background:repeating-linear-gradient(0deg,#1e3a5f 0px,#1e3a5f 3px,white 3px,white 5px);opacity:0.85;"></div>
                                                <div style="position:absolute;inset:0;background:repeating-linear-gradient(90deg,#1e3a5f 0px,#1e3a5f 3px,transparent 3px,transparent 5px);opacity:0.5;"></div>
                                                <div style="position:absolute;top:3px;left:3px;width:13px;height:13px;border:3px solid #1e3a5f;border-radius:2px;background:white;"></div>
                                                <div style="position:absolute;top:3px;right:3px;width:13px;height:13px;border:3px solid #1e3a5f;border-radius:2px;background:white;"></div>
                                                <div style="position:absolute;bottom:3px;left:3px;width:13px;height:13px;border:3px solid #1e3a5f;border-radius:2px;background:white;"></div>
                                            </div>
                                        </div>
                                        <div style="text-align:center;">
                                            <div style="color:rgba(255,255,255,0.45);font-size:5.5px;text-transform:uppercase;letter-spacing:0.05em;">Kepala Sekolah</div>
                                            <div style="height:16px;border-bottom:1px solid rgba(255,255,255,0.2);margin:3px 0;"></div>
                                            <div style="color:white;font-size:5.5px;font-weight:700;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:76px;">{{ $principal }}</div>
                                            @if($nip)<div style="color:rgba(255,255,255,0.3);font-size:5px;margin-top:1px;">NIP: {{ $nip }}</div>@endif
                                        </div>
                                    </div>
                                </div>
                                <div style="margin-top:7px;padding-top:5px;border-top:1px solid rgba(255,255,255,0.1);text-align:center;">
                                    <div style="color:rgba(255,255,255,0.4);font-size:6px;">{{ $address }}{{ $phone ? ' · Telp: '.$phone : '' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>


                    {{-- ═══════════════════════════════════════════════════
                         TEMPLATE 2 — Foto + QR + Ttd Kepsek
                    ═══════════════════════════════════════════════════ --}}

                    {{-- T2 DEPAN --}}
                    <div x-show="template === 2"
                        x-transition:enter="transition ease-out duration-250"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        style="display:none;" class="flex flex-col items-center">
                        <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 text-center">Tampak Depan</div>
                        <div style="width:340px;height:215px;border-radius:14px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,0.22),0 8px 20px rgba(0,0,0,0.12);position:relative;font-family:'Inter',sans-serif;">
                            <div style="position:absolute;inset:0;background:linear-gradient(140deg,#0f2d52 0%,#1a4a7a 50%,#0d3b6e 100%);"></div>
                            <div style="position:absolute;top:-50px;right:-50px;width:170px;height:170px;border-radius:50%;background:rgba(255,255,255,0.04);"></div>
                            <div style="position:absolute;top:0;left:0;right:0;height:4px;background:linear-gradient(90deg,#10b981,#34d399,#10b981);"></div>
                            <div style="position:relative;z-index:10;padding:13px 15px 0;display:flex;flex-direction:column;height:100%;">
                                {{-- Kop --}}
                                <div style="display:flex;align-items:center;gap:9px;padding-bottom:9px;border-bottom:1px solid rgba(255,255,255,0.15);margin-bottom:10px;">
                                    @if($hasLogo)
                                    <img src="{{ asset($schoolProfile->logo_path) }}" style="width:34px;height:34px;object-fit:contain;background:white;border-radius:4px;padding:2px;" alt="Logo">
                                    @else
                                    <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#10b981,#34d399);display:flex;align-items:center;justify-content:center;">
                                        <svg width="17" height="17" fill="white" viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zm-7 9.49V17l7 4 7-4v-4.51L12 17 5 12.49z"/></svg>
                                    </div>
                                    @endif
                                    <div style="flex:1;">
                                        <div style="color:#34d399;font-size:7.5px;font-weight:900;text-transform:uppercase;letter-spacing:0.1em;">Kartu Pelajar</div>
                                        <div style="color:white;font-size:10px;font-weight:800;line-height:1.2;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:220px;">{{ $schoolName }}</div>
                                        @if($address)<div style="color:rgba(255,255,255,0.7);font-size:5.5px;line-height:1.2;margin-top:1px;max-width:220px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $address }}</div>@endif
                                        @if($npsn)<div style="color:rgba(255,255,255,0.4);font-size:6px;margin-top:1px;">NPSN: {{ $npsn }}</div>@endif
                                    </div>
                                </div>
                                {{-- Body: Foto kiri + Identitas kanan --}}
                                <div style="display:flex;gap:12px;flex:1;">
                                    <div style="flex-shrink:0;">
                                        <div style="width:60px;height:78px;border-radius:8px;background:rgba(255,255,255,0.1);border:2px solid rgba(52,211,153,0.5);overflow:hidden;display:flex;align-items:center;justify-content:center;">
                                            @if($hasPhoto)
                                            <img src="{{ asset('storage/'.$student->photo_path) }}" style="width:100%;height:100%;object-fit:cover;" alt="Foto">
                                            @else
                                            <div style="display:flex;flex-direction:column;align-items:center;gap:3px;">
                                                <svg width="22" height="22" fill="rgba(255,255,255,0.35)" viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
                                                <span style="color:rgba(255,255,255,0.25);font-size:5.5px;">FOTO 3×4</span>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div style="flex:1;display:flex;flex-direction:column;gap:4px;padding-top:2px;">
                                        <div>
                                            <div style="color:rgba(255,255,255,0.45);font-size:6px;text-transform:uppercase;letter-spacing:0.07em;">Nama Lengkap</div>
                                            <div style="color:white;font-size:9px;font-weight:800;line-height:1.2;margin-top:1px;">{{ $studentName }}</div>
                                        </div>
                                        <div>
                                            <div style="color:rgba(255,255,255,0.45);font-size:6px;text-transform:uppercase;letter-spacing:0.07em;">NIS / NISN</div>
                                            <div style="color:#34d399;font-size:8px;font-weight:700;margin-top:1px;">{{ $student->nis }} / {{ $student->nisn ?? '-' }}</div>
                                        </div>
                                        <div>
                                            <div style="color:rgba(255,255,255,0.45);font-size:6px;text-transform:uppercase;letter-spacing:0.07em;">Kelas</div>
                                            <div style="color:white;font-size:8px;font-weight:700;margin-top:1px;">{{ $student->classRoom?->name ?? '-' }}</div>
                                        </div>
                                        <div>
                                            <div style="color:rgba(255,255,255,0.45);font-size:6px;text-transform:uppercase;letter-spacing:0.07em;">T.T.L</div>
                                            <div style="color:white;font-size:7px;font-weight:600;margin-top:1px;">{{ $ttl }}</div>
                                        </div>
                                    </div>
                                </div>
                                {{-- Footer: titimangsa kiri · QR kanan --}}
                                <div style="padding:7px 0 10px;display:flex;align-items:flex-end;justify-content:space-between;">
                                    <div>
                                        <div style="color:rgba(255,255,255,0.4);font-size:5.5px;text-transform:uppercase;letter-spacing:0.06em;">Berlaku selama menjadi siswa aktif</div>
                                    </div>
                                    {{-- Mini QR --}}
                                    <div style="width:30px;height:30px;border-radius:5px;background:white;padding:3px;display:flex;align-items:center;justify-content:center;">
                                        <div style="width:100%;height:100%;position:relative;overflow:hidden;border-radius:2px;">
                                            <div style="position:absolute;inset:0;background:repeating-linear-gradient(0deg,#0f2d52 0px,#0f2d52 2px,white 2px,white 4px);opacity:0.9;"></div>
                                            <div style="position:absolute;inset:0;background:repeating-linear-gradient(90deg,#0f2d52 0px,#0f2d52 2px,transparent 2px,transparent 4px);opacity:0.5;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div style="position:absolute;bottom:0;left:0;right:0;height:3px;background:linear-gradient(90deg,#10b981,#34d399,#10b981);"></div>
                        </div>
                    </div>

                    {{-- T2 BELAKANG --}}
                    <div x-show="template === 2"
                        x-transition:enter="transition ease-out duration-250"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        style="display:none;" class="flex flex-col items-center">
                        <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 text-center">Tampak Belakang</div>
                        <div style="width:340px;height:215px;border-radius:14px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,0.22),0 8px 20px rgba(0,0,0,0.12);position:relative;font-family:'Inter',sans-serif;">
                            <div style="position:absolute;inset:0;background:linear-gradient(140deg,#0f2d52 0%,#1a4a7a 60%,#0d3b6e 100%);"></div>
                            <div style="position:absolute;top:0;left:0;right:0;height:4px;background:linear-gradient(90deg,#10b981,#34d399,#10b981);"></div>
                            <div style="position:absolute;bottom:0;left:0;right:0;height:3px;background:linear-gradient(90deg,#10b981,#34d399,#10b981);"></div>
                            <div style="position:relative;z-index:10;padding:13px 15px;display:flex;flex-direction:column;height:100%;box-sizing:border-box;">
                                <div style="text-align:center;margin-bottom:9px;">
                                    <div style="color:#34d399;font-size:8.5px;font-weight:900;text-transform:uppercase;letter-spacing:0.15em;">Tata Tertib & Ketentuan</div>
                                    <div style="height:1px;background:linear-gradient(90deg,transparent,rgba(255,255,255,0.2),transparent);margin-top:5px;"></div>
                                </div>
                                <div style="display:flex;gap:10px;flex:1;">
                                    <div style="flex:1;display:flex;flex-direction:column;gap:4px;">
                                        @foreach($rules as $i => $rule)
                                        <div style="display:flex;align-items:flex-start;gap:5px;">
                                            <div style="width:12px;height:12px;border-radius:50%;background:rgba(16,185,129,0.2);border:1px solid rgba(52,211,153,0.4);display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:0.5px;">
                                                <span style="color:#34d399;font-size:6px;font-weight:900;">{{ $i+1 }}</span>
                                            </div>
                                            <span style="color:rgba(255,255,255,0.75);font-size:6.5px;line-height:1.4;">{{ $rule }}</span>
                                        </div>
                                        @endforeach
                                    </div>
                                    {{-- QR + Ttd Kepsek --}}
                                    <div style="display:flex;flex-direction:column;align-items:center;justify-content:space-between;width:76px;flex-shrink:0;">
                                        <div style="width:58px;height:58px;border-radius:8px;background:white;padding:4px;display:flex;align-items:center;justify-content:center;">
                                            <div style="width:100%;height:100%;position:relative;overflow:hidden;border-radius:3px;">
                                                <div style="position:absolute;inset:0;background:repeating-linear-gradient(0deg,#0f2d52 0px,#0f2d52 3px,white 3px,white 5px);opacity:0.85;"></div>
                                                <div style="position:absolute;inset:0;background:repeating-linear-gradient(90deg,#0f2d52 0px,#0f2d52 3px,transparent 3px,transparent 5px);opacity:0.5;"></div>
                                                <div style="position:absolute;top:3px;left:3px;width:13px;height:13px;border:3px solid #0f2d52;border-radius:2px;background:white;"></div>
                                                <div style="position:absolute;top:3px;right:3px;width:13px;height:13px;border:3px solid #0f2d52;border-radius:2px;background:white;"></div>
                                                <div style="position:absolute;bottom:3px;left:3px;width:13px;height:13px;border:3px solid #0f2d52;border-radius:2px;background:white;"></div>
                                            </div>
                                        </div>
                                        <div style="text-align:center;">
                                            <div style="color:rgba(255,255,255,0.45);font-size:5.5px;text-transform:uppercase;letter-spacing:0.05em;">Kepala Sekolah</div>
                                            <div style="height:16px;border-bottom:1px solid rgba(255,255,255,0.2);margin:3px 0;"></div>
                                            <div style="color:white;font-size:5.5px;font-weight:700;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:76px;">{{ $principal }}</div>
                                            @if($nip)<div style="color:rgba(255,255,255,0.35);font-size:5px;margin-top:1px;">NIP: {{ $nip }}</div>@endif
                                        </div>
                                    </div>
                                </div>
                                <div style="margin-top:7px;padding-top:5px;border-top:1px solid rgba(255,255,255,0.1);text-align:center;">
                                    <div style="color:rgba(255,255,255,0.4);font-size:6px;">{{ $address }}{{ $phone ? ' · Telp: '.$phone : '' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ═══════════════════════════════════════════════════
                         TEMPLATE 3 — Foto + QR sebagai Pengganti Ttd Kepsek
                    ═══════════════════════════════════════════════════ --}}

                    {{-- T3 DEPAN --}}
                    <div x-show="template === 3"
                        x-transition:enter="transition ease-out duration-250"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        style="display:none;" class="flex flex-col items-center">
                        <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 text-center">Tampak Depan</div>
                        <div style="width:340px;height:215px;border-radius:14px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,0.22),0 8px 20px rgba(0,0,0,0.12);position:relative;font-family:'Inter',sans-serif;">
                            <div style="position:absolute;inset:0;background:linear-gradient(140deg,#1e1b4b 0%,#312e81 50%,#1e1b4b 100%);"></div>
                            <div style="position:absolute;top:-40px;right:-40px;width:160px;height:160px;border-radius:50%;background:rgba(167,139,250,0.08);"></div>
                            <div style="position:absolute;bottom:-30px;left:-10px;width:120px;height:120px;border-radius:50%;background:rgba(139,92,246,0.06);"></div>
                            <div style="position:absolute;top:0;left:0;right:0;height:4px;background:linear-gradient(90deg,#8b5cf6,#a78bfa,#8b5cf6);"></div>
                            <div style="position:relative;z-index:10;padding:13px 15px 0;display:flex;flex-direction:column;height:100%;">
                                {{-- Kop --}}
                                <div style="display:flex;align-items:center;gap:9px;padding-bottom:9px;border-bottom:1px solid rgba(255,255,255,0.12);margin-bottom:10px;">
                                    @if($hasLogo)
                                    <img src="{{ asset($schoolProfile->logo_path) }}" style="width:34px;height:34px;object-fit:contain;background:white;border-radius:4px;padding:2px;" alt="Logo">
                                    @else
                                    <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#8b5cf6,#a78bfa);display:flex;align-items:center;justify-content:center;">
                                        <svg width="17" height="17" fill="white" viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zm-7 9.49V17l7 4 7-4v-4.51L12 17 5 12.49z"/></svg>
                                    </div>
                                    @endif
                                    <div style="flex:1;">
                                        <div style="color:#a78bfa;font-size:7.5px;font-weight:900;text-transform:uppercase;letter-spacing:0.1em;">Kartu Pelajar</div>
                                        <div style="color:white;font-size:10px;font-weight:800;line-height:1.2;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:220px;">{{ $schoolName }}</div>
                                        @if($address)<div style="color:rgba(255,255,255,0.7);font-size:5.5px;line-height:1.2;margin-top:1px;max-width:220px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $address }}</div>@endif
                                        @if($npsn)<div style="color:rgba(255,255,255,0.4);font-size:6px;margin-top:1px;">NPSN: {{ $npsn }}</div>@endif
                                    </div>
                                </div>
                                {{-- Body: Foto · Identitas --}}
                                <div style="display:flex;gap:12px;flex:1;">
                                    <div style="flex-shrink:0;">
                                        <div style="width:60px;height:78px;border-radius:8px;background:rgba(255,255,255,0.1);border:2px solid rgba(167,139,250,0.5);overflow:hidden;display:flex;align-items:center;justify-content:center;">
                                            @if($hasPhoto)
                                            <img src="{{ asset('storage/'.$student->photo_path) }}" style="width:100%;height:100%;object-fit:cover;" alt="Foto">
                                            @else
                                            <div style="display:flex;flex-direction:column;align-items:center;gap:3px;">
                                                <svg width="22" height="22" fill="rgba(255,255,255,0.35)" viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
                                                <span style="color:rgba(255,255,255,0.25);font-size:5.5px;">FOTO 3×4</span>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div style="flex:1;display:flex;flex-direction:column;gap:4px;padding-top:2px;">
                                        <div>
                                            <div style="color:rgba(255,255,255,0.45);font-size:6px;text-transform:uppercase;letter-spacing:0.07em;">Nama Lengkap</div>
                                            <div style="color:white;font-size:9px;font-weight:800;line-height:1.2;margin-top:1px;">{{ $studentName }}</div>
                                        </div>
                                        <div>
                                            <div style="color:rgba(255,255,255,0.45);font-size:6px;text-transform:uppercase;letter-spacing:0.07em;">NIS / NISN</div>
                                            <div style="color:#a78bfa;font-size:8px;font-weight:700;margin-top:1px;">{{ $student->nis }} / {{ $student->nisn ?? '-' }}</div>
                                        </div>
                                        <div>
                                            <div style="color:rgba(255,255,255,0.45);font-size:6px;text-transform:uppercase;letter-spacing:0.07em;">Kelas</div>
                                            <div style="color:white;font-size:8px;font-weight:700;margin-top:1px;">{{ $student->classRoom?->name ?? '-' }}</div>
                                        </div>
                                        <div>
                                            <div style="color:rgba(255,255,255,0.45);font-size:6px;text-transform:uppercase;letter-spacing:0.07em;">T.T.L</div>
                                            <div style="color:white;font-size:7px;font-weight:600;margin-top:1px;">{{ $ttl }}</div>
                                        </div>
                                    </div>
                                </div>
                                <div style="padding:7px 0 10px;display:flex;align-items:center;justify-content:space-between;">
                                    <div style="color:rgba(255,255,255,0.35);font-size:5.5px;text-transform:uppercase;letter-spacing:0.06em;">Berlaku selama menjadi siswa aktif</div>
                                </div>
                            </div>
                            <div style="position:absolute;bottom:0;left:0;right:0;height:3px;background:linear-gradient(90deg,#8b5cf6,#a78bfa,#8b5cf6);"></div>
                        </div>
                    </div>

                    {{-- T3 BELAKANG --}}
                    <div x-show="template === 3"
                        x-transition:enter="transition ease-out duration-250"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        style="display:none;" class="flex flex-col items-center">
                        <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 text-center">Tampak Belakang</div>
                        <div style="width:340px;height:215px;border-radius:14px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,0.22),0 8px 20px rgba(0,0,0,0.12);position:relative;font-family:'Inter',sans-serif;">
                    </div>
                </div>
                    </div>
                </div>
            </div> <!-- End of Kartu Digital Content -->

        <!-- TAB CONTENT: INFORMASI (Reward, Nilai, Pelanggaran, Sanksi, Kunjungan, Beasiswa) -->
        <div x-show="infoTab === 'informasi'">
            <!-- Tabs -->
        <div x-data="{ tab: 'reward' }" class="mb-8">
            <div class="flex bg-gray-100/80 rounded-2xl p-1.5 mb-5 overflow-x-auto scrollbar-hide gap-1">
                <button @click="tab = 'reward'" :class="tab === 'reward' ? 'bg-white text-amber-800 shadow-xs' : 'text-gray-500 hover:text-gray-800'" class="flex-1 py-2.5 px-3.5 rounded-xl text-[11px] font-black uppercase tracking-wider transition-all duration-200 whitespace-nowrap shrink-0 flex items-center justify-center gap-1.5">
                    <span>🌟</span>
                    <span>Reward ({{ $totalRewardsCount }})</span>
                </button>
                <button @click="tab = 'nilai'" :class="tab === 'nilai' ? 'bg-white text-indigo-800 shadow-xs' : 'text-gray-500 hover:text-gray-800'" class="flex-1 py-2.5 px-3.5 rounded-xl text-[11px] font-black uppercase tracking-wider transition-all duration-200 whitespace-nowrap shrink-0 flex items-center justify-center gap-1.5">
                    <span>📝</span>
                    <span>Nilai Siswa ({{ $gradesCount }})</span>
                </button>
                <button @click="tab = 'pelanggaran'" :class="tab === 'pelanggaran' ? 'bg-white text-red-700 shadow-xs' : 'text-gray-500 hover:text-gray-800'" class="flex-1 py-2.5 px-3.5 rounded-xl text-[11px] font-black uppercase tracking-wider transition-all duration-200 whitespace-nowrap shrink-0 flex items-center justify-center gap-1.5">
                    <span>⚠️</span>
                    <span>Pelanggaran ({{ $student->violations->count() }})</span>
                </button>
                <button @click="tab = 'sanksi'" :class="tab === 'sanksi' ? 'bg-white text-purple-700 shadow-xs' : 'text-gray-500 hover:text-gray-800'" class="flex-1 py-2.5 px-3.5 rounded-xl text-[11px] font-black uppercase tracking-wider transition-all duration-200 whitespace-nowrap shrink-0 flex items-center justify-center gap-1.5">
                    <span>⚖️</span>
                    <span>Sanksi / Pembinaan ({{ $student->sanctions->count() }})</span>
                </button>
                <button @click="tab = 'kunjungan'" :class="tab === 'kunjungan' ? 'bg-white text-teal-700 shadow-xs' : 'text-gray-500 hover:text-gray-800'" class="flex-1 py-2.5 px-3.5 rounded-xl text-[11px] font-black uppercase tracking-wider transition-all duration-200 whitespace-nowrap shrink-0 flex items-center justify-center gap-1.5">
                    <span>🏠</span>
                    <span>Kunjungan ({{ $student->homeVisits->count() }})</span>
                </button>
                <button @click="tab = 'beasiswa'" :class="tab === 'beasiswa' ? 'bg-white text-blue-700 shadow-xs' : 'text-gray-500 hover:text-gray-800'" class="flex-1 py-2.5 px-3.5 rounded-xl text-[11px] font-black uppercase tracking-wider transition-all duration-200 whitespace-nowrap shrink-0 flex items-center justify-center gap-1.5">
                    <span>🎓</span>
                    <span>Beasiswa ({{ $student->scholarships->count() }})</span>
                </button>
            </div>

            <!-- TAB: REWARD & PRESTASI -->
            <div x-show="tab === 'reward'" style="display: none;" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0">
                {{-- Summary Cards (Modal, Reward, Total, Saldo Berjalan) --}}
                <div class="mb-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                    {{-- 1. Modal Poin Awal --}}
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-100/40 border border-blue-200/70 rounded-2xl p-4 shadow-sm relative overflow-hidden">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-[10px] font-black uppercase tracking-wider text-blue-700">Modal Poin Awal</span>
                            <span class="w-6 h-6 rounded-lg bg-blue-500/10 text-blue-600 flex items-center justify-center font-black text-xs">★</span>
                        </div>
                        <div class="text-2xl font-black text-blue-900 tabular-nums">{{ $startingPoint }} <span class="text-xs font-bold text-blue-600">Pts</span></div>
                        <p class="text-[10px] font-bold text-blue-600/80 mt-1 truncate">Modal dasar TP {{ $activeYear->year_label ?? now()->year }}</p>
                    </div>

                    {{-- 2. Poin Reward Tambahan --}}
                    <div class="bg-gradient-to-br from-amber-50 to-orange-100/40 border border-amber-200/70 rounded-2xl p-4 shadow-sm relative overflow-hidden">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-[10px] font-black uppercase tracking-wider text-amber-700">Poin Reward Tambahan</span>
                            <span class="w-6 h-6 rounded-lg bg-amber-500/10 text-amber-600 flex items-center justify-center font-black text-xs">✨</span>
                        </div>
                        <div class="text-2xl font-black text-amber-900 tabular-nums">+{{ $totalRewardPoints }} <span class="text-xs font-bold text-amber-600">Pts</span></div>
                        <p class="text-[10px] font-bold text-amber-600/80 mt-1 truncate">Dari {{ $totalRewardsCount }} prestasi/apresiasi</p>
                    </div>

                    {{-- 3. Total Poin Siswa (Modal + Reward) --}}
                    <div class="bg-gradient-to-br from-emerald-50 to-teal-100/40 border border-emerald-200/70 rounded-2xl p-4 shadow-sm relative overflow-hidden">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-[10px] font-black uppercase tracking-wider text-emerald-700">Total Poin Siswa</span>
                            <span class="w-6 h-6 rounded-lg bg-emerald-500/10 text-emerald-600 flex items-center justify-center font-black text-xs">🏆</span>
                        </div>
                        <div class="text-2xl font-black text-emerald-900 tabular-nums">{{ $totalPointsWithReward }} <span class="text-xs font-bold text-emerald-600">Pts</span></div>
                        <p class="text-[10px] font-bold text-emerald-600/80 mt-1 truncate">Akumulasi modal 100 + reward</p>
                    </div>

                    {{-- 4. Saldo Poin Berjalan --}}
                    <div class="bg-gradient-to-br from-purple-50 to-indigo-100/40 border border-purple-200/70 rounded-2xl p-4 shadow-sm relative overflow-hidden">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-[10px] font-black uppercase tracking-wider text-purple-700">Saldo Poin Berjalan</span>
                            <span class="w-6 h-6 rounded-lg bg-purple-500/10 text-purple-600 flex items-center justify-center font-black text-xs">⚖️</span>
                        </div>
                        <div class="text-2xl font-black text-purple-900 tabular-nums">{{ $remainingPoint }} <span class="text-xs font-bold text-purple-600">Pts</span></div>
                        <p class="text-[10px] font-bold text-purple-600/80 mt-1 truncate">
                            @if($remainingPoint > 100)
                                Siswa Teladan
                            @elseif($remainingPoint >= 90)
                                Sangat Baik
                            @elseif($remainingPoint >= 75)
                                Cukup (Tertib)
                            @else
                                Perlu Pembinaan
                            @endif
                            (Bersih)
                        </p>
                    </div>
                </div>

                {{-- Header with action button --}}
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-base font-black text-gray-900">Riwayat Reward &amp; Prestasi</h3>
                        <p class="text-[11px] font-bold text-gray-400">Daftar apresiasi dan penambahan poin kedisiplinan</p>
                    </div>
                    @if($isAdmin || (auth()->user() && auth()->user()->hasRole('teacher')))
                        <a href="{{ route('student-rewards.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-xl text-xs font-black shadow-sm transition-all shadow-amber-500/20">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            <span>Kelola Reward</span>
                        </a>
                    @endif
                </div>

                {{-- List of Rewards --}}
                <div class="space-y-3">
                    @forelse($student->rewards as $reward)
                        <div class="bg-white border border-gray-100 rounded-2xl p-4 hover:border-amber-200 hover:shadow-sm transition-all flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                            <div class="flex items-start gap-3.5 min-w-0">
                                <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-black text-sm shrink-0">
                                    🌟
                                </div>
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h4 class="text-sm font-black text-gray-900">{{ $reward->category->name ?? 'Reward Khusus' }}</h4>
                                        @if($reward->category?->code)
                                            <span class="px-2 py-0.5 rounded text-[10px] font-black bg-amber-50 text-amber-800 border border-amber-200">
                                                {{ $reward->category->code }}
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-gray-600 mt-1 font-medium">{{ $reward->notes ?: 'Pemberian reward kedisiplinan/prestasi' }}</p>
                                    <div class="flex flex-wrap items-center gap-3 mt-2 text-[11px] text-gray-400 font-bold">
                                        <span>📅 {{ $reward->date ? $reward->date->format('d M Y') : '-' }}</span>
                                        <span>&bull;</span>
                                        <span>👤 Diberikan oleh: {{ $reward->awarder?->name ?? 'Sistem / Guru' }}</span>
                                        @if($reward->attachment_path)
                                            <span>&bull;</span>
                                            <a href="{{ asset('storage/' . $reward->attachment_path) }}" target="_blank" class="text-orange-600 hover:underline inline-flex items-center gap-1 font-bold">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                                Lampiran Bukti
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="shrink-0 self-end sm:self-center">
                                <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-700 font-black text-sm border border-emerald-200/80 shadow-2xs">
                                    +{{ $reward->point_awarded }} Pts
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12 bg-white rounded-2xl border border-gray-100 p-6">
                            <div class="w-14 h-14 mx-auto rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center text-2xl mb-3">
                                🌟
                            </div>
                            <h4 class="text-sm font-black text-gray-800">Belum Ada Reward</h4>
                            <p class="text-xs text-gray-400 font-medium mt-1 max-w-sm mx-auto">Siswa ini belum memiliki catatan reward tambahan atau prestasi kedisiplinan.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- TAB: NILAI SISWA -->
            <div x-show="tab === 'nilai'" style="display: none;" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0">
                {{-- Summary Cards --}}
                <div class="mb-6 grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                    <div class="bg-gradient-to-br from-indigo-50 to-blue-100/40 border border-indigo-200/70 rounded-2xl p-4 shadow-sm relative overflow-hidden">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-[10px] font-black uppercase tracking-wider text-indigo-700">Rata-rata Nilai</span>
                            <span class="w-6 h-6 rounded-lg bg-indigo-500/10 text-indigo-600 flex items-center justify-center font-black text-xs">📊</span>
                        </div>
                        <div class="text-2xl font-black text-indigo-900 tabular-nums">
                            {{ $gradesAvg !== null ? number_format($gradesAvg, 1) : '-' }}
                        </div>
                        <p class="text-[10px] font-bold text-indigo-600/80 mt-1 truncate">Dari {{ $gradesCount }} penilaian ujian</p>
                    </div>

                    <div class="bg-gradient-to-br from-emerald-50 to-teal-100/40 border border-emerald-200/70 rounded-2xl p-4 shadow-sm relative overflow-hidden">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-[10px] font-black uppercase tracking-wider text-emerald-700">Ketuntasan Ujian</span>
                            <span class="w-6 h-6 rounded-lg bg-emerald-500/10 text-emerald-600 flex items-center justify-center font-black text-xs">✓</span>
                        </div>
                        <div class="text-2xl font-black text-emerald-900 tabular-nums">
                            {{ $passedGradesCount }} <span class="text-xs font-bold text-emerald-600">/ {{ $gradesCount }} Lulus</span>
                        </div>
                        <p class="text-[10px] font-bold text-emerald-600/80 mt-1 truncate">
                            {{ $gradesCount > 0 ? round(($passedGradesCount / $gradesCount) * 100) . '% tingkat kelulusan' : 'Belum ada ujian' }}
                        </p>
                    </div>

                    <div class="bg-gradient-to-br from-amber-50 to-yellow-100/40 border border-amber-200/70 rounded-2xl p-4 shadow-sm relative overflow-hidden">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-[10px] font-black uppercase tracking-wider text-amber-700">Remedial</span>
                            <span class="w-6 h-6 rounded-lg bg-amber-500/10 text-amber-600 flex items-center justify-center font-black text-xs">✎</span>
                        </div>
                        <div class="text-2xl font-black text-amber-900 tabular-nums">
                            {{ $student->grades->where('is_remedial', true)->count() }} <span class="text-xs font-bold text-amber-600">Sesi</span>
                        </div>
                        <p class="text-[10px] font-bold text-amber-600/80 mt-1 truncate">Ujian yang mengikuti perbaikan</p>
                    </div>
                </div>

                {{-- Header with action button --}}
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-base font-black text-gray-900">Riwayat Penilaian &amp; Ujian</h3>
                        <p class="text-[11px] font-bold text-gray-400">Hasil evaluasi belajar, ulangan, dan ujian kompetensi</p>
                    </div>
                    @if($isAdmin || (auth()->user() && auth()->user()->hasRole('teacher')))
                        <a href="{{ route('teacher.grades.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-black shadow-sm transition-all shadow-indigo-600/20">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            <span>Input Nilai Ujian</span>
                        </a>
                    @endif
                </div>

                {{-- List of Grades --}}
                <div class="space-y-3">
                    @forelse($student->grades as $grade)
                        @php
                            $exam = $grade->exam;
                            $finalScore = $grade->final_score ?? $grade->score;
                            $isPassed = $grade->is_passed;
                        @endphp
                        <div class="bg-white border border-gray-100 rounded-2xl p-4 hover:border-indigo-200 hover:shadow-sm transition-all flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                            <div class="flex items-start gap-3.5 min-w-0">
                                <div class="w-10 h-10 rounded-xl {{ $isPassed ? 'bg-indigo-50 text-indigo-700' : 'bg-rose-50 text-rose-700' }} flex items-center justify-center font-black text-sm shrink-0">
                                    {{ $grade->letter_grade ?: ($isPassed ? 'A' : 'D') }}
                                </div>
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h4 class="text-sm font-black text-gray-900">{{ $exam?->title ?? 'Ujian' }}</h4>
                                        @if($exam?->subject)
                                            <span class="px-2 py-0.5 rounded text-[10px] font-black bg-blue-50 text-blue-800 border border-blue-200">
                                                {{ $exam->subject->name }}
                                            </span>
                                        @endif
                                        @if($exam?->examType)
                                            <span class="px-2 py-0.5 rounded text-[10px] font-black bg-purple-50 text-purple-800 border border-purple-200">
                                                {{ $exam->examType->name }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="flex flex-wrap items-center gap-3 mt-1.5 text-[11px] text-gray-400 font-bold">
                                        <span>📅 {{ $exam?->exam_date ? $exam->exam_date->format('d M Y') : '-' }}</span>
                                        <span>&bull;</span>
                                        <span>👤 Guru: {{ $exam?->teacher?->name ?? 'Guru Mapel' }}</span>
                                        @if($exam?->passing_grade)
                                            <span>&bull;</span>
                                            <span>KKM: <strong class="text-gray-700">{{ $exam->passing_grade }}</strong></span>
                                        @endif
                                    </div>
                                    @if($grade->teacher_notes)
                                        <p class="text-xs text-gray-600 mt-2 bg-gray-50 rounded-lg p-2 font-medium border border-gray-100">
                                            <span class="font-bold text-gray-700">Catatan Guru:</span> {{ $grade->teacher_notes }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                            <div class="shrink-0 flex items-center gap-3 self-end sm:self-center">
                                <div class="text-right">
                                    <div class="text-xl font-black tabular-nums {{ $isPassed ? 'text-indigo-900' : 'text-rose-700' }}">
                                        {{ number_format($finalScore, 1) }}
                                    </div>
                                    @if($grade->is_remedial)
                                        <div class="text-[10px] font-bold text-amber-600">
                                            Remedial: {{ number_format($grade->remedial_score ?? $finalScore, 1) }}
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-xs font-black {{ $isPassed ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                        {{ $isPassed ? 'Lulus' : 'Remedial' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12 bg-white rounded-2xl border border-gray-100 p-6">
                            <div class="w-14 h-14 mx-auto rounded-2xl bg-indigo-50 text-indigo-500 flex items-center justify-center text-2xl mb-3">
                                📝
                            </div>
                            <h4 class="text-sm font-black text-gray-800">Belum Ada Catatan Nilai</h4>
                            <p class="text-xs text-gray-400 font-medium mt-1 max-w-sm mx-auto">Siswa ini belum memiliki riwayat nilai ujian atau evaluasi yang tercatat.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- TAB: PELANGGARAN -->
            <div x-show="tab === 'pelanggaran'" style="display: none;" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0">
                @php
                    $totalPoints = $studentPoint ? $studentPoint->points_deducted : $student->violations->sum('point_deducted');
                    $startingPoint = $studentPoint ? $studentPoint->starting_point : 100;
                    $remainingPoint = $studentPoint ? $studentPoint->remaining_point : (100 - $totalPoints);
                    $stage = $studentPoint?->stage ?? \App\Models\DisciplineStage::forPoints($totalPoints);
                    $isCritical = $remainingPoint <= 0 || $totalPoints >= 100;
                    $canRecordViolation = $isAdmin || (auth()->user() && (auth()->user()->hasRole('teacher') || auth()->user()->hasRole('bk') || auth()->user()->hasRole('Guru Piket')));
                @endphp

                {{-- PANEL STATUS POIN & PEMBINAAN KEDISIPLINAN --}}
                <div class="mb-6 space-y-4">
                    
                    {{-- Grid 3 Card Poin --}}
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                        
                        {{-- Modal Poin Awal --}}
                        <div class="bg-gradient-to-br from-blue-50/80 to-blue-100/30 border border-blue-200/70 rounded-2xl p-4 shadow-sm relative overflow-hidden">
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-[10px] font-black uppercase tracking-wider text-blue-700">Modal Poin Awal</span>
                                <span class="w-6 h-6 rounded-lg bg-blue-500/10 text-blue-600 flex items-center justify-center font-black text-xs">★</span>
                            </div>
                            <div class="text-2xl font-black text-blue-900 tabular-nums">{{ $startingPoint }} <span class="text-xs font-bold text-blue-600">Pts</span></div>
                            <p class="text-[10px] font-bold text-blue-600/80 mt-1 truncate">TP {{ $activeYear->year_label ?? now()->year }} (Penuh 1 Tahun)</p>
                        </div>

                        {{-- Total Pelanggaran --}}
                        <div class="bg-gradient-to-br from-rose-50/80 to-rose-100/30 border border-rose-200/70 rounded-2xl p-4 shadow-sm relative overflow-hidden">
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-[10px] font-black uppercase tracking-wider text-rose-700">Poin Pelanggaran</span>
                                <span class="w-6 h-6 rounded-lg bg-rose-500/10 text-rose-600 flex items-center justify-center font-black text-xs">▼</span>
                            </div>
                            <div class="text-2xl font-black text-rose-700 tabular-nums">-{{ $totalPoints }} <span class="text-xs font-bold text-rose-500">Pts</span></div>
                            <p class="text-[10px] font-bold text-rose-600/80 mt-1 truncate">{{ $student->violations->count() }} catatan pelanggaran</p>
                        </div>

                        {{-- Sisa Poin Siswa (Bisa Minus) --}}
                        <div class="rounded-2xl p-4 shadow-sm relative overflow-hidden border transition-all
                            @if($isCritical)
                                bg-gradient-to-br from-red-600 to-rose-900 border-red-700 text-white shadow-red-500/20 shadow-md
                            @elseif($remainingPoint >= 70)
                                bg-gradient-to-br from-emerald-50/90 to-teal-100/40 border-emerald-200/70 text-emerald-900
                            @elseif($remainingPoint >= 40)
                                bg-gradient-to-br from-amber-50/90 to-yellow-100/40 border-amber-200/70 text-amber-900
                            @else
                                bg-gradient-to-br from-rose-50/90 to-red-100/40 border-rose-200/70 text-rose-900
                            @endif">
                            
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-[10px] font-black uppercase tracking-wider @if($isCritical) text-white/90 @elseif($remainingPoint >= 70) text-emerald-700 @elseif($remainingPoint >= 40) text-amber-700 @else text-rose-700 @endif">
                                    Sisa Poin Siswa
                                </span>
                                @if($isCritical)
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-white text-red-700 text-[9px] font-black animate-pulse">KRITIS</span>
                                @else
                                    <span class="text-xs font-bold opacity-75">Saldo Aktif</span>
                                @endif
                            </div>
                            
                            <div class="text-2xl font-black tabular-nums @if($isCritical) text-white @elseif($remainingPoint >= 70) text-emerald-800 @elseif($remainingPoint >= 40) text-amber-800 @else text-rose-800 @endif">
                                {{ $remainingPoint }} <span class="text-xs font-bold opacity-80">Pts</span>
                            </div>

                            <p class="text-[10px] font-bold mt-1 truncate @if($isCritical) text-red-100 @elseif($remainingPoint >= 70) text-emerald-700/80 @elseif($remainingPoint >= 40) text-amber-700/80 @else text-rose-700/80 @endif">
                                @if($isCritical)
                                    Melampaui batas toleransi (Minus)
                                @else
                                    Tersisa {{ max(0, $remainingPoint) }}% dari modal awal
                                @endif
                            </p>
                        </div>

                    </div>

                    {{-- Banner Kategori & SOP Tindakan Pembinaan --}}
                    @if($stage)
                    <div class="rounded-2xl border p-4 sm:p-5 transition-all
                        @if($isCritical)
                            bg-red-50/90 border-red-200 text-red-950
                        @elseif($stage->stage_code === 'kategori_1')
                            bg-emerald-50/80 border-emerald-200 text-emerald-950
                        @elseif($stage->stage_code === 'kategori_2')
                            bg-amber-50/80 border-amber-200 text-amber-950
                        @else
                            bg-rose-50/80 border-rose-200 text-rose-950
                        @endif">
                        
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                            <div class="space-y-1.5 flex-1">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider
                                        @if($isCritical) bg-red-600 text-white
                                        @elseif($stage->stage_code === 'kategori_1') bg-emerald-600 text-white
                                        @elseif($stage->stage_code === 'kategori_2') bg-amber-600 text-white
                                        @else bg-rose-600 text-white @endif">
                                        {{ $stage->name }}
                                    </span>
                                    <span class="text-xs font-bold text-gray-500">Rentang Pelanggaran: <b>{{ $stage->min_points }} - {{ $stage->max_points ?? '∞' }} Pts</b></span>
                                    <span class="text-gray-300">•</span>
                                    <span class="text-xs font-bold text-gray-600">Penanggung Jawab: <b>{{ $stage->handler_role }}</b></span>
                                </div>
                                <div class="text-xs font-bold leading-relaxed pt-1">
                                    <span class="font-black underline decoration-dotted">SOP Pembinaan:</span> {{ $stage->counseling_action }}
                                </div>
                                @if($stage->sanction_recommendation)
                                <div class="text-xs font-bold text-gray-600">
                                    <span class="font-black">Rekomendasi Sanksi:</span> <span class="inline-block px-2 py-0.5 bg-white rounded border border-gray-200 text-[11px] font-black">{{ $stage->sanction_recommendation }}</span>
                                </div>
                                @endif
                            </div>

                            @if($canRecordViolation)
                            <div class="flex items-center gap-2 shrink-0">
                                <a href="{{ route('violations.create') }}" class="inline-flex items-center gap-1.5 bg-red-600 text-white px-3 py-1.5 rounded-xl text-xs font-black hover:bg-red-700 transition-colors shadow-sm">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                    <span>Catat Pelanggaran</span>
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                </div>

                <div class="space-y-4">
                    @forelse($student->violations as $violation)
                        @php
                            $severity = strtolower($violation->category->severity ?? '');
                            $severityClass = match($severity) {
                                'ringan' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'sedang' => 'bg-amber-50 text-amber-700 border-amber-200',
                                'berat' => 'bg-red-50 text-red-700 border-red-200',
                                default => 'bg-gray-50 text-gray-700 border-gray-200',
                            };
                            $statusStyle = match($violation->status) {
                                'tercatat' => 'bg-blue-100 text-blue-700',
                                'diverifikasi' => 'bg-amber-100 text-amber-700',
                                'ditindaklanjuti' => 'bg-emerald-100 text-emerald-700',
                                default => 'bg-gray-100 text-gray-700',
                            };
                        @endphp
                        <div class="p-4 bg-white rounded-xl border border-gray-100 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:border-red-100 transition-colors">
                            <div class="flex items-start gap-3 min-w-0">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 bg-red-50 text-red-600 border border-red-100">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                    </svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h4 class="text-sm font-bold text-gray-900">{{ $violation->category->name ?? 'Pelanggaran' }}</h4>
                                        @if($violation->category?->severity)
                                            <span class="px-2 py-0.5 rounded text-[9px] font-black uppercase tracking-wider border {{ $severityClass }}">
                                                {{ ucfirst($violation->category->severity) }}
                                            </span>
                                        @endif
                                    </div>
                                    @if($violation->description)
                                        <p class="text-xs text-gray-600 mt-1 line-clamp-2">{{ $violation->description }}</p>
                                    @endif
                                    <p class="text-[10px] font-bold text-gray-400 mt-1">
                                        Tanggal: {{ \Carbon\Carbon::parse($violation->date)->translatedFormat('d M Y') }} &bull; Pelapor: {{ $violation->reporter->name ?? '-' }}
                                    </p>
                                </div>
                            </div>
                            <div class="flex sm:flex-col items-center sm:items-end justify-between sm:justify-center gap-2 shrink-0 border-t sm:border-t-0 pt-2 sm:pt-0 border-gray-50">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-black text-red-600 bg-red-50 px-2.5 py-1 rounded-lg border border-red-100 shrink-0">
                                        -{{ $violation->point_deducted ?? 0 }} pts
                                    </span>
                                    <span class="{{ $statusStyle }} text-[9px] font-black px-2 py-0.5 rounded-md uppercase tracking-widest shrink-0">
                                        {{ ucfirst($violation->status ?? 'Tercatat') }}
                                    </span>
                                </div>
                                <a href="{{ route('violations.show', $violation->id) }}" class="text-[11px] font-bold text-red-500 hover:text-red-700 transition-colors">
                                    Lihat Detail &rarr;
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="py-10 text-center flex flex-col items-center bg-white rounded-xl border border-gray-100 shadow-sm">
                            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-300 mb-3 border border-gray-100">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <p class="text-sm font-bold text-gray-500">Belum ada riwayat pelanggaran.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- TAB: SANKSI -->
            <div x-show="tab === 'sanksi'" style="display: none;" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0">
                @php
                    $canRecordSanction = $isAdmin || (auth()->user() && (auth()->user()->hasRole('teacher') || auth()->user()->hasRole('bk')));
                @endphp

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-black text-gray-700 uppercase tracking-wider">Total Pembinaan:</span>
                        <span class="text-xs font-black text-purple-700 bg-purple-50 px-2.5 py-1 rounded-lg border border-purple-100">{{ $student->sanctions->count() }} Kasus</span>
                    </div>
                    @if($canRecordSanction)
                    <a href="{{ route('sanctions.create', ['student_id' => $student->id]) }}" class="inline-flex items-center gap-2 bg-purple-600 text-white px-3.5 py-2 rounded-xl text-xs font-black hover:bg-purple-700 transition-colors shadow-sm self-start sm:self-auto">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah Pembinaan
                    </a>
                    @endif
                </div>

                <div class="space-y-4">
                    @forelse($student->sanctions as $sanction)
                        @php
                            $typeLabels = [
                                'teguran_lisan' => 'Teguran Lisan',
                                'teguran_tertulis' => 'Teguran Tertulis',
                                'panggilan_ortu' => 'Panggilan Orang Tua',
                                'skorsing' => 'Skorsing',
                                'dikeluarkan' => 'Dikeluarkan',
                            ];
                            $typeName = $typeLabels[$sanction->sanction_type] ?? str_replace('_', ' ', ucfirst($sanction->sanction_type));
                            $sanctionStatusStyle = match($sanction->status) {
                                'diproses' => 'bg-amber-100 text-amber-700',
                                'selesai' => 'bg-emerald-100 text-emerald-700',
                                default => 'bg-gray-100 text-gray-700',
                            };
                        @endphp
                        <div class="p-4 bg-white rounded-xl border border-gray-100 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:border-purple-100 transition-colors">
                            <div class="flex items-start gap-3 min-w-0">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 bg-purple-50 text-purple-600 border border-purple-100">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <h4 class="text-sm font-bold text-gray-900">{{ $typeName }}</h4>
                                    @if($sanction->violation)
                                        <p class="text-[11px] font-bold text-gray-500 mt-0.5">
                                            Pelanggaran: {{ $sanction->violation->category->name ?? ($sanction->violation->description ?? '-') }}
                                        </p>
                                    @endif
                                    @if($sanction->notes)
                                        <p class="text-xs text-gray-600 mt-1 italic line-clamp-2">"{{ $sanction->notes }}"</p>
                                    @endif
                                    <p class="text-[10px] font-bold text-gray-400 mt-1">
                                        Tanggal: {{ \Carbon\Carbon::parse($sanction->sanction_date)->translatedFormat('d M Y') }} &bull; Oleh: {{ $sanction->handler->name ?? '-' }}
                                    </p>
                                </div>
                            </div>
                            <div class="flex sm:flex-col items-center sm:items-end justify-between sm:justify-center gap-2 shrink-0 border-t sm:border-t-0 pt-2 sm:pt-0 border-gray-50">
                                <span class="{{ $sanctionStatusStyle }} text-[9px] font-black px-2 py-0.5 rounded-md uppercase tracking-widest shrink-0">
                                    {{ ucfirst($sanction->status ?? 'Diproses') }}
                                </span>
                                @if($canRecordSanction)
                                    <a href="{{ route('sanctions.edit', $sanction->id) }}" class="text-[11px] font-bold text-purple-600 hover:text-purple-800 transition-colors">
                                        Edit Pembinaan &rarr;
                                    </a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="py-10 text-center flex flex-col items-center bg-white rounded-xl border border-gray-100 shadow-sm">
                            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-300 mb-3 border border-gray-100">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <p class="text-sm font-bold text-gray-500">Belum ada riwayat pembinaan / sanksi.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- TAB: KUNJUNGAN -->
            <div x-show="tab === 'kunjungan'" style="display: none;" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="space-y-4">
                    @forelse($student->homeVisits as $visit)
                        <div class="p-4 bg-white rounded-xl border border-gray-100 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex gap-3">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 {{ $visit->status === 'direncanakan' ? 'bg-orange-100 text-orange-500' : ($visit->status === 'dilaksanakan' ? 'bg-teal-100 text-teal-500' : 'bg-gray-100 text-gray-500') }}">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-gray-900 capitalize">{{ str_replace('_', ' ', $visit->trigger_reason) }}</h4>
                                    <p class="text-[11px] font-bold text-gray-500 mt-0.5">Oleh: {{ $visit->conductor->name ?? '-' }}</p>
                                    <p class="text-[10px] font-bold text-gray-400 mt-1">Direncanakan: {{ $visit->planned_date->translatedFormat('d M Y') }}</p>
                                </div>
                            </div>
                            <div class="flex flex-col items-end gap-2 shrink-0">
                                @if($visit->status === 'direncanakan')
                                    <span class="bg-orange-100 text-orange-700 text-[9px] font-black px-2 py-0.5 rounded-md uppercase tracking-widest">Rencana</span>
                                @elseif($visit->status === 'dilaksanakan')
                                    <span class="bg-teal-100 text-teal-700 text-[9px] font-black px-2 py-0.5 rounded-md uppercase tracking-widest">Selesai</span>
                                @else
                                    <span class="bg-gray-100 text-gray-700 text-[9px] font-black px-2 py-0.5 rounded-md uppercase tracking-widest">Batal</span>
                                @endif
                                <a href="{{ route('home-visits.show', $visit->id) }}" class="text-[11px] font-bold text-teal-500 hover:text-teal-600 transition-colors">Lihat Detail &rarr;</a>
                            </div>
                        </div>
                    @empty
                        <div class="py-10 text-center flex flex-col items-center bg-white rounded-xl border border-gray-100 shadow-sm">
                            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-300 mb-3 border border-gray-100">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                </svg>
                            </div>
                            <p class="text-sm font-bold text-gray-500">Belum ada riwayat kunjungan rumah.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- TAB: BEASISWA -->
            <div x-show="tab === 'beasiswa'" style="display: none;" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="space-y-4">
                    <div class="flex items-center justify-between mb-2">
                        <div>
                            <h4 class="text-sm font-black text-gray-900">Riwayat Bantuan & Beasiswa</h4>
                            <p class="text-[11px] font-semibold text-gray-400">Total akumulasi bantuan: <strong class="text-emerald-600 font-mono">Rp {{ number_format($student->scholarships->sum('amount'), 0, ',', '.') }}</strong></p>
                        </div>
                        <a href="{{ route('scholarships.index', ['search' => $student->nis ?? $student->full_name]) }}" class="text-xs font-black text-purple-600 hover:text-purple-700">
                            Kelola Beasiswa &rarr;
                        </a>
                    </div>

                    @forelse($student->scholarships as $sch)
                        <div class="p-4 bg-white rounded-2xl border border-gray-100 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex gap-3.5">
                                <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 font-black">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/></svg>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <h5 class="text-sm font-black text-gray-900">{{ $sch->scholarship?->name ?? 'Beasiswa' }}</h5>
                                        <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-purple-50 text-purple-700 border border-purple-100">
                                            {{ ucfirst($sch->scholarship?->category ?? 'Lainnya') }}
                                        </span>
                                    </div>
                                    <p class="text-[11px] font-bold text-gray-500 mt-0.5">Sumber: <span class="text-gray-800">{{ $sch->scholarship?->source ?? '-' }}</span> &bull; Bentuk: <span class="text-gray-800">{{ ucfirst(str_replace('_', ' ', $sch->assistance_type)) }}</span></p>
                                    <div class="flex items-center gap-2 text-[10px] text-gray-400 font-semibold mt-1">
                                        <span>Diterima: {{ $sch->received_date?->format('d M Y') }}</span>
                                        <span>&bull;</span>
                                        <span>TP {{ $sch->academicYear?->year_label ?? '-' }}</span>
                                        @if($sch->reference_number)
                                            <span>&bull;</span>
                                            <span>No: {{ $sch->reference_number }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-col sm:items-end gap-1.5 shrink-0">
                                <span class="text-base font-black font-mono text-emerald-700">Rp {{ number_format($sch->amount, 0, ',', '.') }}</span>
                                @if($sch->proof_file_path)
                                    <a href="{{ asset('storage/' . $sch->proof_file_path) }}" target="_blank" class="text-[10px] font-bold text-purple-600 hover:text-purple-700 flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        <span>Lihat Bukti</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="py-10 text-center flex flex-col items-center bg-white rounded-xl border border-gray-100 shadow-sm">
                            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-300 mb-3 border border-gray-100">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/></svg>
                            </div>
                            <p class="text-sm font-bold text-gray-500">Belum ada riwayat beasiswa untuk siswa ini.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- (Removed original TAB: KARTU PELAJAR) -->

        </div> <!-- End of Tab Content Informasi -->
        </div> <!-- End of Main Wrapper x-data -->
    </div>
</x-app-layout>
