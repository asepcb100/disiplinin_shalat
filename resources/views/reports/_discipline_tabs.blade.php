@php
    $currentTab = request()->get('tab', 'pelanggaran');
@endphp
<div class="flex items-center gap-2 mb-6 border-b border-gray-100 pb-px">
    <a href="{{ route('reports.discipline', ['tab' => 'pelanggaran', 'start_date' => request('start_date'), 'end_date' => request('end_date'), 'class_id' => request('class_id')]) }}"
        class="px-5 py-3 rounded-t-2xl text-sm font-black transition-all {{ $currentTab === 'pelanggaran' ? 'bg-rose-50 text-rose-700 border-b-2 border-rose-600' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50' }}">
        Data Pelanggaran
    </a>
    <a href="{{ route('reports.discipline', ['tab' => 'sanksi', 'start_date' => request('start_date'), 'end_date' => request('end_date'), 'class_id' => request('class_id')]) }}"
        class="px-5 py-3 rounded-t-2xl text-sm font-black transition-all {{ $currentTab === 'sanksi' ? 'bg-amber-50 text-amber-700 border-b-2 border-amber-600' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50' }}">
        Data Pembinaan (Sanksi)
    </a>
</div>
