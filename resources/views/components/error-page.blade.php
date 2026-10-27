@props([
    'code' => '404',
    'eyebrow' => 'Kayıt bulunamadı',
    'title' => 'Bu sayfa arşivde yok.',
    'note' => 'Adres yanlış yazılmış olabilir ya da kayıt rafdan kaldırılmış olabilir.',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $code }} · Ssyork</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600;700&family=Caveat:wght@400;600&family=Courier+Prime:wght@400;700&family=IBM+Plex+Mono:wght@400;500;600&family=Instrument+Serif:ital@0;1&family=Newsreader:ital,opsz,wght@0,6..72,300;0,6..72,400;0,6..72,500;0,6..72,600;1,6..72,300;1,6..72,400&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/ssyork-mark.png') }}">

    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-paper font-sans antialiased">
    <div class="mx-auto flex min-h-screen w-full max-w-[900px] flex-col px-5 py-6 sm:px-8">

        <header class="flex flex-wrap items-baseline justify-between gap-3 border-b border-ink/25 pb-2">
            <a href="{{ url('/') }}" class="flex items-baseline gap-2.5">
                <img src="{{ asset('images/ssyork-mark.png') }}" alt="" class="h-8 w-8 -translate-y-0.5 object-contain mix-blend-multiply">
                <span class="font-display text-[22px] leading-none">Ssyork</span>
            </a>
            <p class="font-mono text-[9px] uppercase tracking-[0.22em] text-ink/40">Bağımsız arşiv · hata dosyası</p>
        </header>

        <main class="flex flex-1 items-center py-12">
            <div class="w-full">
                <p class="eyebrow-rust">{{ $eyebrow }}</p>

                <div class="relative mt-3">
                    <span class="pointer-events-none absolute left-[4px] top-[4px] select-none font-display text-[clamp(90px,20vw,180px)] leading-none text-rust/20" aria-hidden="true">{{ $code }}</span>
                    <span class="relative select-none font-display text-[clamp(90px,20vw,180px)] leading-none text-ink">{{ $code }}</span>
                </div>

                <h1 class="display mt-5 max-w-[24ch] text-[clamp(30px,4.6vw,46px)] leading-[1.02]">{{ $title }}</h1>

                <p class="mt-4 max-w-[54ch] font-serif text-[15.5px] leading-[1.7] text-ink/70">{{ $note }}</p>

                <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-3 border-t border-ink/25 pt-4">
                    <a href="{{ url('/') }}" class="btn-ink">Arşive dön</a>
                    @auth
                        <a href="{{ route('albums.index') }}" class="link-ink">kataloğa bak</a>
                        <a href="{{ route('search') }}" class="link-ink">arşivde ara</a>
                    @else
                        <a href="{{ route('login') }}" class="link-ink">giriş yap</a>
                    @endauth
                </div>
            </div>
        </main>

        <footer class="border-t border-ink/20 pt-3">
            <p class="font-mono text-[9px] uppercase tracking-[0.16em] text-ink/35">
                Ssyork · {{ $code }} · bu adres bir belgeye karşılık gelmiyor
            </p>
        </footer>
    </div>
</body>
</html>
