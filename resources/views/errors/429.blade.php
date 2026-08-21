@extends('errors.layout')

@section('content')
    @php
        $code = '429';
        $title = 'Terlalu Banyak Permintaan';
        $description = 'Anda melakukan terlalu banyak permintaan dalam waktu singkat. Silakan tunggu beberapa saat sebelum mencoba lagi.';
        $actionText = 'Coba Lagi';
        $actionUrl = url()->previous(route('login'));
    @endphp
@endsection
