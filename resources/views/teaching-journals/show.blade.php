<x-app-layout>
    <x-slot name="title">Detail Jurnal Mengajar</x-slot>

    <div class="p-5 pt-4 relative">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-4">
                <a href="{{ route('teaching-journals.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div>
                    <h2 class="text-2xl font-black text-gray-900 tracking-tight">Detail Jurnal Mengajar</h2>
                    <p class="text-[11px] font-bold text-gray-500 mt-0.5 uppercase tracking-wider">Informasi KBM dan Absensi</p>
                </div>
            </div>
            
            <div class="flex items-center gap-2">
                <a href="{{ route('teaching-journals.export-pdf', $teachingJournal->id) }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-red-50 border border-red-100 text-red-600 rounded-2xl text-sm font-black hover:bg-red-100 transition-colors shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Export PDF
                </a>
                @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('administrator') || $teachingJournal->teacher_id == (auth()->user()->teacher->id ?? null))
                    <a href="{{ route('teaching-journals.edit', $teachingJournal->id) }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-white border border-gray-200 text-gray-700 rounded-2xl text-sm font-black hover:bg-gray-50 transition-colors shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        Edit Jurnal
                    </a>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Kolom Kiri -->
            <div class="lg:col-span-8 space-y-6">
                <!-- Header Card -->
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 flex flex-col md:flex-row md:items-start justify-between gap-4">
                    <div class="flex items-start gap-4">
                        <div class="w-14 h-14 bg-purple-600 rounded-2xl flex items-center justify-center text-white shrink-0 shadow-md shadow-purple-500/20">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-black text-gray-900">{{ $teachingJournal->subject->name ?? '-' }}</h3>
                            <p class="text-sm font-bold text-gray-500 mt-1">{{ $teachingJournal->classRoom->name ?? '-' }}</p>
                            <p class="text-xs font-medium text-gray-400 mt-0.5">Guru: {{ $teachingJournal->teacher->user->name ?? '-' }}</p>
                        </div>
                    </div>
                    <div class="text-right md:min-w-max">
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-purple-50 text-purple-700 font-bold text-xs border border-purple-100">
                            {{ \Carbon\Carbon::parse($teachingJournal->date)->translatedFormat('l, d F Y') }}
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <div class="mt-2 space-y-0.5 text-right">
                            <p class="text-[11px] font-black text-gray-500 uppercase tracking-wider">Jam ke-{{ $teachingJournal->timeSlot->sequence ?? '-' }}</p>
                            @if($teachingJournal->timeSlot)
                                <p class="text-xs font-bold text-gray-400">{{ \Carbon\Carbon::parse($teachingJournal->timeSlot->start_time)->format('H.i') }} - {{ \Carbon\Carbon::parse($teachingJournal->timeSlot->end_time)->format('H.i') }} WIB</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Kompetensi Dasar & Standar Kompetensi -->
                @if($teachingJournal->standar_kompetensi || $teachingJournal->kompetensi_dasar)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @if($teachingJournal->standar_kompetensi)
                            <div class="bg-blue-50/30 p-5 rounded-3xl border border-blue-100/50">
                                <div class="flex items-center gap-2 mb-3">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                    <h4 class="text-[11px] font-black text-blue-800 uppercase tracking-wider">Standar Kompetensi</h4>
                                </div>
                                <p class="text-sm font-medium text-gray-600 leading-relaxed">{{ $teachingJournal->standar_kompetensi }}</p>
                            </div>
                        @endif
                        @if($teachingJournal->kompetensi_dasar)
                            <div class="bg-indigo-50/30 p-5 rounded-3xl border border-indigo-100/50">
                                <div class="flex items-center gap-2 mb-3">
                                    <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                                    <h4 class="text-[11px] font-black text-indigo-800 uppercase tracking-wider">Kompetensi Dasar</h4>
                                </div>
                                <p class="text-sm font-medium text-gray-600 leading-relaxed">{{ $teachingJournal->kompetensi_dasar }}</p>
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Materi Pembelajaran -->
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        <h4 class="text-[12px] font-black text-gray-800 uppercase tracking-wider">Materi Pembelajaran</h4>
                    </div>
                    <div class="bg-emerald-50/50 p-5 rounded-3xl border border-emerald-100/50">
                        <p class="text-sm font-medium text-gray-700 leading-relaxed whitespace-pre-line">{{ $teachingJournal->materi }}</p>
                    </div>
                </div>

                <!-- Catatan Tambahan -->
                @if($teachingJournal->catatan)
                    <div>
                        <div class="flex items-center gap-2 mb-4">
                            <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            <h4 class="text-[12px] font-black text-gray-800 uppercase tracking-wider">Catatan Tambahan</h4>
                        </div>
                        <div class="bg-gray-50 p-5 rounded-3xl border border-gray-100 text-sm font-medium text-gray-600 whitespace-pre-line">
                            {{ $teachingJournal->catatan }}
                        </div>
                    </div>
                @endif

                <!-- Lampiran -->
                @php $assignment = $teachingJournal->assignments->first(); @endphp
                @if($assignment && $assignment->attachment_path)
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                            <h4 class="text-[12px] font-black text-gray-800 uppercase tracking-wider">Lampiran / Dokumen</h4>
                        </div>
                        <a href="{{ Storage::url($assignment->attachment_path) }}" target="_blank" class="text-xs font-bold text-teal-600 bg-teal-50 px-3 py-1.5 rounded-xl flex items-center gap-1 hover:bg-teal-100 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            Lihat Dokumen
                        </a>
                    </div>
                    
                    <div class="flex gap-3">
                        <div class="bg-gray-50 border border-gray-100 p-3 rounded-2xl flex items-center gap-3">
                            <div class="w-10 h-10 bg-red-100 text-red-600 rounded-xl flex items-center justify-center font-black text-xs">DOC</div>
                            <div>
                                <p class="text-xs font-bold text-gray-800 truncate max-w-[150px]">Lampiran_Tugas</p>
                                <p class="text-[10px] text-gray-400 font-medium">1 Dokumen</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Rekap Absensi -->
                <div>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4 mt-8">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            <h4 class="text-[12px] font-black text-gray-800 uppercase tracking-wider">Rekap Absensi Kelas</h4>
                        </div>
                        <div class="flex flex-wrap gap-2 text-[10px] font-black uppercase tracking-wider">
                            @php
                                $hadir = $teachingJournal->attendances->where('status', 'hadir')->count();
                                $izin = $teachingJournal->attendances->where('status', 'izin')->count();
                                $sakit = $teachingJournal->attendances->where('status', 'sakit')->count();
                                $alpa = $teachingJournal->attendances->where('status', 'alpa')->count();
                            @endphp
                            <span class="px-2.5 py-1.5 rounded-lg bg-emerald-50 text-emerald-600">{{ $hadir }} Hadir</span>
                            <span class="px-2.5 py-1.5 rounded-lg bg-blue-50 text-blue-600">{{ $izin }} Izin</span>
                            <span class="px-2.5 py-1.5 rounded-lg bg-amber-50 text-amber-600">{{ $sakit }} Sakit</span>
                            <span class="px-2.5 py-1.5 rounded-lg bg-red-50 text-red-600">{{ $alpa }} Alpha</span>
                        </div>
                    </div>
                    
                    <div class="flex flex-col border border-gray-100 rounded-2xl overflow-hidden">
                        @foreach($teachingJournal->attendances->sortBy('student.full_name') as $attendance)
                            <div class="flex items-center justify-between p-3 {{ $loop->even ? 'bg-gray-50/50' : 'bg-white' }} border-b border-gray-50 last:border-0 hover:bg-gray-50 transition-colors">
                                <div class="flex items-center gap-3">
                                    <div class="text-xs font-bold text-gray-400 w-5">{{ $loop->iteration }}.</div>
                                    <p class="text-xs font-black text-gray-800">{{ $attendance->student->full_name ?? '-' }}</p>
                                </div>
                                <div class="shrink-0 text-[10px] font-black uppercase tracking-wider px-2.5 py-1 rounded-lg
                                    @if($attendance->status == 'hadir') bg-emerald-50 text-emerald-600 
                                    @elseif($attendance->status == 'izin') bg-blue-50 text-blue-600 
                                    @elseif($attendance->status == 'sakit') bg-amber-50 text-amber-600 
                                    @else bg-red-50 text-red-600 @endif">
                                    {{ $attendance->status }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Sidebar Kanan -->
            <div class="lg:col-span-4 space-y-6">
                <!-- Penugasan -->
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-50 flex items-center gap-3">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                        <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider">Penugasan</h3>
                    </div>
                    <div class="p-6">
                        @if($assignment)
                            <div class="space-y-6">
                                <div>
                                    <div class="flex items-center gap-2 mb-1.5">
                                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        <h4 class="text-[11px] font-black text-gray-800 uppercase tracking-wider">Tugas Diberikan</h4>
                                    </div>
                                    <p class="text-sm font-medium text-gray-600 pl-6">{{ $assignment->title }}</p>
                                </div>
                                
                                @if($assignment->due_date)
                                <div>
                                    <div class="flex items-center gap-2 mb-1.5">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        <h4 class="text-[11px] font-black text-gray-800 uppercase tracking-wider">Batas Pengumpulan</h4>
                                    </div>
                                    <p class="text-sm font-bold text-emerald-600 pl-6">{{ \Carbon\Carbon::parse($assignment->due_date)->translatedFormat('l, d F Y') }}</p>
                                </div>
                                @endif
                            </div>
                        @else
                            <p class="text-xs font-bold text-gray-400 italic">Tidak ada tugas.</p>
                        @endif
                    </div>
                </div>

                <!-- Informasi Kelas -->
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-50 flex items-center gap-3">
                        <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider">Informasi Kelas</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4 text-sm">
                            <div class="flex justify-between items-center pb-3 border-b border-gray-50">
                                <span class="font-bold text-gray-500 text-xs">Kelas</span>
                                <span class="font-black text-gray-800 text-xs">{{ $teachingJournal->classRoom->name ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between items-center pb-3 border-b border-gray-50">
                                <span class="font-bold text-gray-500 text-xs">Jumlah Siswa</span>
                                <span class="font-black text-gray-800 text-xs">{{ $teachingJournal->attendances->count() }} Siswa</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Riwayat Update -->
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-50 flex items-center gap-3">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider">Riwayat Update</h3>
                    </div>
                    <div class="p-6">
                        <div class="relative pl-6 border-l-2 border-gray-100 space-y-6">
                            <div class="relative">
                                <div class="absolute -left-[29px] top-1 w-3 h-3 bg-white border-2 border-gray-300 rounded-full"></div>
                                <h4 class="text-[11px] font-black text-gray-800 uppercase tracking-wider">Dibuat oleh</h4>
                                <p class="text-sm text-gray-600 mt-1">{{ $teachingJournal->teacher->user->name ?? '-' }}</p>
                                <p class="text-[10px] font-bold text-gray-400 mt-0.5">{{ $teachingJournal->created_at->translatedFormat('d M Y, H:i WIB') }}</p>
                            </div>
                            <div class="relative">
                                <div class="absolute -left-[29px] top-1 w-3 h-3 bg-white border-2 border-purple-400 rounded-full"></div>
                                <h4 class="text-[11px] font-black text-gray-800 uppercase tracking-wider">Terakhir diupdate</h4>
                                <p class="text-sm text-gray-600 mt-1">{{ $teachingJournal->teacher->user->name ?? '-' }}</p>
                                <p class="text-[10px] font-bold text-gray-400 mt-0.5">{{ $teachingJournal->updated_at->translatedFormat('d M Y, H:i WIB') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
