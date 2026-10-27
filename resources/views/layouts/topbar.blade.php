@php
    $user = auth()->user();
    $route = request()->route()?->getName() ?? 'dashboard';
    $section = match (true) {
        str_starts_with($route, 'albums') => 'Kayıtlar',
        str_starts_with($route, 'playlists') => 'Kütüphane',
        str_starts_with($route, 'profile') => 'Hesap',
        str_starts_with($route, 'favorites') => 'Beğeniler',
        str_starts_with($route, 'users') => 'Sanatçılar',
        str_starts_with($route, 'search') => 'Arama',
        str_starts_with($route, 'orders') => 'Alımlar',
        str_starts_with($route, 'store') => 'Sipariş',
        str_starts_with($route, 'artist') => 'Sanatçı masası',
        default => 'Ssyork',
    };

    $crumb = $title ?? match (true) {
        $route === 'albums.show' => request()->route('album')?->title,
        $route === 'albums.edit' => 'Kaydı düzenle',
        $route === 'albums.create' => 'Yeni kayıt',
        $route === 'albums.index' => 'Tüm kayıtlar',
        $route === 'albums.store.edit' => 'Vitrin & lisans',
        $route === 'playlists.show' => request()->route('playlist')?->name,
        $route === 'playlists.edit' => 'Listeyi düzenle',
        $route === 'playlists.create' => 'Yeni liste',
        $route === 'playlists.index' => 'Kütüphanen',
        $route === 'users.profile' => request()->route('user')?->name,
        $route === 'profile.show' => 'Profilin',
        $route === 'profile.edit' => 'Ayarlar',
        $route === 'favorites.index' => 'Beğenilen parçalar',
        $route === 'orders.index' => 'Alımların',
        $route === 'orders.show' => request()->route('order')?->number,
        $route === 'orders.license' => 'Lisans sertifikası',
        $route === 'store.checkout' => 'Ödeme dosyası',
        $route === 'artist.sales' => 'Satış & ödemeler',
        $route === 'artist.fans' => 'Doğrudan dinleyiciler',
        $route === 'search' => request('q') ? '“'.request('q').'”' : 'Arşivde ara',
        default => null,
    };
@endphp

<header class="sticky top-0 z-30 -mx-5 border-b border-ink/15 bg-paper px-5 sm:-mx-8 sm:px-8 lg:mx-0 lg:px-0">
    <div class="flex items-center gap-4 py-2.5 sm:gap-6">

        <a href="{{ route('dashboard') }}" class="flex shrink-0 items-center gap-2 lg:hidden" aria-label="Ssyork home">
            <img src="{{ asset('images/ssyork-mark.png') }}" alt="Ssyork" class="h-7 w-7 object-contain mix-blend-multiply">
        </a>

        <nav class="hidden min-w-0 items-baseline gap-3 lg:flex" aria-label="Breadcrumb">
            <a href="{{ route('dashboard') }}" class="eyebrow shrink-0 transition-colors hover:text-rust">{{ $section }}</a>
            @if ($crumb && $crumb !== $section)
                <span class="text-ink/25" aria-hidden="true">/</span>
                <span class="truncate font-display text-[19px] leading-none text-ink">{{ $crumb }}</span>
            @endif
        </nav>

        <div class="ml-auto flex min-w-0 items-center gap-4 sm:gap-6">
            <form action="{{ route('search') }}" method="GET" class="group flex min-w-0 flex-1 items-baseline gap-2 border-b border-ink/25 py-1 transition-colors focus-within:border-ink sm:w-64 sm:flex-none lg:w-72">
                <svg class="h-3.5 w-3.5 shrink-0 self-center text-ink/40 transition-colors group-focus-within:text-rust" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                    <path d="M21 21l-4.35-4.35M17 10.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0Z"/>
                </svg>
                <input id="global-search" type="search" name="q" value="{{ request('q') }}"
                       placeholder="albüm, sanatçı, lisans"
                       autocomplete="off" aria-label="Search Ssyork"
                       class="min-w-0 flex-1 border-0 bg-transparent p-0 font-serif text-[14px] text-ink placeholder:text-ink/35 focus:ring-0">
                <button type="submit" class="hidden shrink-0 font-mono text-[9px] uppercase tracking-[0.18em] text-ink/40 transition-colors hover:text-ink sm:block" aria-label="Search">ara</button>
            </form>

            <div class="relative shrink-0" x-data="{ open: false }" @click.outside="open = false">
                <button type="button" @click="open = !open"
                        class="flex items-center gap-2.5 border border-ink/25 px-1.5 py-1 transition-colors hover:border-ink/60"
                        aria-haspopup="true" :aria-expanded="open">
                    <x-avatar :user="$user" size="h-6 w-6" text="text-[10px]" />
                    <span class="hidden max-w-[130px] truncate font-mono text-[9px] uppercase tracking-[0.16em] text-ink/60 xl:block">{{ $user?->name }}</span>
                    <svg class="hidden h-3 w-3 text-ink/40 xl:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="m6 9 6 6 6-6"/></svg>
                </button>

                <div x-show="open" x-transition.origin.top.right style="display: none;"
                     class="absolute right-0 z-50 mt-2 w-60 border border-ink/40 bg-paper-4 shadow-paper">
                    <p class="border-b border-ink/15 px-3 py-2 font-mono text-[9px] uppercase tracking-[0.2em] text-ink/40">{{ $user?->email }}</p>
                    <div class="py-1">
                        @foreach ([
                            ['route' => 'profile.show', 'label' => 'Profil'],
                            ['route' => 'profile.edit', 'label' => 'Ayarlar'],
                            ['route' => 'playlists.index', 'label' => 'Kütüphane'],
                            ['route' => 'orders.index', 'label' => 'Satın alımlar'],
                        ] as $link)
                            <a href="{{ route($link['route']) }}" class="block px-3 py-2 font-mono text-[10px] uppercase tracking-[0.14em] text-ink/70 transition-colors hover:bg-ink hover:text-paper">{{ $link['label'] }}</a>
                        @endforeach
                        @if ($user?->is_artist)
                            <div class="my-1 border-t border-ink/15"></div>
                            @foreach ([
                                ['route' => 'artist.sales', 'label' => 'Satış & ödemeler'],
                                ['route' => 'artist.fans', 'label' => 'Dinleyici listesi'],
                            ] as $link)
                                <a href="{{ route($link['route']) }}" class="block px-3 py-2 font-mono text-[10px] uppercase tracking-[0.14em] text-ink/70 transition-colors hover:bg-ink hover:text-paper">{{ $link['label'] }}</a>
                            @endforeach
                        @endif
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="border-t border-ink/15">
                        @csrf
                        <button type="submit" class="block w-full px-3 py-2 text-left font-mono text-[10px] uppercase tracking-[0.14em] text-ink/50 transition-colors hover:bg-clay hover:text-paper">Çıkış</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>

@push('scripts')
<script>
    document.addEventListener('keydown', function (event) {
        if (event.key === '/' && !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement.tagName)) {
            event.preventDefault();
            document.getElementById('global-search')?.focus();
        }
    });
</script>
@endpush
