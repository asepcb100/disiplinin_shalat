@extends('errors.layout')

@section('content')
    @php
        $code = '404';
        $title = 'Halaman Tidak Ditemukan';
        $description = 'Halaman yang Anda cari tidak ada atau mungkin telah dipindahkan. Periksa URL atau kembali ke beranda.';
        $actionText = 'Kembali';
        $actionUrl = url('/');
        $secondaryUrl = url()->previous(route('login'));
        $secondaryText = 'Halaman Sebelumnya';
    @endphp
@endsection
