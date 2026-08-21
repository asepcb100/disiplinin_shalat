@extends('errors.layout')

@section('content')
    @php
        $code = '500';
        $title = 'Kesalahan Server';
        $description = 'Terjadi kesalahan pada server kami. Tim teknis telah diberitahu dan sedang memperbaikinya. Silakan coba lagi nanti.';
        $actionText = 'Coba Lagi';
        $actionUrl = url()->previous(route('login'));
    @endphp
@endsection
