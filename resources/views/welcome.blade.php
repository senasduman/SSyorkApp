<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Ssyork — bağımsız arşiv ve doğrudan satış</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600;700&family=Caveat:wght@400;600&family=Courier+Prime:wght@400;700&family=IBM+Plex+Mono:wght@400;500;600&family=Instrument+Serif:ital@0;1&family=Newsreader:ital,opsz,wght@0,6..72,300;0,6..72,400;0,6..72,500;0,6..72,600;1,6..72,300;1,6..72,400&display=swap" rel="stylesheet">

    <link rel="icon" type="image/png" href="{{ asset('images/ssyork-mark.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper font-sans text-ink antialiased">

    {{-- Masthead --}}
    <header class="border-b border-ink/20">
        <div class="mx-auto flex w-full max-w-[1180px] items-baseline justify-between gap-6 px-5 py-3 sm:px-8">
            <a href="{{ url('/') }}" class="flex items-baseline gap-2.5">
                <img src="{{ asset('images/ssyork-mark.png') }}" alt="" class="h-8 w-8 -translate-y-1 object-contain mix-blend-multiply">
                <span class="font-display text-[24px] leading-none">Ssyork</span>
            </a>

            <nav class="hidden items-baseline gap-7 md:flex" aria-label="Ana menü">
                <a href="#raf" class="link-ink">raf</a>
                <a href="#katmanlar" class="link-ink">iki katman</a>
                <a href="#kunye" class="link-ink">künye</a>
            </nav>

            <div class="flex items-baseline gap-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-ink">Arşivi aç</a>
                @else
                    <a href="{{ route('login') }}" class="link-ink hidden sm:inline">giriş</a>
                    <a href="{{ route('register') }}" class="btn-ink">Hesap aç</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="mx-auto w-full max-w-[1180px] px-5 sm:px-8">

        {{-- Broadside --}}
        <section class="grid items-start gap-x-12 gap-y-10 pb-14 pt-9 lg:grid-cols-[1.08fr_0.92fr] lg:pt-12">

            <div>
                <div class="flex flex-wrap items-baseline gap-x-4 gap-y-1">
                    <p class="eyebrow-rust">Bağımsız arşiv · doğrudan satış</p>
                    <p class="edition-line tnum">No. 001 · {{ now()->format('Y') }}</p>
                </div>

                <div class="relative mt-5">
                    <h1 class="display pointer-events-none absolute left-[3px] top-[3px] w-full text-[clamp(46px,7.4vw,88px)] leading-[0.9] text-rust/25" aria-hidden="true">
                        Kaydı dinle.<br>Kapağı çevir.
                    </h1>
                    <h1 class="display ink-spread relative text-[clamp(46px,7.4vw,88px)] leading-[0.9]">
                        Kaydı dinle.<br>
                        <span class="italic text-ink/80">Kapağı çevir.</span>
                    </h1>
                </div>

                <p class="mt-7 max-w-[48ch] font-serif text-[17px] leading-[1.72] text-ink/75">
                    Ssyork iki katmanlı bir arşiv: önde sessiz bir dinleme rafı, arkada sanatçının kendi
                    vitrini. Plak, kaset, dijital ve lisans doğrudan müziği yapandan alınır.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-x-7 gap-y-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-ink">Arşive dön</a>
                    @else
                        <a href="{{ route('register') }}" class="btn-ink">Dinlemeye başla</a>
                        <a href="{{ route('login') }}" class="link-ink">zaten hesabım var</a>
                    @endauth
                </div>

                <div class="mt-10 flex flex-wrap items-baseline gap-x-6 gap-y-1.5 border-t border-ink/25 pt-3">
                    <p class="credit tnum">{{ $albumCount }} kayıt</p>
                    <span class="text-ink/20">·</span>
                    <p class="credit tnum">{{ $artistCount }} sanatçı</p>
                    <span class="text-ink/20">·</span>
                    <p class="credit tnum">{{ $trackCount }} parça</p>
                </div>
            </div>

            {{-- The record, as a printed object --}}
            @php $hero = $albums->first(); @endphp
            <figure class="relative -rotate-[1.6deg] lg:mt-2">
                <div class="relative">
                    <a href="{{ $hero ? route('login') : route('register') }}" class="block">
                        <x-cover :src="$hero?->cover_image" :title="$hero?->title ?? 'Ssyork'" class="sleeve aspect-square w-full border border-ink/25" />
                    </a>
                    <span class="absolute -bottom-3 left-5 border border-ink/40 bg-paper-4 px-2 py-1 font-mono text-[9px] uppercase tracking-[0.2em] text-ink/60">
                        {{ $hero ? 'SSY-'.str_pad((string) $hero->id, 3, '0', STR_PAD_LEFT) : 'SSY-000' }}
                    </span>
                </div>

                <figcaption class="mt-7 flex items-baseline justify-between border-t border-ink/25 pt-2">
                    <span class="min-w-0">
                        <span class="block truncate font-display text-[19px] leading-tight">{{ $hero?->title ?? 'Ssyork arşivi' }}</span>
                        <span class="mt-0.5 block font-mono text-[9px] uppercase tracking-[0.16em] text-ink/45">{{ $hero?->user?->name ?? 'bağımsız' }}</span>
                    </span>
                    <span class="credit shrink-0">33⅓ · Stereo</span>
                </figcaption>
            </figure>
        </section>

        {{-- Shelf --}}
        <section id="raf" class="scroll-mt-8 border-t border-ink/40 pt-4">
            <div class="flex flex-wrap items-baseline justify-between gap-3">
                <h2 class="font-display text-[27px] leading-none">Rafta</h2>
                <p class="fineprint">dinlemek için hesap gerekir · satın almak için de</p>
            </div>

            <div class="mt-4 border-t border-ink/25">
                @forelse ($albums as $album)
                    <a href="{{ route('login') }}" class="group grid grid-cols-[2rem_2.75rem_minmax(0,1fr)_3.5rem] items-center gap-3 border-b border-ink/15 py-2.5 transition-colors hover:bg-ink/[0.035] sm:grid-cols-[2.5rem_2.75rem_minmax(0,1fr)_10rem_3.5rem]">
                        <span class="font-mono text-[10px] tabular-nums text-ink/35">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <x-cover :src="$album->cover_image" :title="$album->title" class="h-10 w-10 border border-ink/25" />
                        <span class="min-w-0">
                            <span class="block truncate font-serif text-[16px] text-ink transition-colors group-hover:text-rust">{{ $album->title }}</span>
                            <span class="mt-0.5 block truncate font-mono text-[9px] uppercase tracking-[0.14em] text-ink/45">{{ $album->user?->name }}</span>
                        </span>
                        <span class="hidden font-mono text-[9px] uppercase tracking-[0.14em] text-ink/35 sm:block">
                            {{ $album->songs->count() }} parça
                        </span>
                        <span class="text-right font-mono text-[10px] tabular-nums text-ink/40">{{ $album->created_at->format('Y') }}</span>
                    </a>
                @empty
                    <p class="py-4 font-serif text-[15px] text-ink/60">Raf henüz boş.</p>
                @endforelse
            </div>
        </section>

        {{-- Two layers --}}
        <section id="katmanlar" class="mt-14 scroll-mt-8 border-t border-ink/40 pt-5">
            <div class="flex flex-wrap items-baseline justify-between gap-3">
                <h2 class="font-display text-[27px] leading-none">İki katman, tek arşiv</h2>
                <p class="marker -rotate-1">dinlemek sessiz, satın almak açık</p>
            </div>

            <div class="mt-6 grid gap-8 sm:grid-cols-2 sm:gap-12">
                <div>
                    <p class="eyebrow">01 · Dinleme</p>
                    <p class="mt-2 font-serif text-[16px] leading-[1.7] text-ink/75">
                        Sade bir raf: plağı aç, baştan çal, parçaya dokun. Oynatıcı ekranın altında ince bir
                        şerit olarak durur; gradyan yok, sayaç yok, dikkat çalan hiçbir şey yok.
                    </p>
                    <p class="fineprint mt-3">kütüphane · listeler · beğeniler · sanatçı takibi</p>
                </div>
                <div class="sm:border-l sm:border-ink/20 sm:pl-12">
                    <p class="eyebrow-rust">02 · Doğrudan</p>
                    <p class="mt-2 font-serif text-[16px] leading-[1.7] text-ink/75">
                        Kapağın arkasında sanatçının kendi vitrini: numaralı plak, kaset, dijital indirme ve
                        bölge sınırı yazılı lisanslar. Her satışta makbuz, her lisansta sertifika.
                    </p>
                    <p class="fineprint mt-3">plak · kaset · dijital · sync &amp; ticari lisans</p>
                </div>
            </div>
        </section>

        {{-- Closing plate --}}
        <section class="mt-14 border-t border-ink/40 py-8">
            <div class="flex flex-wrap items-end justify-between gap-x-10 gap-y-5">
                <div>
                    <p class="eyebrow">Arşiv açık</p>
                    <p class="display mt-2 text-[clamp(28px,4vw,40px)] leading-[1.02]">
                        Bir hesap, iki kapı.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-6">
                    <a href="{{ route('register') }}" class="btn-ink">Hesap aç</a>
                    <a href="{{ route('login') }}" class="link-ink">giriş yap</a>
                </div>
            </div>
        </section>
    </main>

    <footer id="kunye" class="mt-2 border-t border-ink/20">
        <div class="mx-auto flex w-full max-w-[1180px] flex-wrap items-baseline justify-between gap-x-6 gap-y-2 px-5 py-5 sm:px-8">
            <p class="fineprint">© {{ now()->format('Y') }} Ssyork · bağımsız arşiv · demo kurulum</p>
            <p class="fineprint">Laravel {{ Illuminate\Foundation\Application::VERSION }} · PostgreSQL · gerçek ödeme alınmaz</p>
        </div>
    </footer>
</body>
</html>
