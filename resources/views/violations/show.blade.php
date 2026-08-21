<x-app-layout>
    <div class="p-5 pt-4">
        <!-- Header -->
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('violations.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Detail Pelanggaran</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">Lihat Catatan Pelanggaran</p>
            </div>
        </div>

        <div class="space-y-5 mb-24">
            <!-- Status Badge -->
            <div class="flex items-center gap-2">
                @php
                    $statusMap = [
                        'tercatat' => ['label' => 'Tercatat', 'class' => 'bg-blue-100 text-blue-700'],
                        'diverifikasi' => ['label' => 'Diverifikasi', 'class' => 'bg-amber-100 text-amber-700'],
                        'ditindaklanjuti' => ['label' => 'Ditindaklanjuti', 'class' => 'bg-emerald-100 text-emerald-700'],
                    ];
                    $status = $statusMap[$violation->status] ?? ['label' => ucfirst($violation->status), 'class' => 'bg-gray-100 text-gray-700'];
                @endphp
                <span class="px-3 py-1 rounded-xl text-[10px] font-black uppercase tracking-wide {{ $status['class'] }}">{{ $status['label'] }}</span>
            </div>

            <!-- Student Info -->
            <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 p-6">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-full bg-blue-100 flex items-center justify-center shrink-0">
                        <span class="text-blue-700 font-black text-xl">{{ strtoupper(substr($violation->student->full_name ?? '?', 0, 1)) }}</span>
                    </div>
                    <div>
                        <p class="text-sm font-black text-gray-900">{{ $violation->student->full_name ?? '-' }}</p>
                        <p class="text-[11px] font-bold text-gray-500 mt-0.5">{{ $violation->student->classRoom->name ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- Detail Card -->
            <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 space-y-4">
                    <!-- Tanggal -->
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-black text-gray-500 uppercase tracking-wider">Tanggal</span>
                        <span class="text-sm font-black text-gray-900">{{ $violation->date->format('d M Y') }}</span>
                    </div>
                    <div class="border-t border-gray-100"></div>

                    <!-- Kategori -->
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-black text-gray-500 uppercase tracking-wider">Kategori</span>
                        <span class="text-sm font-black text-gray-900">{{ $violation->category->name ?? '-' }}</span>
                    </div>
                    <div class="border-t border-gray-100"></div>

                    <!-- Keparahan -->
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-black text-gray-500 uppercase tracking-wider">Keparahan</span>
                        @php
                            $severityClass = match(strtolower($violation->category->severity ?? '')) {
                                'ringan' => 'bg-emerald-100 text-emerald-700',
                                'sedang' => 'bg-amber-100 text-amber-700',
                                'berat' => 'bg-red-100 text-red-700',
                                default => 'bg-gray-100 text-gray-700'
                            };
                        @endphp
                        <span class="px-3 py-1 rounded-xl text-[10px] font-black uppercase tracking-wide {{ $severityClass }}">{{ ucfirst($violation->category->severity ?? '-') }}</span>
                    </div>
                    <div class="border-t border-gray-100"></div>

                    <!-- Poin -->
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-black text-gray-500 uppercase tracking-wider">Poin Dipotong</span>
                        <span class="text-sm font-black text-red-600">-{{ $violation->point_deducted }} pts</span>
                    </div>
                    <div class="border-t border-gray-100"></div>

                    <!-- Pelapor -->
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-black text-gray-500 uppercase tracking-wider">Dilaporkan Oleh</span>
                        <span class="text-sm font-black text-gray-900">{{ $violation->reporter->name ?? '-' }}</span>
                    </div>

                    @if ($violation->description)
                        <div class="border-t border-gray-100"></div>
                        <div>
                            <span class="text-[11px] font-black text-gray-500 uppercase tracking-wider block mb-2">Deskripsi</span>
                            <p class="text-sm font-bold text-gray-700 leading-relaxed bg-gray-50 rounded-xl p-4">{{ $violation->description }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Images -->
            @if ($violation->images->isNotEmpty())
                <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6">
                        <span class="text-[11px] font-black text-gray-500 uppercase tracking-wider block mb-3">Bukti Foto ({{ $violation->images->count() }})</span>
                        <div class="grid grid-cols-3 gap-2">
                            @foreach ($violation->images as $img)
                                <div class="aspect-square rounded-xl overflow-hidden border border-gray-200">
                                    <img src="{{ Storage::disk('public')->url($img->image_path) }}" alt="Bukti" class="w-full h-full object-cover cursor-pointer hover:scale-105 transition-transform">
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- Actions -->
            <div class="flex gap-3">
                <a href="{{ route('violations.edit', $violation) }}" class="flex-1 bg-purple-600 text-white rounded-2xl py-4 text-sm font-black text-center shadow-lg shadow-purple-500/30 hover:bg-purple-700 transition-colors">
                    Edit Pelanggaran
                </a>
                <a href="{{ route('violations.index') }}" class="flex-1 bg-gray-100 text-gray-700 rounded-2xl py-4 text-sm font-black text-center hover:bg-gray-200 transition-colors">
                    Kembali
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
