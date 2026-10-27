<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'Ssyork' }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600;700&family=Caveat:wght@400;600&family=Courier+Prime:wght@400;700&family=IBM+Plex+Mono:wght@400;500;600&family=Instrument+Serif:ital@0;1&family=Newsreader:ital,opsz,wght@0,6..72,300;0,6..72,400;0,6..72,500;0,6..72,600;1,6..72,300;1,6..72,400&display=swap" rel="stylesheet">

        <link rel="icon" type="image/png" href="{{ asset('images/ssyork-mark.png') }}">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="app-shell min-h-screen bg-paper">
            @include('layouts.navigation')

            <div class="min-h-screen pb-28 lg:pl-[64px]">
                <div class="mx-auto w-full max-w-[1280px] px-5 sm:px-8 lg:px-10">
                    @include('layouts.topbar')

                    <main class="pb-12">
                        @if (isset($header))
                            <div class="mb-8">
                                {{ $header }}
                            </div>
                        @endif

                        {{ $slot }}
                    </main>
                </div>
            </div>

            @include('components.audio-player')
        </div>

        @if (session('success') || session('error') || session('warning') || session('info'))
            @php
                $toastType = session('success') ? 'success' : (session('error') ? 'error' : (session('warning') ? 'warning' : 'info'));
                $toastMessage = session($toastType);
                $toastAccent = [
                    'success' => 'text-moss',
                    'error' => 'text-clay',
                    'warning' => 'text-mustard-dark',
                    'info' => 'text-prussian',
                ][$toastType];
            @endphp
            <div id="flash-message" class="fixed right-5 top-5 z-[80] max-w-sm translate-x-[130%] transition-transform duration-300">
                <div class="flex items-stretch border border-ink/40 bg-paper-4 shadow-paper">
                    <span class="w-[3px] shrink-0 bg-rust"></span>
                    <div class="flex items-center gap-3 px-4 py-3">
                        <span class="font-mono text-[9px] uppercase tracking-[0.2em] {{ $toastAccent }}">{{ $toastType }}</span>
                        <p class="font-serif text-[14px] text-ink">{{ $toastMessage }}</p>
                    </div>
                </div>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const toast = document.getElementById('flash-message');
                    if (!toast) return;
                    setTimeout(() => toast.classList.remove('translate-x-[130%]'), 120);
                    setTimeout(() => toast.classList.add('translate-x-[130%]'), 5000);
                });
            </script>
        @endif

        @stack('scripts')
    </body>
</html>
