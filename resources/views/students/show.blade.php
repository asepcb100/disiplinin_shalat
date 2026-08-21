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
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-6">
                <div class="p-6 grid grid-cols-[80px_1fr] md:grid-cols-[120px_1fr] gap-4 md:gap-6 items-start">
                    <!-- Column 1: Photo & Class -->
                    <div class="flex flex-col items-center md:items-start space-y-3">
                        @if($student->photo_path && file_exists(public_path('storage/' . $student->photo_path)))
                            <img src="{{ asset('storage/' . $student->photo_path) }}" alt="Foto Siswa" class="w-[80px] h-[106px] md:w-[120px] md:h-[160px] object-cover rounded-xl shadow-sm border border-gray-200 bg-gray-50">
                        @else
                            <div class="w-[80px] h-[106px] md:w-[120px] md:h-[160px] bg-orange-50 text-orange-300 border border-orange-100 rounded-xl flex flex-col items-center justify-center shadow-sm">
                                <svg class="w-6 h-6 md:w-10 md:h-10 mb-1 md:mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                <span class="text-[7px] md:text-[9px] font-black uppercase tracking-wider text-center leading-tight">Tanpa<br class="md:hidden">Foto</span>
                            </div>
                        @endif
                        
                        <span class="bg-indigo-50 text-indigo-700 rounded-md px-3 py-1.5 text-[10px] md:text-xs font-black uppercase tracking-wider text-center w-full max-w-[80px] md:max-w-[120px]">
                            Kelas {{ $student->classRoom ? $student->classRoom->name : '-' }}
                        </span>
                    </div>
                    
                    <!-- Column 2: Identity -->
                    <div>
                        <h1 class="text-xl md:text-2xl font-black text-gray-900 mb-4">{{ $student->full_name }}</h1>
                        
                        <div class="grid grid-cols-2 gap-y-4 gap-x-2 md:gap-x-6">
                            <div>
                                <p class="text-[9px] md:text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">NIS</p>
                                <p class="text-xs md:text-sm font-bold text-gray-900">{{ $student->nis }}</p>
                            </div>
                            <div>
                                <p class="text-[9px] md:text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">NISN</p>
                                <p class="text-xs md:text-sm font-bold text-gray-900">{{ $student->nisn ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[9px] md:text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Tgl Lahir</p>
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
                                <p class="text-xs md:text-sm font-bold text-gray-900">{{ $tglLahirFormat }}</p>
                            </div>
                            <div>
                                <p class="text-[9px] md:text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Jenis Kelamin</p>
                                <p class="text-xs md:text-sm font-bold text-gray-900">{{ $student->gender == 'female' ? 'Perempuan' : 'Laki-laki' }}</p>
                            </div>
                            <div>
                                <p class="text-[9px] md:text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Nama Orang Tua</p>
                                <p class="text-xs md:text-sm font-bold text-gray-900">{{ $student->parent_name ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[9px] md:text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">No WA Orang Tua</p>
                                <p class="text-xs md:text-sm font-bold text-gray-900">{{ $student->parent_phone ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

            <!-- Sub-tabs on the card -->
            <div class="flex border-t border-gray-100 bg-gray-50/50">
                <button @click="infoTab = 'informasi'" :class="infoTab === 'informasi' ? 'border-b-2 border-orange-500 text-orange-600 bg-white' : 'text-gray-500 hover:text-gray-700'" class="flex-1 sm:flex-none px-6 py-3 text-[11px] font-black uppercase tracking-wider transition-all">Informasi</button>
                <button @click="infoTab = 'kartu'" :class="infoTab === 'kartu' ? 'border-b-2 border-orange-500 text-orange-600 bg-white' : 'text-gray-500 hover:text-gray-700'" class="flex-1 sm:flex-none px-6 py-3 text-[11px] font-black uppercase tracking-wider transition-all">Kartu Pelajar Digital</button>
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

        <!-- TAB CONTENT: INFORMASI (Pelanggaran, Sanksi, Kunjungan) -->
        <div x-show="infoTab === 'informasi'">
            <!-- Tabs -->
        <div x-data="{ tab: 'pelanggaran' }" class="mb-8">
            <div class="flex bg-gray-100 rounded-xl p-1 mb-5 overflow-x-auto scrollbar-hide">
                <button @click="tab = 'pelanggaran'" :class="tab === 'pelanggaran' ? 'bg-white text-red-700 shadow-sm' : 'text-gray-400 hover:text-gray-600'" class="flex-1 py-2.5 px-4 rounded-lg text-[11px] font-black uppercase tracking-wider transition-all duration-200 whitespace-nowrap shrink-0">
                    Pelanggaran ({{ $student->violations->count() }})
                </button>
                <button @click="tab = 'sanksi'" :class="tab === 'sanksi' ? 'bg-white text-purple-700 shadow-sm' : 'text-gray-400 hover:text-gray-600'" class="flex-1 py-2.5 px-4 rounded-lg text-[11px] font-black uppercase tracking-wider transition-all duration-200 whitespace-nowrap shrink-0">
                    Pembinaan ({{ $student->sanctions->count() }})
                </button>
                <button @click="tab = 'kunjungan'" :class="tab === 'kunjungan' ? 'bg-white text-teal-700 shadow-sm' : 'text-gray-400 hover:text-gray-600'" class="flex-1 py-2.5 px-4 rounded-lg text-[11px] font-black uppercase tracking-wider transition-all duration-200 whitespace-nowrap shrink-0">
                    Kunjungan ({{ $student->homeVisits->count() }})
                </button>
            </div>

            <!-- TAB: PELANGGARAN -->
            <div x-show="tab === 'pelanggaran'" style="display: none;" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-8 p-6 text-center">
                    <p class="text-sm font-bold text-gray-500">Modul Pelanggaran belum ditampilkan di tampilan detail ini.</p>
                </div>
            </div>

            <!-- TAB: SANKSI -->
            <div x-show="tab === 'sanksi'" style="display: none;" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-8 p-6 text-center">
                    <p class="text-sm font-bold text-gray-500">Modul Pembinaan belum ditampilkan di tampilan detail ini.</p>
                </div>
            </div>

            <!-- TAB: KUNJUNGAN -->
            <div x-show="tab === 'kunjungan'" style="display: none;" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="space-y-4">
                    @forelse($student->homeVisits()->latest('planned_date')->get() as $visit)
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
                        <div class="py-10 text-center flex flex-col items-center">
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

            <!-- (Removed original TAB: KARTU PELAJAR) -->

        </div> <!-- End of Tab Content Informasi -->
        </div> <!-- End of Main Wrapper x-data -->
    </div>
</x-app-layout>
