@php
    $currentTab = request()->get('tab', 'pelanggaran');
@endphp
<div class="flex items-center gap-2 mb-6 border-b border-gray-100 pb-px overflow-x-auto">
    <a href="{{ route('reports.discipline', ['tab' => 'pelanggaran', 'start_date' => request('start_date'), 'end_date' => request('end_date'), 'class_id' => request('class_id')]) }}"
        class="inline-flex items-center gap-2 px-5 py-3 rounded-t-2xl text-xs sm:text-sm font-black whitespace-nowrap transition-all {{ $currentTab === 'pelanggaran' ? 'bg-rose-50 text-rose-700 border-b-2 border-rose-600' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50' }}">
        <svg class="w-4 h-4 {{ $currentTab === 'pelanggaran' ? 'text-rose-600' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        <span>Data Pelanggaran</span>
    </a>
    <a href="{{ route('reports.discipline', ['tab' => 'sanksi', 'start_date' => request('start_date'), 'end_date' => request('end_date'), 'class_id' => request('class_id')]) }}"
        class="inline-flex items-center gap-2 px-5 py-3 rounded-t-2xl text-xs sm:text-sm font-black whitespace-nowrap transition-all {{ in_array($currentTab, ['sanksi', 'pembinaan']) ? 'bg-amber-50 text-amber-700 border-b-2 border-amber-600' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50' }}">
        <svg class="w-4 h-4 {{ in_array($currentTab, ['sanksi', 'pembinaan']) ? 'text-amber-600' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
        <span>Data Pembinaan & Sanksi</span>
    </a>
</div>
