<x-app-layout>
    <div x-data="{ 
        activeTab: 'perencanaan', 
        activeSlide: 0,
        touchStartX: 0,
        touchEndX: 0,
        isImageModalOpen: false,
        showDeleteModal: false,
        modalImage: '',
        handleSwipe() {
            if(this.touchStartX - this.touchEndX > 50 && this.activeSlide < {{ max(0, $homeVisit->attachments->filter(fn($a) => str_starts_with($a->file_type, 'image/'))->count() - 1) }}) {
                this.activeSlide++;
            }
            if(this.touchEndX - this.touchStartX > 50 && this.activeSlide > 0) {
                this.activeSlide--;
            }
        }
    }" class="pb-6 bg-gray-50 min-h-screen">
        
        <!-- Header & Image Slider Section -->
        <div class="relative bg-white">
            <!-- Floating Header -->
            <div class="absolute top-0 left-0 right-0 z-20 flex justify-between items-start p-4 pointer-events-none">
                <a href="{{ route('home-visits.index') }}" class="w-10 h-10 bg-white/90 backdrop-blur rounded-full flex items-center justify-center shadow-sm text-gray-700 hover:bg-white transition-colors pointer-events-auto">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </a>
                
                <div class="flex items-center gap-2 pointer-events-auto">
                    @if($homeVisit->status === 'dilaksanakan')
                        <a href="{{ route('home-visits.export-pdf', $homeVisit->id) }}" target="_blank" class="w-10 h-10 bg-white/90 backdrop-blur rounded-full flex items-center justify-center shadow-sm text-gray-900 hover:bg-white transition-colors" title="Cetak Berita Acara">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                        </a>
                        <a href="{{ route('home-visits.edit', $homeVisit->id) }}" class="w-10 h-10 bg-white/90 backdrop-blur rounded-full flex items-center justify-center shadow-sm text-teal-600 hover:bg-white transition-colors" title="Edit Laporan">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        </a>
                    @elseif($homeVisit->status === 'direncanakan')
                        <button type="button" @click="showDeleteModal = true" class="w-10 h-10 bg-white/90 backdrop-blur rounded-full flex items-center justify-center shadow-sm text-red-500 hover:bg-red-50 transition-colors" title="Hapus Kunjungan">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                        <a href="{{ route('home-visits.edit', $homeVisit->id) }}" class="w-10 h-10 bg-white/90 backdrop-blur rounded-full flex items-center justify-center shadow-sm text-teal-600 hover:bg-teal-50 transition-colors" title="Isi Laporan">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Image Slider -->
            @php
                $imageAttachments = $homeVisit->attachments->filter(fn($a) => str_starts_with($a->file_type, 'image/'))->values();
            @endphp

            @if($imageAttachments->count() > 0)
                <div class="relative w-full aspect-square overflow-hidden bg-black"
                     @touchstart="touchStartX = $event.touches[0].clientX"
                     @touchend="touchEndX = $event.changedTouches[0].clientX; handleSwipe()">
                    <div class="flex transition-transform duration-300 ease-in-out h-full" :style="'transform: translateX(-' + (activeSlide * 100) + '%)'">
                        @foreach($imageAttachments as $img)
                            <div class="w-full h-full shrink-0 relative" @click="modalImage = '{{ Storage::url($img->file_path) }}'; isImageModalOpen = true">
                                <img src="{{ Storage::url($img->file_path) }}" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-black/10 flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity">
                                    <div class="bg-white/50 backdrop-blur rounded-full p-2 text-white">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    @if($imageAttachments->count() > 1)
                        <div class="absolute bottom-4 left-0 right-0 flex justify-center gap-1.5 z-10">
                            @foreach($imageAttachments as $index => $img)
                                <button @click="activeSlide = {{ $index }}" class="w-2 h-2 rounded-full transition-all shadow-sm" :class="activeSlide === {{ $index }} ? 'bg-white w-4' : 'bg-white/50'"></button>
                            @endforeach
                        </div>
                    @endif
                </div>
            @else
                <div class="w-full aspect-square bg-gradient-to-br from-indigo-500 to-purple-600 flex flex-col items-center justify-center text-white relative overflow-hidden">
                    <div class="w-24 h-24 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center mb-4 relative z-10 shadow-lg">
                        <span class="text-4xl font-black">{{ strtoupper(substr($homeVisit->student->full_name, 0, 1)) }}</span>
                    </div>
                    <svg class="absolute bottom-0 w-full h-12 text-white/90" preserveAspectRatio="none" viewBox="0 0 1440 74" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                        <path d="M0 24.9366C0 24.9366 313 73.9877 720 73.9877C1127 73.9877 1440 24.9366 1440 24.9366V74H0V24.9366Z" />
                    </svg>
                </div>
            @endif
        </div>

        <!-- Student Info (Product Title) -->
        <div class="bg-white px-5 pt-4 pb-6 rounded-b-3xl shadow-sm mb-4 relative z-10">
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-xl font-black text-gray-900 leading-tight mb-1">{{ $homeVisit->student->full_name }}</h1>
                    <p class="text-xs font-bold text-gray-500">{{ $homeVisit->student->nis ?? '-' }} • Kelas {{ $homeVisit->student->classRoom->name ?? '?' }}</p>
                </div>
            </div>
            <div class="mt-4 flex flex-wrap gap-2">
                @if($homeVisit->status === 'direncanakan')
                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-[10px] font-black bg-orange-100 text-orange-600 uppercase tracking-widest">
                        <span class="w-1.5 h-1.5 rounded-full bg-orange-500 mr-1.5"></span>
                        Rencana
                    </span>
                @elseif($homeVisit->status === 'dilaksanakan')
                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-[10px] font-black bg-teal-100 text-teal-600 uppercase tracking-widest">
                        <span class="w-1.5 h-1.5 rounded-full bg-teal-500 mr-1.5"></span>
                        Selesai
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-[10px] font-black bg-gray-100 text-gray-600 uppercase tracking-widest">
                        <span class="w-1.5 h-1.5 rounded-full bg-gray-500 mr-1.5"></span>
                        Batal
                    </span>
                @endif
                
                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-[10px] font-black bg-purple-50 text-purple-600 border border-purple-100 uppercase tracking-widest">
                    Kunjungan Rumah
                </span>
            </div>
        </div>

        <!-- Navigation Tabs -->
        <div class="bg-white mb-4 sticky top-0 z-30 shadow-sm">
            <div class="flex border-b border-gray-100">
                <button @click="activeTab = 'perencanaan'" 
                    class="flex-1 py-4 text-[11px] font-black tracking-widest uppercase transition-colors relative"
                    :class="activeTab === 'perencanaan' ? 'text-teal-600' : 'text-gray-400 hover:text-gray-600'">
                    Perencanaan
                    <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-teal-500 transition-transform origin-left duration-300"
                         :class="activeTab === 'perencanaan' ? 'scale-x-100' : 'scale-x-0'"></div>
                </button>
                <button @click="activeTab = 'realisasi'" 
                    class="flex-1 py-4 text-[11px] font-black tracking-widest uppercase transition-colors relative"
                    :class="activeTab === 'realisasi' ? 'text-teal-600' : 'text-gray-400 hover:text-gray-600'">
                    Realisasi
                    <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-teal-500 transition-transform origin-left duration-300"
                         :class="activeTab === 'realisasi' ? 'scale-x-100' : 'scale-x-0'"></div>
                </button>
            </div>
        </div>

        <!-- Tab Content: Perencanaan -->
        <div x-show="activeTab === 'perencanaan'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="px-4">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="divide-y divide-gray-100">
                    <div class="flex justify-between items-start p-4">
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest w-1/3 shrink-0">Tgl Rencana</span>
                        <span class="text-xs font-black text-gray-900 text-right">{{ $homeVisit->planned_date->translatedFormat('d M Y') }}</span>
                    </div>
                    
                    <div class="flex justify-between items-start p-4">
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest w-1/3 shrink-0">Alasan</span>
                        <span class="text-xs font-black text-gray-900 capitalize text-right">{{ str_replace('_', ' ', $homeVisit->trigger_reason) }}</span>
                    </div>
                    
                    <div class="flex justify-between items-start p-4">
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest w-1/3 shrink-0">Pelaksana</span>
                        <span class="text-xs font-black text-gray-900 text-right">{{ $homeVisit->conductor->name ?? '-' }}</span>
                    </div>

                    @if($homeVisit->companion_names)
                    <div class="flex justify-between items-start p-4">
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest w-1/3 shrink-0">Pendamping</span>
                        <span class="text-xs font-black text-gray-900 text-right">{{ $homeVisit->companion_names }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Tab Content: Realisasi -->
        <div x-show="activeTab === 'realisasi'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="px-4" style="display: none;">
            @if($homeVisit->status === 'dilaksanakan')
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-4">
                    <div class="divide-y divide-gray-100">
                        <div class="flex justify-between items-start p-4 bg-teal-50/30">
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest w-1/3 shrink-0">Tgl Pelaksanaan</span>
                            <span class="text-xs font-black text-gray-900 text-right">{{ $homeVisit->visit_date ? $homeVisit->visit_date->translatedFormat('d M Y') : '-' }}</span>
                        </div>

                        <div class="flex justify-between items-start p-4">
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest w-1/3 shrink-0">Keluarga</span>
                            <span class="text-xs font-black text-gray-900 text-right">{{ $homeVisit->family_met ?? '-' }}</span>
                        </div>
                        
                        <div class="flex flex-col p-4 bg-gray-50/50">
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Hasil Temuan / Observasi</span>
                            <span class="text-xs font-medium text-gray-700 whitespace-pre-line leading-relaxed">{{ $homeVisit->findings ?? '-' }}</span>
                        </div>

                        <div class="flex flex-col p-4">
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Tanggapan Ortu</span>
                            <span class="text-xs font-medium text-gray-700 whitespace-pre-line leading-relaxed">{{ $homeVisit->parent_response ?? '-' }}</span>
                        </div>

                        <div class="flex flex-col p-4 bg-teal-50 border-t border-teal-100">
                            <span class="text-[10px] font-bold text-teal-600 uppercase tracking-widest mb-2">Rencana Tindak Lanjut</span>
                            <span class="text-xs font-black text-teal-900 whitespace-pre-line leading-relaxed">{{ $homeVisit->follow_up_plan ?? '-' }}</span>
                        </div>
                    </div>
                </div>
                
                @php
                    $docAttachments = $homeVisit->attachments->filter(fn($a) => !str_starts_with($a->file_type, 'image/'))->values();
                @endphp
                
                @if($docAttachments->count() > 0)
                    <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm">
                        <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-3">Dokumen Lampiran</p>
                        <div class="space-y-2">
                            @foreach($docAttachments as $doc)
                                <a href="{{ Storage::url($doc->file_path) }}" target="_blank" class="flex items-center justify-between p-3 rounded-xl border border-gray-100 hover:bg-gray-50 transition-colors group">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-10 h-10 rounded-lg bg-red-50 text-red-500 flex items-center justify-center shrink-0 group-hover:bg-red-100 transition-colors">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs font-bold text-gray-900 truncate">{{ $doc->file_name }}</p>
                                            <p class="text-[9px] font-medium text-gray-400 uppercase">PDF / Doc</p>
                                        </div>
                                    </div>
                                    <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            @else
                <div class="bg-white rounded-2xl p-8 text-center shadow-sm border border-gray-100">
                    <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-300">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <h3 class="text-sm font-black text-gray-900 mb-1">Belum Ada Laporan Realisasi</h3>
                    <p class="text-xs font-medium text-gray-500 leading-relaxed max-w-[200px] mx-auto">Kunjungan belum dilaksanakan atau form laporan realisasi belum diisi oleh pendamping.</p>
                </div>
            @endif
        </div>
        
        <!-- Image Zoom Modal -->
        <div x-show="isImageModalOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/95 backdrop-blur-sm p-4" x-cloak>
            <button @click="isImageModalOpen = false" class="absolute top-4 right-4 w-10 h-10 bg-white/20 hover:bg-white/30 rounded-full flex items-center justify-center text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
            <img :src="modalImage" class="max-w-full max-h-full object-contain rounded-lg" @click.away="isImageModalOpen = false">
        </div>

        <!-- Delete Modal -->
        <div x-show="showDeleteModal" style="display: none;" class="fixed inset-0 z-[100] flex items-center justify-center bg-black/60 backdrop-blur-sm p-4" x-cloak>
            <div @click.away="showDeleteModal = false" x-show="showDeleteModal" x-transition.opacity.duration.300ms class="bg-white w-full max-w-sm rounded-[2rem] p-6 shadow-2xl relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-32 bg-gradient-to-b from-red-50 to-white pointer-events-none"></div>
                
                <div class="relative text-center">
                    <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-5 border-4 border-white shadow-lg">
                        <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </div>
                    
                    <h3 class="text-xl font-black text-gray-900 mb-2 tracking-tight">Hapus Kunjungan?</h3>
                    <p class="text-[13px] font-bold text-gray-500 mb-8 leading-relaxed px-4">
                        Data rencana kunjungan ini akan dihapus permanen dan tidak dapat dikembalikan.
                    </p>
                    
                    <div class="flex gap-3">
                        <button @click="showDeleteModal = false" type="button" class="flex-1 py-3.5 bg-gray-50 text-gray-700 rounded-2xl text-sm font-black hover:bg-gray-100 transition-colors">
                            Batal
                        </button>
                        <form action="{{ route('home-visits.destroy', $homeVisit->id) }}" method="POST" class="flex-1 m-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full h-full py-3.5 bg-red-500 text-white rounded-2xl text-sm font-black hover:bg-red-600 transition-colors shadow-lg shadow-red-500/30">
                                Ya, Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
