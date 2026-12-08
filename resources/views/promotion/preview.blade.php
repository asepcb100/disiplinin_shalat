<x-app-layout>
    @php
        $badges = [
            'promote' => 'inline-flex px-2 py-1 text-xs font-semibold leading-5 text-green-800 bg-green-100 rounded-full',
            'retain' => 'inline-flex px-2 py-1 text-xs font-semibold leading-5 text-yellow-800 bg-yellow-100 rounded-full',
            'transfer' => 'inline-flex px-2 py-1 text-xs font-semibold leading-5 text-blue-800 bg-blue-100 rounded-full',
            'exit' => 'inline-flex px-2 py-1 text-xs font-semibold leading-5 text-gray-800 bg-gray-100 rounded-full',
        ];
        $labels = ['promote' => 'Naik', 'retain' => 'Ulang', 'transfer' => 'Pindah', 'exit' => 'Keluar'];
        $unassigned = collect($rows)
            ->whereNull('target_class')
            ->where('action', '!=', 'exit')
            ->count();
    @endphp

    <div class="p-5 pt-4">
        <div class="flex items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Preview Promosi Semester</h2>
                <p class="text-xs text-gray-500 font-medium">{{ $period->name }} &rarr; {{ $target->name }}</p>
            </div>
            <div class="flex gap-2">
                <button type="button" onclick="window.close()"
                    class="px-4 py-2 text-xs font-bold bg-white text-gray-700 border border-gray-200 rounded-xl hover:bg-gray-100">
                    Tutup
                </button>
                <button type="button" onclick="confirmPromotion()"
                    class="px-4 py-2 text-xs font-bold bg-blue-600 text-white rounded-xl hover:bg-blue-700">
                    Konfirmasi &amp; Eksekusi
                </button>
            </div>
        </div>

        <div class="mb-4 grid grid-cols-4 gap-3">
            <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-3">
                <div class="text-2xl font-black text-emerald-800">{{ $counts['promote'] }}</div>
                <div class="text-xs font-semibold text-emerald-700">Naik Kelas</div>
            </div>
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-3">
                <div class="text-2xl font-black text-amber-800">{{ $counts['retain'] }}</div>
                <div class="text-xs font-semibold text-amber-700">Tidak Naik</div>
            </div>
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-3">
                <div class="text-2xl font-black text-blue-800">{{ $counts['transfer'] }}</div>
                <div class="text-xs font-semibold text-blue-700">Pindah Kelas</div>
            </div>
            <div class="bg-gray-100 border border-gray-200 rounded-xl p-3">
                <div class="text-2xl font-black text-gray-800">{{ $counts['exit'] }}</div>
                <div class="text-xs font-semibold text-gray-700">Keluar/Lulus</div>
            </div>
        </div>

        @if ($unassigned > 0)
            <div class="mb-4 p-4 bg-amber-50 border border-amber-200 rounded-xl text-amber-800 text-sm font-semibold">
                {{ $unassigned }} siswa tidak punya kelas tujuan. Buat kelas untuk grade/jurusan yang sesuai di
                {{ $target->semester }}, atau pindahkan siswanya secara manual setelah promosi.
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase">NIS</th>
                        <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase">Nama</th>
                        <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase">Kelas Asal</th>
                        <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase">Aksi</th>
                        <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase">Kelas Tujuan</th>
                        <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($rows as $row)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-xs text-gray-900 font-mono">{{ $row['student']->nis }}</td>
                            <td class="px-4 py-3 text-sm font-semibold text-gray-900">{{ $row['student']->full_name }}</td>
                            <td class="px-4 py-3 text-xs text-gray-600">{{ $row['source_class']?->name ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <span class="{{ $badges[$row['action']] ?? $badges['promote'] }}">
                                    {{ $labels[$row['action']] ?? $row['action'] }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-xs text-gray-600">
                                @if ($row['action'] === 'exit')
                                    —
                                @else
                                    {{ $row['target_class']?->name ?? 'Belum ditentukan' }}
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs text-gray-500">{{ $row['notes'] ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-sm text-gray-500">
                                Tidak ada siswa pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
        <script>
            function confirmPromotion() {
                const openerForm = window.opener?.document?.getElementById('promotionForm');

                if (!openerForm) {
                    window.close();
                    return;
                }

                openerForm.submit();
            }
        </script>
    @endpush
</x-app-layout>
