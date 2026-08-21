@php
    $currentTab = request()->get('tab', 'manual');
@endphp
<div class="flex items-center gap-2 mb-6 border-b border-gray-100 pb-px">
    <a href="{{ route('reports.attendance', ['tab' => 'manual', 'start_date' => request('start_date'), 'end_date' => request('end_date'), 'class_id' => request('class_id')]) }}"
        class="px-5 py-3 rounded-t-2xl text-sm font-black transition-all {{ $currentTab === 'manual' ? 'bg-purple-50 text-purple-700 border-b-2 border-purple-600' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50' }}">
        Manual
    </a>
    <a href="{{ route('reports.attendance', ['tab' => 'rfid', 'start_date' => request('start_date'), 'end_date' => request('end_date'), 'class_id' => request('class_id')]) }}"
        class="px-5 py-3 rounded-t-2xl text-sm font-black transition-all {{ $currentTab === 'rfid' ? 'bg-purple-50 text-purple-700 border-b-2 border-purple-600' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50' }}">
        RFID (Gerbang)
    </a>
    <a href="{{ route('reports.attendance', ['tab' => 'ekskul', 'start_date' => request('start_date'), 'end_date' => request('end_date'), 'class_id' => request('class_id')]) }}"
        class="px-5 py-3 rounded-t-2xl text-sm font-black transition-all {{ $currentTab === 'ekskul' ? 'bg-purple-50 text-purple-700 border-b-2 border-purple-600' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50' }}">
        Ekstrakurikuler
    </a>
</div>
