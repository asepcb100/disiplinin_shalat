<x-app-layout>
    <div class="p-5 pt-4">
        
        <!-- Header -->
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('schedules.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-teal-600 hover:border-teal-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Buat Jadwal Baru</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">Pilih Kelas & Tahun Ajaran</p>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden mb-24 max-w-2xl">
            <div class="p-6">
                
                @if($errors->any())
                    <div class="bg-red-50 text-red-600 p-4 rounded-2xl mb-6 text-sm font-bold border border-red-100">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <form action="{{ route('schedules.store') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <!-- Tahun Pelajaran -->
                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Tahun Pelajaran Aktif <span class="text-red-500">*</span></label>
                        <select name="academic_year_id" required class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition-all">
                            @forelse($academicYears as $year)
                                <option value="{{ $year->id }}" {{ old('academic_year_id') == $year->id ? 'selected' : '' }}>
                                    {{ $year->year_label }} - {{ $year->semester }}
                                </option>
                            @empty
                                <option value="">Tidak ada tahun ajaran aktif</option>
                            @endforelse
                        </select>
                        <p class="mt-1.5 text-xs font-bold text-gray-500">Jadwal harus terkait dengan tahun pelajaran tertentu.</p>
                    </div>

                    <!-- Kelas -->
                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Pilih Kelas <span class="text-red-500">*</span></label>
                        <select name="class_id" required class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition-all">
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($classRooms as $class)
                                <option value="{{ $class->id }}" {{ old('class_id') == $class->id ? 'selected' : '' }}>
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="pt-4 flex flex-col sm:flex-row gap-3">
                        <button type="submit" class="w-full bg-teal-600 text-white rounded-2xl py-4 text-sm font-black shadow-lg shadow-teal-500/30 hover:bg-teal-700 transition-colors">
                            Buat Draf Jadwal & Lanjut
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
