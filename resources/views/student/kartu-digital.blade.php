<x-app-layout>
    <div class="p-5 pt-4 max-w-4xl mx-auto" x-data="{ zoomCard: false }">
        <!-- Header -->
        <div class="mb-6 flex items-center gap-3">
            <a href="javascript:history.back()" class="w-10 h-10 bg-white border border-gray-200 rounded-full flex items-center justify-center text-gray-500 hover:bg-gray-50 hover:text-gray-700 transition-colors shadow-sm shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
            </a>
            <div>
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Kartu Digital Saya</h2>
                <p class="text-xs font-bold text-gray-500 mt-0.5">
                    Gunakan QR Code atau RFID untuk absensi
                </p>
            </div>
        </div>

        @if(!$student)
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-2xl mb-6 shadow-sm text-sm font-bold flex items-center gap-3">
                <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Profil siswa tidak ditemukan.
            </div>
        @elseif(!$card)
            <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-2xl mb-6 shadow-sm text-sm font-bold flex items-center gap-3">
                <svg class="w-5 h-5 text-yellow-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Kartu digital Anda belum aktif atau belum dibuat. Silakan hubungi admin sekolah.
            </div>
        @else
            @php
                $nis = $student->nis ?? '000000';
                $nisn = $student->nisn ?? '-';
                $hasPhoto = $student && $student->photo_path && file_exists(public_path('storage/' . $student->photo_path));
            @endphp
            
            <div class="grid md:grid-cols-2 gap-6">
                <!-- Card Display -->
                <div class="bg-white rounded-[1.75rem] border border-gray-200/80 shadow-md flex flex-col justify-between overflow-hidden cursor-pointer hover:shadow-lg transition-all group" @click="zoomCard = true">
                    <div id="digital-card-{{ $card->id }}" class="relative bg-gradient-to-br from-[#0a525c] via-[#0b5c66] to-[#063339] p-5 text-white overflow-hidden flex flex-col justify-between min-h-[200px] group-hover:scale-[1.02] transition-transform duration-300">
                        @if($hasLogo)
                            <img src="{{ asset($schoolProfile->logo_path) }}" alt="Watermark Logo" class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-48 h-48 object-contain opacity-[0.08] pointer-events-none filter brightness-200">
                        @else
                            <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 text-white/5 pointer-events-none">
                                <svg class="w-48 h-48" fill="currentColor" viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zm-7 9.49V17l7 4 7-4v-4.51L12 17 5 12.49z"/></svg>
                            </div>
                        @endif

                        <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-orange-400 via-amber-300 to-teal-300"></div>

                        <div class="relative z-10 space-y-3.5">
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
                                <div class="shrink-0">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[9.5px] font-bold tracking-wider uppercase {{ $card->status === 'aktif' ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-400/30' : 'bg-red-500/20 text-red-300 border border-red-400/30' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $card->status === 'aktif' ? 'bg-emerald-400' : 'bg-red-400' }}"></span>
                                        {{ ucfirst($card->status) }}
                                    </span>
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-3">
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
                                <div class="shrink-0 p-1.5 bg-white rounded-2xl shadow-xl flex items-center justify-center">
                                    {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(62)->margin(0)->generate($nis) !!}
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 p-3 px-4 flex gap-2 relative z-10 border-t border-gray-100">
                        <button type="button" onclick="downloadCardAsImage('{{ $card->id }}', '{{ addslashes($student->full_name ?? 'Kartu') }}')"
                            class="flex-1 py-2.5 px-3 bg-[#0F4C5C] hover:bg-[#136F7A] text-white rounded-full text-xs font-black transition-all flex items-center justify-center gap-1.5 shadow-sm shadow-[#0F4C5C]/20">
                            <svg class="w-4 h-4 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            Unduh Gambar Kartu
                        </button>
                    </div>
                </div>

                <!-- Info Side -->
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6">
                    <h3 class="text-base font-black text-gray-900 mb-4 flex items-center gap-2">
                        <div class="w-8 h-8 rounded-xl bg-orange-50 flex items-center justify-center text-orange-600 shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        Informasi Kartu
                    </h3>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 mt-0.5">
                                <span class="text-[10px] font-bold">1</span>
                            </div>
                            <p class="text-[11px] font-bold text-gray-600 leading-relaxed">
                                Anda dapat mengunduh kartu ini dengan menekan tombol <strong class="text-gray-900">Unduh Gambar Kartu</strong> untuk disimpan di galeri handphone Anda.
                            </p>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 mt-0.5">
                                <span class="text-[10px] font-bold">2</span>
                            </div>
                            <p class="text-[11px] font-bold text-gray-600 leading-relaxed">
                                Gunakan <strong>QR Code</strong> pada kartu ini dengan cara mendekatkan layar handphone ke mesin scanner saat melakukan absensi masuk maupun pulang.
                            </p>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 mt-0.5">
                                <span class="text-[10px] font-bold">3</span>
                            </div>
                            <p class="text-[11px] font-bold text-gray-600 leading-relaxed">
                                Pastikan tingkat kecerahan (brightness) layar handphone Anda cukup saat melakukan scan QR Code agar lebih mudah terbaca oleh mesin.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Zoom Modal -->
            <div x-show="zoomCard" style="display: none;" class="fixed inset-0 z-[100] flex items-center justify-center bg-gray-900/90 backdrop-blur-sm p-4" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
                <div class="relative w-full max-w-[600px] flex flex-col items-center" @click.away="zoomCard = false">
                    <!-- Close button -->
                    <button @click="zoomCard = false" class="absolute -top-12 right-0 w-10 h-10 bg-white/10 hover:bg-white/20 text-white rounded-full flex items-center justify-center backdrop-blur-md transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                    
                    <!-- Cloned Card Display for Zoom (CSS scaled up) -->
                    <div class="w-full bg-gradient-to-br from-[#0a525c] via-[#0b5c66] to-[#063339] p-6 sm:p-8 rounded-[2rem] text-white overflow-hidden relative shadow-2xl ring-1 ring-white/10" style="min-height: 250px;">
                        @if($hasLogo)
                            <img src="{{ asset($schoolProfile->logo_path) }}" alt="Watermark Logo" class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 object-contain opacity-[0.08] pointer-events-none filter brightness-200">
                        @else
                            <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 text-white/5 pointer-events-none">
                                <svg class="w-64 h-64" fill="currentColor" viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zm-7 9.49V17l7 4 7-4v-4.51L12 17 5 12.49z"/></svg>
                            </div>
                        @endif
                        <div class="absolute top-0 left-0 right-0 h-2 bg-gradient-to-r from-orange-400 via-amber-300 to-teal-300"></div>

                        <div class="relative z-10 space-y-5">
                            <div class="flex items-center justify-between gap-3 border-b border-white/15 pb-4">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <div class="w-12 h-12 rounded-xl bg-white flex items-center justify-center text-teal-800 shrink-0 shadow-md p-1.5">
                                        @if($hasLogo)
                                            <img src="{{ asset($schoolProfile->logo_path) }}" alt="Logo" class="w-full h-full object-contain">
                                        @else
                                            <svg class="w-7 h-7 text-teal-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                                            </svg>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-[13px] sm:text-[15px] font-black text-white uppercase tracking-tight truncate leading-tight" title="{{ $schoolName }}">{{ $schoolName }}</div>
                                        <div class="text-[10px] sm:text-[11px] font-black text-amber-300 uppercase tracking-widest leading-none mt-1">KARTU DIGITAL SISWA</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between gap-4">
                                <div class="shrink-0">
                                    @if($hasPhoto)
                                        <img src="{{ asset('storage/' . $student->photo_path) }}" alt="{{ $student->full_name }}" class="w-20 h-20 sm:w-24 sm:h-24 rounded-full object-cover border-4 border-white/40 shadow-lg">
                                    @else
                                        <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-white/10 border-4 border-white/30 flex items-center justify-center text-white/60 shadow-inner">
                                            <svg class="w-10 h-10 sm:w-12 sm:h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                        </div>
                                    @endif
                                </div>

                                <div class="flex-1 min-w-0 space-y-2 text-left px-2">
                                    <h3 class="text-sm sm:text-base font-black text-white uppercase tracking-tight truncate leading-tight" title="{{ $student->full_name }}">{{ $student->full_name }}</h3>
                                    <div class="grid grid-cols-[55px_1fr] gap-x-2 gap-y-1 text-xs sm:text-sm">
                                        <span class="text-white/60 font-bold">NIS</span>
                                        <span class="font-bold text-white font-mono truncate">{{ $nis }}</span>
                                        <span class="text-white/60 font-bold">Kelas</span>
                                        <span class="font-bold text-white truncate">{{ $student->classRoom?->name ?? '-' }}</span>
                                    </div>
                                </div>
                                <div class="shrink-0 p-2 sm:p-2.5 bg-white rounded-2xl shadow-xl flex items-center justify-center">
                                    {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(90)->margin(0)->generate($nis) !!}
                                </div>
                            </div>
                        </div>
                    </div>
                    <p class="text-white/50 text-[10px] sm:text-xs font-bold mt-4">Ketuk di luar area kartu untuk menutup</p>
                </div>
            </div>
        @endif
    </div>

    @push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script>
        function downloadCardAsImage(cardId, studentName) {
            const cardNode = document.getElementById('digital-card-' + cardId);
            if (!cardNode) return;

            // Render high-res PNG image using html2canvas
            html2canvas(cardNode, {
                scale: 3,
                useCORS: true,
                backgroundColor: null,
                logging: false
            }).then(canvas => {
                const link = document.createElement('a');
                const cleanName = (studentName || 'Kartu_Digital').replace(/[^a-zA-Z0-9]/g, '_');
                link.download = `Kartu_Digital_${cleanName}.png`;
                link.href = canvas.toDataURL('image/png');
                link.click();
            }).catch(err => {
                console.error('Error generating image:', err);
                alert('Gagal mengunduh gambar kartu.');
            });
        }
    </script>
    @endpush
</x-app-layout>
