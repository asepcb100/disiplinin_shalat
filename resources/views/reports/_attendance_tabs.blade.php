@php
    $currentTab = request()->get('tab', 'global');
@endphp
<div class="flex items-center gap-2 mb-6 border-b border-gray-100 pb-px overflow-x-auto">
    <a href="{{ route('reports.attendance', ['tab' => 'global', 'month' => request('month'), 'year' => request('year'), 'start_date' => request('start_date'), 'end_date' => request('end_date'), 'class_id' => request('class_id')]) }}"
        class="px-5 py-3 rounded-t-2xl text-sm font-black whitespace-nowrap transition-all {{ $currentTab === 'global' ? 'bg-purple-50 text-purple-700 border-b-2 border-purple-600' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50' }}">
        Rekap Gabungan
    </a>
    <a href="{{ route('reports.attendance', ['tab' => 'manual', 'month' => request('month'), 'year' => request('year'), 'start_date' => request('start_date'), 'end_date' => request('end_date'), 'class_id' => request('class_id')]) }}"
        class="px-5 py-3 rounded-t-2xl text-sm font-black transition-all {{ $currentTab === 'manual' ? 'bg-purple-50 text-purple-700 border-b-2 border-purple-600' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50' }}">
        Manual
    </a>
    <a href="{{ route('reports.attendance', ['tab' => 'rfid', 'month' => request('month'), 'year' => request('year'), 'start_date' => request('start_date'), 'end_date' => request('end_date'), 'class_id' => request('class_id')]) }}"
        class="px-5 py-3 rounded-t-2xl text-sm font-black transition-all {{ $currentTab === 'rfid' ? 'bg-purple-50 text-purple-700 border-b-2 border-purple-600' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50' }}">
        RFID (Gerbang)
    </a>
    <a href="{{ route('reports.attendance', ['tab' => 'qr', 'month' => request('month'), 'year' => request('year'), 'start_date' => request('start_date'), 'end_date' => request('end_date'), 'class_id' => request('class_id')]) }}"
        class="px-5 py-3 rounded-t-2xl text-sm font-black transition-all {{ $currentTab === 'qr' ? 'bg-purple-50 text-purple-700 border-b-2 border-purple-600' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50' }}">
        Scan QR
    </a>
    <a href="{{ route('reports.attendance', ['tab' => 'gps', 'month' => request('month'), 'year' => request('year'), 'start_date' => request('start_date'), 'end_date' => request('end_date'), 'class_id' => request('class_id')]) }}"
        class="px-5 py-3 rounded-t-2xl text-sm font-black transition-all {{ $currentTab === 'gps' ? 'bg-purple-50 text-purple-700 border-b-2 border-purple-600' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50' }}">
        GPS
    </a>
    <a href="{{ route('reports.attendance', ['tab' => 'ekskul', 'month' => request('month'), 'year' => request('year'), 'start_date' => request('start_date'), 'end_date' => request('end_date'), 'class_id' => request('class_id')]) }}"
        class="px-5 py-3 rounded-t-2xl text-sm font-black transition-all {{ $currentTab === 'ekskul' ? 'bg-purple-50 text-purple-700 border-b-2 border-purple-600' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50' }}">
        Ekstrakurikuler
    </a>
</div>
