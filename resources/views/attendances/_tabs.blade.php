@php
    $currentTab = request()->get('tab', 'manual');
@endphp
<div class="flex items-center gap-2 mb-6 overflow-x-auto pb-1 -mx-1 px-1">
    <a href="{{ route('attendances.index', ['tab' => 'manual']) }}"
        class="px-4 py-2.5 rounded-2xl text-xs font-black transition-all whitespace-nowrap {{ $currentTab === 'manual' ? 'bg-purple-600 text-white shadow-lg shadow-purple-500/25' : 'bg-white text-gray-600 border border-gray-100 hover:border-purple-200 hover:text-purple-600' }}">
        Absensi Manual
    </a>
    <a href="{{ route('attendances.index', ['tab' => 'rfid']) }}"
        class="px-4 py-2.5 rounded-2xl text-xs font-black transition-all whitespace-nowrap {{ $currentTab === 'rfid' ? 'bg-purple-600 text-white shadow-lg shadow-purple-500/25' : 'bg-white text-gray-600 border border-gray-100 hover:border-purple-200 hover:text-purple-600' }}">
        RFID (Gerbang)
    </a>
    <a href="{{ route('attendances.index', ['tab' => 'ekskul']) }}"
        class="px-4 py-2.5 rounded-2xl text-xs font-black transition-all whitespace-nowrap {{ $currentTab === 'ekskul' ? 'bg-purple-600 text-white shadow-lg shadow-purple-500/25' : 'bg-white text-gray-600 border border-gray-100 hover:border-purple-200 hover:text-purple-600' }}">
        Ekstrakurikuler
    </a>
</div>