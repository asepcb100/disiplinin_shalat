<div class="bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden mb-8">
    @forelse($students as $index => $student)
        <div class="flex flex-col md:flex-row md:items-center justify-between p-4 {{ $index % 2 == 0 ? 'bg-white' : 'bg-slate-100' }} border-b border-gray-200 last:border-0 relative hover:bg-orange-50 transition-colors gap-3 md:gap-0">

            <div class="flex items-start md:items-center gap-4 flex-1 min-w-0 pr-4">
                <div class="w-10 h-10 bg-orange-100 rounded-xl flex items-center justify-center text-orange-600 shrink-0 border border-orange-200 transition-all duration-300 mt-1 md:mt-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>

                <div class="flex-1 min-w-0">
                    <h4 class="text-[14px] font-black text-gray-900 truncate">
                        {{ $student->parent_name ?? 'Tidak Ada Nama' }}
                    </h4>
                    <p class="text-[12px] font-bold text-gray-500 mt-1 truncate">
                        Siswa: <span class="text-gray-800">{{ $student->full_name }}</span> &bull; Kelas: <span class="text-indigo-600">{{ $student->classRoom ? $student->classRoom->name : '-' }}</span>
                    </p>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-2 relative z-10 shrink-0">
                @if($student->parent_phone)
                    <a href="https://wa.me/{{ preg_replace('/^08/', '628', $student->parent_phone) }}" target="_blank" title="WhatsApp Orang Tua"
                        class="w-10 h-10 bg-green-100 text-green-600 hover:bg-green-500 hover:text-white rounded-xl flex items-center justify-center transition-colors shadow-sm border border-green-200">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.888-.788-1.489-1.761-1.662-2.06-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a5.8 5.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                    </a>
                @else
                    <span class="px-3 py-1.5 bg-gray-100 text-gray-400 rounded-xl text-[10px] font-black border border-gray-200">
                        Tidak ada WA
                    </span>
                @endif
            </div>

        </div>
    @empty
        <div class="p-8 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-orange-50 mb-4">
                <svg class="w-8 h-8 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                    </path>
                </svg>
            </div>
            <h3 class="text-sm font-black text-gray-900 mb-1">Tidak ada data</h3>
            <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Data orang tua tidak ditemukan</p>
        </div>
    @endforelse
</div>
