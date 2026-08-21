@extends('errors.layout')

@section('content')
    @php
        $code = '503';
        $title = 'Sementara Tidak Tersedia';
        $description = 'Sistem sedang dalam pemeliharaan atau sedang menanggung beban berlebih. Silakan coba beberapa menit lagi.';
        $actionText = 'Coba Lagi';
        $actionUrl = url()->previous(route('login'));
    @endphp
@endsection
