@extends('errors.layout')

@section('content')
    @php
        $code = '419';
        $title = 'Sesi Telah Habis';
        $description = 'Halaman ini kedaluwarsa karena aktivitas tanpa konfirmasi keamanan (CSRF). Silakan coba lagi.';
        $actionText = 'Coba Lagi';
        $actionUrl = url()->previous(route('login'));
    @endphp
@endsection
