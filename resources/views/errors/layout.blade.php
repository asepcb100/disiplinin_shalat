<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $code ?? 'Error' }} - {{ config('app.name', 'Disiplin.in') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=nunito:400,500,600,700,800,900&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .error-gradient { background: linear-gradient(135deg, #7c3aed 0%, #4f46e5 50%, #4338ca 100%); }
        .error-code-gradient {
            background: linear-gradient(135deg, rgba(124,58,237,0.1) 0%, rgba(79,70,229,0.1) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
    </style>
</head>
<body class="font-sans antialiased text-gray-900 bg-gray-50 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md text-center">
        {{-- Decorative top blob --}}
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-96 h-96 bg-purple-400/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 right-0 w-64 h-64 bg-indigo-400/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10">
            {{-- Brand --}}
            <h1 class="text-2xl font-black text-gray-900 mb-8">
                Disiplin<span class="text-purple-600">.in</span>
            </h1>

            {{-- Error Code --}}
            <div class="mb-6">
                <span class="text-[120px] sm:text-[160px] font-black leading-none error-code-gradient select-none">
                    {{ $code ?? '500' }}
                </span>
            </div>

            {{-- Title --}}
            <h2 class="text-xl font-black text-gray-900 tracking-tight mb-3">
                {{ $title ?? 'Terjadi Kesalahan' }}
            </h2>

            {{-- Description --}}
            <p class="text-sm font-bold text-gray-400 mb-10 leading-relaxed max-w-sm mx-auto">
                {{ $description ?? 'Sepertinya ada yang tidak beres. Silakan coba lagi nanti.' }}
            </p>

            {{-- Action Buttons --}}
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="{{ $actionUrl ?? url('/') }}"
                   class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-3.5 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-extrabold uppercase tracking-[0.12em] text-xs rounded-xl shadow-lg shadow-purple-600/25 transition-all">
                    {{ $actionText ?? 'Kembali' }}
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
                @if(!empty($secondaryUrl))
                    <a href="{{ $secondaryUrl }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-3.5 bg-white border-2 border-gray-200 hover:border-purple-300 text-gray-600 hover:text-purple-700 font-extrabold uppercase tracking-[0.12em] text-xs rounded-xl transition-all">
                        {{ $secondaryText ?? '' }}
                    </a>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
