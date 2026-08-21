<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 pb-4 pt-2">
    @php
        $schoolProfile = $schoolProfile ?? \App\Models\SchoolProfile::first();
        $schoolName = strtoupper($schoolProfile->name ?? config('app.name', 'Disiplin.in'));
        $hasLogo = $schoolProfile && $schoolProfile->logo_path && file_exists(public_path($schoolProfile->logo_path));
    @endphp

    @forelse($cards as $card)
        @php
            $student = $card->student;
            $nis = $student->nis ?? '000000';
            $nisn = $student->nisn ?? '-';
            $hasPhoto = $student && $student->photo_path && file_exists(public_path('storage/' . $student->photo_path));
        @endphp

        <div class="bg-white rounded-[1.75rem] border border-gray-200/80 shadow-md hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between overflow-hidden group">
            
            {{-- AREA KARTU PELAJAR (Physical Card Preview + Export Area) --}}
            <div id="digital-card-{{ $card->id }}" class="relative bg-gradient-to-br from-[#0a525c] via-[#0b5c66] to-[#063339] p-5 text-white overflow-hidden flex flex-col justify-between min-h-[200px]">
                
                {{-- Transparent Watermark Logo Background (Centered, No Blur) --}}
                @if($hasLogo)
                    <img src="{{ asset($schoolProfile->logo_path) }}" alt="Watermark Logo" class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-48 h-48 object-contain opacity-[0.08] pointer-events-none filter brightness-200">
                @else
                    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 text-white/5 pointer-events-none">
                        <svg class="w-48 h-48" fill="currentColor" viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zm-7 9.49V17l7 4 7-4v-4.51L12 17 5 12.49z"/></svg>
                    </div>
                @endif

                {{-- Gold/Amber Top Accent Bar --}}
                <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-orange-400 via-amber-300 to-teal-300"></div>

                <div class="relative z-10 space-y-3.5">
                    
                    {{-- Kop Kartu (Header Top Inside Card) --}}
                    <div class="flex items-center justify-between gap-2 border-b border-white/15 pb-3">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="w-9 h-9 rounded-xl bg-white flex items-center justify-center text-teal-800 shrink-0 shadow-md p-1">
                                @if($hasLogo)
                                    <img src="{{ asset($schoolProfile->logo_path) }}" alt="Logo" class="w-full h-full object-contain">
                                @else
                                    <svg class="w-5 h-5 text-teal-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                                    </svg>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <div class="text-[11px] font-black text-white uppercase tracking-tight truncate leading-tight" title="{{ $schoolName }}">{{ $schoolName }}</div>
                                <div class="text-[8.5px] font-black text-amber-300 uppercase tracking-widest leading-none mt-0.5">KARTU DIGITAL SISWA</div>
                            </div>
                        </div>

                        {{-- Status Badge --}}
                        <div class="shrink-0">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[9.5px] font-bold tracking-wider uppercase {{ $card->status === 'aktif' ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-400/30' : 'bg-red-500/20 text-red-300 border border-red-400/30' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $card->status === 'aktif' ? 'bg-emerald-400' : 'bg-red-400' }}"></span>
                                {{ ucfirst($card->status) }}
                            </span>
                        </div>
                    </div>

                    {{-- Card Content: Foto + Info Detail + QR --}}
                    <div class="flex items-center gap-3">
                        
                        {{-- Circular Student Photo --}}
                        <div class="shrink-0">
                            @if($hasPhoto)
                                <img src="{{ asset('storage/' . $student->photo_path) }}" alt="{{ $student->full_name }}" class="w-16 h-16 rounded-full object-cover border-2 border-white/40 shadow-lg">
                            @else
                                <div class="w-16 h-16 rounded-full bg-white/10 border-2 border-white/30 flex items-center justify-center text-white/60 shadow-inner">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                            @endif
                        </div>

                        {{-- Detail Info Siswa --}}
                        <div class="flex-1 min-w-0 space-y-1">
                            <h3 class="text-xs font-black text-white uppercase tracking-tight truncate leading-tight" title="{{ $student->full_name }}">{{ $student->full_name }}</h3>

                            <div class="grid grid-cols-[45px_1fr] gap-x-1.5 gap-y-0.5 text-[10.5px]">
                                <span class="text-white/60 font-bold">NIS</span>
                                <span class="font-bold text-white font-mono truncate">{{ $nis }}</span>

                                <span class="text-white/60 font-bold">NISN</span>
                                <span class="font-bold text-white font-mono truncate">{{ $nisn }}</span>

                                <span class="text-white/60 font-bold">Kelas</span>
                                <span class="font-bold text-white truncate">{{ $student->classRoom?->name ?? '-' }}</span>

                                <span class="text-white/60 font-bold self-center">RFID</span>
                                <div>
                                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-teal-400/20 text-teal-200 font-mono text-[9px] font-bold border border-teal-300/30 truncate max-w-full">
                                        {{ $card->rfid_uid ?? 'RFID-' . $nis }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- White QR Box --}}
                        <div class="shrink-0 p-1.5 bg-white rounded-2xl shadow-xl flex items-center justify-center">
                            {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(62)->margin(0)->generate($nis) !!}
                        </div>

                    </div>

                </div>

            </div>

            {{-- Bottom Actions Bar --}}
            <div class="bg-gray-50 p-2.5 px-4 flex items-center justify-between gap-2 relative z-10 border-t border-gray-100">
                <a href="{{ route('student-cards.show', $card->id) }}"
                    class="flex-1 py-2 px-3 bg-white border border-gray-200 text-gray-700 hover:bg-gray-100 rounded-full text-xs font-bold transition-all flex items-center justify-center gap-1.5 shadow-sm">
                    <svg class="w-3.5 h-3.5 text-gray-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    Detail
                </a>
                <a href="{{ route('student-cards.edit', $card->id) }}"
                    class="flex-1 py-2 px-3 bg-white border border-gray-200 text-gray-700 hover:bg-gray-100 rounded-full text-xs font-bold transition-all flex items-center justify-center gap-1.5 shadow-sm">
                    <svg class="w-3.5 h-3.5 text-gray-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit
                </a>
                <button type="button" onclick="downloadCardAsImage('{{ $card->id }}', '{{ addslashes($student->full_name ?? 'Kartu') }}')"
                    class="flex-1 py-2 px-3 bg-white border border-teal-200 text-teal-700 hover:bg-teal-50 rounded-full text-xs font-bold transition-all flex items-center justify-center gap-1.5 shadow-sm">
                    <svg class="w-3.5 h-3.5 text-teal-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    Gambar
                </button>
            </div>

        </div>
    @empty
        <div class="col-span-full">
            <div class="bg-white rounded-[2rem] border border-gray-100 p-12 text-center flex flex-col items-center justify-center">
                <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-black text-gray-900 mb-1">Data Kartu Pelajar Kosong</h3>
                <p class="text-sm font-bold text-gray-500 max-w-sm">Belum ada data kartu yang ditambahkan atau filter tidak menemukan hasil yang cocok.</p>
            </div>
        </div>
    @endforelse
</div>

<!-- Bottom Pagination Bar -->
@if($cards->hasPages() || $cards->total() > 0)
    <div class="mt-6 flex flex-col sm:flex-row items-center justify-between gap-4 px-1">
        <p class="text-xs font-bold text-gray-500">
            Menampilkan <span class="text-gray-800 font-black">{{ $cards->firstItem() ?? 0 }}</span> - <span class="text-gray-800 font-black">{{ $cards->lastItem() ?? 0 }}</span> dari <span class="text-gray-800 font-black">{{ number_format($cards->total(), 0, ',', '.') }}</span> kartu
        </p>
        <div>
            {{ $cards->links() }}
        </div>
    </div>
@endif
