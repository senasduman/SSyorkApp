@php
    $user = auth()->user();
    $items = [
        [
            'route' => 'dashboard',
            'active' => 'dashboard',
            'label' => 'Home',
            'icon' => 'M3 10.75 12 3l9 7.75V20a1 1 0 0 1-1 1h-5.5v-6h-5v6H4a1 1 0 0 1-1-1v-9.25Z',
        ],
        [
            'route' => 'search',
            'active' => 'search',
            'label' => 'Search',
            'icon' => 'M21 21l-4.35-4.35M17 10.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0Z',
        ],
        [
            'route' => 'playlists.index',
            'active' => 'playlists.*',
            'label' => 'Library',
            'icon' => 'M4 6h9M4 12h9M4 18h6M18 4v11.5a3.5 3.5 0 1 1-2-3.16V7l4-1.5V4Z',
        ],
        [
            'route' => 'favorites.index',
            'active' => 'favorites.*',
            'label' => 'Liked music',
            'icon' => 'M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 0 0 0-7.78Z',
        ],
        [
            'route' => 'albums.index',
            'active' => ['albums.index', 'albums.show', 'albums.edit', 'albums.store.*'],
            'label' => 'Albums',
            'icon' => 'M4 5.5A1.5 1.5 0 0 1 5.5 4h13A1.5 1.5 0 0 1 20 5.5v13a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5v-13ZM12 15.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Z',
        ],
        [
            'route' => 'orders.index',
            'active' => ['orders.*'],
            'label' => 'Purchases',
            'icon' => 'M6 2h12l1.5 5H4.5L6 2Zm-1.5 5h15v13a2 2 0 0 1-2 2h-11a2 2 0 0 1-2-2V7Zm5 6h6',
        ],
        [
            'route' => 'profile.show',
            'active' => 'profile.show',
            'label' => 'Profile',
            'icon' => 'M20 21a8 8 0 0 0-16 0M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z',
        ],
    ];
@endphp

<nav class="fixed inset-y-0 left-0 z-40 hidden w-[64px] flex-col items-center border-r border-ink/15 bg-paper pb-[96px] pt-4 lg:flex" aria-label="Ssyork">
    <a href="{{ route('dashboard') }}" class="mb-6 block h-9 w-9 shrink-0" aria-label="Ssyork home">
        <img src="{{ asset('images/ssyork-mark.png') }}" alt="Ssyork" class="h-full w-full object-contain mix-blend-multiply">
    </a>

    <div class="flex flex-1 flex-col items-stretch self-stretch">
        @foreach ($items as $item)
            @if ($item['route'] === 'albums.index' && ! $user?->is_artist)
                @continue
            @endif
            @php $isActive = request()->routeIs($item['active']); @endphp
            <a href="{{ route($item['route']) }}"
               class="group relative flex h-11 items-center justify-center border-l-2 transition-colors
                      {{ $isActive ? 'border-rust text-rust' : 'border-transparent text-ink/55 hover:text-ink' }}"
               title="{{ $item['label'] }}"
               aria-label="{{ $item['label'] }}"
               @if ($isActive) aria-current="page" @endif>
                <svg class="h-[19px] w-[19px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="{{ $item['icon'] }}"/>
                </svg>
            </a>
        @endforeach

        @if ($user?->is_artist)
            <div class="mx-auto my-2 w-6 border-t border-ink/15"></div>
            <a href="{{ route('albums.create') }}"
               class="group relative flex h-11 items-center justify-center border-l-2 transition-colors
                      {{ request()->routeIs('albums.create') ? 'border-rust text-rust' : 'border-transparent text-ink/55 hover:text-ink' }}"
               title="New release" aria-label="New release">
                <svg class="h-[19px] w-[19px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
            </a>
            <a href="{{ route('artist.sales') }}"
               class="group relative flex h-11 items-center justify-center border-l-2 transition-colors
                      {{ request()->routeIs('artist.*') ? 'border-rust text-rust' : 'border-transparent text-ink/55 hover:text-ink' }}"
               title="Sales & payouts" aria-label="Sales and payouts">
                <svg class="h-[19px] w-[19px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>
                </svg>
            </a>
        @endif
    </div>

    <div class="flex flex-col items-center gap-1 border-t border-ink/15 pt-3">
        <a href="{{ route('profile.edit') }}"
           class="flex h-10 w-10 items-center justify-center transition-colors {{ request()->routeIs('profile.edit') ? 'text-rust' : 'text-ink/45 hover:text-ink' }}"
           title="Settings" aria-label="Settings">
            <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 15.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Z"/>
                <path d="M19.4 15a1.7 1.7 0 0 0 .34 1.87l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06A1.7 1.7 0 0 0 15 19.4a1.7 1.7 0 0 0-1 .6 1.7 1.7 0 0 0-.4 1.1V21a2 2 0 1 1-4 0v-.09A1.7 1.7 0 0 0 8.6 19.4a1.7 1.7 0 0 0-1.87.34l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.7 1.7 0 0 0 4.6 15a1.7 1.7 0 0 0-.6-1 1.7 1.7 0 0 0-1.1-.4H3a2 2 0 1 1 0-4h.09A1.7 1.7 0 0 0 4.6 8.6a1.7 1.7 0 0 0-.34-1.87l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.7 1.7 0 0 0 9 4.6a1.7 1.7 0 0 0 1-.6 1.7 1.7 0 0 0 .4-1.1V3a2 2 0 1 1 4 0v.09A1.7 1.7 0 0 0 15.4 4.6a1.7 1.7 0 0 0 1.87-.34l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.7 1.7 0 0 0 19.4 9c.14.36.36.7.6 1 .3.3.7.5 1.1.5H21a2 2 0 1 1 0 4h-.09a1.7 1.7 0 0 0-1.51.5Z"/>
            </svg>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex h-10 w-10 items-center justify-center text-ink/45 transition-colors hover:text-clay" title="Log out" aria-label="Log out">
                <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>
                </svg>
            </button>
        </form>

        <span class="mt-2 select-none font-mono text-[8px] uppercase tracking-[0.2em] text-ink/30" style="writing-mode: vertical-rl; transform: rotate(180deg);">Est. 2026</span>
    </div>
</nav>
