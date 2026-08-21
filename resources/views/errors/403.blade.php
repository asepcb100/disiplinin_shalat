@extends('errors.layout')

@section('content')
    @php
        $code = '403';
        $title = 'Akses Ditolak';
        $description = 'Anda tidak memiliki izin untuk mengakses halaman ini. Jika Anda merasa ini adalah kesalahan, silakan hubungi administrator.';
        $actionText = 'Kembali';
        $actionUrl = url()->previous(route('login'));
    @endphp
@endsection
