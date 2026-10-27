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
        <div class="grid min-h-screen bg-paper lg:grid-cols-[minmax(0,1.05fr)_minmax(0,0.95fr)]">

            {{-- Left: the archive door --}}
            <aside class="relative hidden flex-col justify-between border-r border-ink/20 px-12 py-10 lg:flex">
                <div class="flex items-baseline justify-between">
                    <a href="/" class="flex items-center gap-2.5" aria-label="Ssyork">
                        <img src="{{ asset('images/ssyork-mark.png') }}" alt="" class="h-9 w-9 object-contain mix-blend-multiply">
                        <span class="font-display text-[22px] leading-none">Ssyork</span>
                    </a>
                    <p class="font-mono text-[9px] uppercase tracking-[0.22em] text-ink/40">Est. 2026</p>
                </div>

                <div>
                    <p class="eyebrow-rust">Bağımsız arşiv · doğrudan satış</p>
                    <h1 class="display mt-4 text-[clamp(40px,4.2vw,58px)] leading-[0.96]">
                        Kaydı dinle.<br>
                        <span class="italic text-ink/70">Kapağı çevir.</span><br>
                        Sanatçıya ulaş.
                    </h1>
                    <p class="mt-6 max-w-[46ch] font-serif text-[15.5px] leading-[1.7] text-ink/70">
                        Ssyork bir dinleme arşivi ve sanatçının kendi vitrini. Plak, kaset ve lisans
                        doğrudan müziği yapandan alınır — arada etiket yok.
                    </p>
                </div>

                <div class="border-t border-ink/25 pt-3">
                    <div class="flex items-baseline justify-between gap-4">
                        <p class="fineprint">Dinleme katmanı sessiz · satış katmanı açık</p>
                        <span class="stamp stamp-red">SSY</span>
                    </div>
                    <p class="fineprint mt-3">© {{ date('Y') }} Ssyork · Laravel {{ Illuminate\Foundation\Application::VERSION }}</p>
                </div>
            </aside>

            {{-- Right: the form, on a sheet --}}
            <main class="flex items-center justify-center px-5 py-10 sm:px-8">
                <div class="w-full max-w-[400px]">
                    <a href="/" class="mb-6 flex items-center gap-2.5 lg:hidden" aria-label="Ssyork">
                        <img src="{{ asset('images/ssyork-mark.png') }}" alt="" class="h-8 w-8 object-contain mix-blend-multiply">
                        <span class="font-display text-[19px] leading-none">Ssyork</span>
                    </a>

                    <div class="sheet">
                        <div class="flex items-baseline justify-between border-b border-ink/30 px-5 py-2">
                            <p class="font-mono text-[9px] uppercase tracking-[0.22em] text-ink/55">Üyelik dosyası</p>
                            <p class="font-mono text-[9px] uppercase tracking-[0.18em] text-ink/35">nüsha 1/1</p>
                        </div>
                        <div class="px-5 py-6 sm:px-7">
                            {{ $slot }}
                        </div>
                    </div>

                    <p class="mt-4 text-center font-mono text-[9px] uppercase tracking-[0.18em] text-ink/35">
                        demo ortamı · yerel PostgreSQL
                    </p>
                </div>
            </main>
        </div>
    </body>
</html>
