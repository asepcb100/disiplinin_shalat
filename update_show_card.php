<?php

$sourceFile = 'f:\\Laravel\\jadwal\\resources\\views\\students\\show.blade.php';
$targetFile = 'f:\\Laravel\\jadwal\\resources\\views\\student-cards\\show.blade.php';

$sourceContent = file_get_contents($sourceFile);

// Extract the summary card + subtabs
preg_match('/<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-6">(.*?)<\/div>\s*<!-- End of Summary Card -->/s', $sourceContent, $summaryMatch);
$summaryCard = $summaryMatch[0];

// Update sub-tabs to default to 'kartu' and rename
$summaryCard = str_replace(
    'infoTab = \'informasi\'',
    'infoTab = \'detail\'',
    $summaryCard
);
$summaryCard = str_replace(
    'infoTab === \'informasi\'',
    'infoTab === \'detail\'',
    $summaryCard
);
$summaryCard = str_replace(
    '>Informasi</button>',
    '>Detail & Status</button>',
    $summaryCard
);
$summaryCard = str_replace(
    'infoTab === \'detail\' ? \'border-b-2',
    'infoTab === \'detail\' ? \'border-b-2',
    $summaryCard
);

// Extract the template rendering section
preg_match('/<div x-show="infoTab === \'kartu\'" style="display: none;" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-6 p-5"(.*?)<!-- End of Kartu Digital Content -->/s', $sourceContent, $cardMatch);
$cardContent = $cardMatch[0];

// Fix fake QR code in T1 (QR Utama)
$cardContent = preg_replace(
    '/<div style="width:100%;height:100%;border-radius:4px;position:relative;overflow:hidden;">.*?<\/div>/s',
    '<div style="width:100%;height:100%;border-radius:4px;position:relative;overflow:hidden;display:flex;align-items:center;justify-content:center;">
        {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(65)->margin(0)->generate($studentCard->rfid_uid) !!}
    </div>',
    $cardContent,
    1 // Only the first one (T1)
);

// Fix fake QR code in T2 and T3 (Mini QR and Signature replacement QR)
$cardContent = preg_replace(
    '/<div style="width:100%;height:100%;position:relative;overflow:hidden;border-radius:[23]px;">.*?<\/div>/s',
    '<div style="width:100%;height:100%;position:relative;overflow:hidden;border-radius:3px;display:flex;align-items:center;justify-content:center;">
        {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(50)->margin(0)->generate($studentCard->rfid_uid) !!}
    </div>',
    $cardContent
);

// Remove the download button from the card view since it's already in the header
$cardContent = preg_replace('/<a href="\{\{ route\(\'students\.print-card\'.*?<\/a>/s', '', $cardContent);


$newContent = <<<BLADE
<x-app-layout>
    <div class="p-5 pt-4">
        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('student-cards.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-indigo-600 hover:border-indigo-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div class="flex-1">
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Detail Kartu Pelajar</h2>
                <p class="text-[11px] font-bold text-gray-500 mt-0.5 uppercase tracking-wider">{{ \$studentCard->card_number }}</p>
            </div>
            
            <a href="{{ route('student-cards.print', \$studentCard->id) }}" target="_blank" class="bg-indigo-600 text-white px-4 py-2 rounded-xl text-xs font-black flex items-center gap-2 hover:bg-indigo-700 transition-colors shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span class="hidden sm:inline">Cetak Kartu</span>
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 shadow-sm text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @php
            \$student = \$studentCard->student;
            \$schoolName = strtoupper(\$schoolProfile->name ?? 'Nama Sekolah');
            \$npsn       = \$schoolProfile->npsn ?? '';
            \$address    = collect([\$schoolProfile->address, \$schoolProfile->city])->filter()->implode(', ');
            \$phone      = \$schoolProfile->phone ?? '';
            \$principal  = \$schoolProfile->principal_name ?? 'Kepala Sekolah';
            \$nip        = \$schoolProfile->principal_nip ?? '';
            \$hasLogo    = \$schoolProfile->logo_path && file_exists(public_path(\$schoolProfile->logo_path));
            \$hasPhoto   = \$student->photo_path && file_exists(public_path('storage/' . \$student->photo_path));
            \$studentName = strtoupper(\$student->full_name);
            \$ttl = \$student->date_of_birth ? \Carbon\Carbon::parse(\$student->date_of_birth)->translatedFormat('d M Y') : '-';
            \$rules = [
                'Wajib dibawa setiap hari sekolah',
                'Dilarang dipinjamkan kepada orang lain',
                'Jika hilang/rusak segera lapor ke sekolah',
                'Kartu ini milik sekolah & harus dikembalikan',
                'Jika ditemukan harap kembalikan ke sekolah',
            ];
        @endphp

        <!-- Main Wrapper for Tabs -->
        <div x-data="{ infoTab: 'kartu' }">
            $summaryCard

            <!-- Kartu Digital Content -->
            $cardContent

            <!-- Detail & Status Content -->
            <div x-show="infoTab === 'detail'" style="display: none;" class="space-y-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h2 class="text-lg font-black text-gray-900 mb-4 tracking-tight">Informasi Kartu</h2>
                    
                    <div class="space-y-3">
                        <div class="grid grid-cols-3 py-2 border-b border-gray-50">
                            <span class="text-[13px] text-gray-500 font-bold">Status</span>
                            <div class="col-span-2">
                                @if(\$studentCard->status == 'aktif')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[10px] font-black bg-green-100 text-green-700 uppercase tracking-widest">Aktif</span>
                                @elseif(\$studentCard->status == 'hilang')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[10px] font-black bg-red-100 text-red-700 uppercase tracking-widest">Hilang</span>
                                @elseif(\$studentCard->status == 'rusak')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[10px] font-black bg-orange-100 text-orange-700 uppercase tracking-widest">Rusak</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[10px] font-black bg-gray-100 text-gray-700 uppercase tracking-widest">Tidak Berlaku</span>
                                @endif
                            </div>
                        </div>
                        <div class="grid grid-cols-3 py-2 border-b border-gray-50">
                            <span class="text-[13px] text-gray-500 font-bold">No. Kartu</span>
                            <span class="col-span-2 text-sm font-black text-gray-900">{{ \$studentCard->card_number }}</span>
                        </div>
                        <div class="grid grid-cols-3 py-2 border-b border-gray-50">
                            <span class="text-[13px] text-gray-500 font-bold">RFID UID</span>
                            <span class="col-span-2 inline-block"><span class="text-xs font-black text-indigo-700 bg-indigo-50 px-2 py-1 rounded-md">{{ \$studentCard->rfid_uid }}</span></span>
                        </div>
                        <div class="grid grid-cols-3 py-2 border-b border-gray-50">
                            <span class="text-[13px] text-gray-500 font-bold">Diterbitkan</span>
                            <span class="col-span-2 text-sm font-bold text-gray-900">{{ \$studentCard->issued_date->format('d M Y') }} <span class="text-xs text-gray-400 font-medium ml-1">(T.A. {{ \$studentCard->academicYear->name }})</span></span>
                        </div>
                        <div class="grid grid-cols-3 py-2 border-b border-gray-50">
                            <span class="text-[13px] text-gray-500 font-bold text-red-600">Berlaku s/d</span>
                            <span class="col-span-2 text-sm font-black text-red-600">{{ \$studentCard->valid_until->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Ubah Status (Lapor Hilang/Rusak) -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h2 class="text-lg font-black text-gray-900 mb-4 tracking-tight">Ubah Status Kartu</h2>
                    <form action="{{ route('student-cards.update', \$studentCard->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Pilih Status Baru</label>
                            <select name="status" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm font-bold text-gray-700" {{ \$studentCard->status != 'aktif' ? 'disabled' : '' }}>
                                <option value="aktif" {{ \$studentCard->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="hilang" {{ \$studentCard->status == 'hilang' ? 'selected' : '' }}>Lapor Hilang</option>
                                <option value="rusak" {{ \$studentCard->status == 'rusak' ? 'selected' : '' }}>Lapor Rusak</option>
                                <option value="tidak_berlaku" {{ \$studentCard->status == 'tidak_berlaku' ? 'selected' : '' }}>Tarik/Tidak Berlaku</option>
                            </select>
                            @if(\$studentCard->status != 'aktif')
                                <p class="mt-2 text-xs font-bold text-red-500">Status tidak bisa diubah lagi karena kartu sudah berstatus {{ strtoupper(\$studentCard->status) }}.</p>
                                <input type="hidden" name="status" value="{{ \$studentCard->status }}">
                            @endif
                        </div>
                        
                        @if(\$studentCard->status == 'aktif')
                        <div class="bg-orange-50 border border-orange-100 p-4 mb-4 rounded-xl">
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-orange-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                <div>
                                    <p class="text-[11px] font-bold text-orange-800 leading-relaxed">
                                        Jika Anda mengubah status menjadi <span class="font-black text-red-600 uppercase">Hilang</span> atau <span class="font-black text-orange-600 uppercase">Rusak</span>, kartu ini akan ditolak saat di-scan di gerbang. Anda harus menerbitkan kartu baru untuk siswa ini.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-wider transition-colors shadow-sm">
                                Simpan Perubahan
                            </button>
                        </div>
                        @endif
                    </form>
                    
                    @if(\$studentCard->status != 'aktif' && !\$studentCard->replacementCard)
                        <div class="mt-6 pt-6 border-t border-gray-100">
                            <a href="{{ route('student-cards.create') }}?student_id={{ \$studentCard->student_id }}" class="block w-full text-center bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-3 rounded-xl text-xs font-black uppercase tracking-wider transition-colors shadow-sm">
                                Terbitkan Kartu Pengganti Sekarang
                            </a>
                        </div>
                    @endif
                    
                    @if(\$studentCard->replacementCard)
                        <div class="mt-6 pt-6 border-t border-gray-100">
                            <h3 class="text-xs font-black text-gray-500 uppercase tracking-widest mb-3">Telah digantikan oleh:</h3>
                            <a href="{{ route('student-cards.show', \$studentCard->replacementCard->id) }}" class="flex items-center p-3 bg-indigo-50 border border-indigo-100 rounded-xl hover:bg-indigo-100 transition-colors group">
                                <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center text-indigo-500 group-hover:scale-110 transition-transform mr-3 shadow-sm">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                                </div>
                                <div>
                                    <div class="text-sm font-black text-indigo-700">{{ \$studentCard->replacementCard->card_number }}</div>
                                    <div class="text-[10px] font-bold text-indigo-500 mt-0.5 uppercase tracking-wider">Diterbitkan: {{ \$studentCard->replacementCard->issued_date->format('d M Y') }}</div>
                                </div>
                            </a>
                        </div>
                    @endif
                    
                    @if(\$studentCard->previousCard)
                        <div class="mt-6 pt-6 border-t border-gray-100">
                            <h3 class="text-xs font-black text-gray-500 uppercase tracking-widest mb-3">Merupakan pengganti dari:</h3>
                            <a href="{{ route('student-cards.show', \$studentCard->previousCard->id) }}" class="flex items-center p-3 bg-gray-50 border border-gray-200 rounded-xl hover:bg-gray-100 transition-colors group">
                                <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center text-gray-400 group-hover:scale-110 transition-transform mr-3 shadow-sm">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <div>
                                    <div class="text-sm font-black text-gray-600">{{ \$studentCard->previousCard->card_number }}</div>
                                    <div class="text-[10px] font-bold text-gray-400 mt-0.5 uppercase tracking-wider">Status lama: {{ \$studentCard->previousCard->status }}</div>
                                </div>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
BLADE;

file_put_contents($targetFile, $newContent);
echo "Berhasil update!";
