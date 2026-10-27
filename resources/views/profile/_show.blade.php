@php
    $isOwnProfile = $isOwnProfile ?? (auth()->id() === $user->id);
    $visiblePlaylists = $playlists
        ->when(! $isOwnProfile, fn ($items) => $items->where('is_public', true))
        ->reject(fn ($playlist) => $playlist->is_liked)
        ->values();
    $visibleAlbums = $albums
        ->when(! $isOwnProfile, fn ($items) => $items->where('is_public', true))
        ->values();
    $likedPlaylists = $user->likedPlaylists;
    $memberNo = 'SSY-Ü'.str_pad((string) $user->id, 4, '0', STR_PAD_LEFT);
    $roleLabel = $user->is_artist ? 'Sanatçı' : 'Dinleyici';
    $roleNoun = $user->is_artist ? 'sanatçı' : 'dinleyici';
    $defaultSection = $user->is_artist ? 'albums' : 'playlists';
    $tabs = $user->is_artist
        ? [['albums', 'Kayıtlar'], ['playlists', 'Listeler'], ['liked-playlists', 'Beğenilen listeler'], ['followers', 'Takipçiler'], ['following', 'Takip edilenler']]
        : [['playlists', 'Listeler'], ['liked-playlists', 'Beğenilen listeler'], ['followers', 'Takipçiler'], ['following', 'Takip edilenler']];
@endphp

<div class="page mx-auto">

    {{-- Dossier header --}}
    <div class="flex flex-wrap items-baseline justify-between gap-3 pb-2 pt-5">
        <p class="eyebrow-rust">{{ $roleLabel }} dosyası</p>
        <p class="edition-line tnum">{{ $memberNo }} · kayıt {{ $user->created_at->format('Y') }}</p>
    </div>
    <div class="rule-double"></div>

    {{-- Who this is --}}
    <section class="mt-8 grid gap-x-10 gap-y-6 sm:grid-cols-[auto_minmax(0,1fr)] sm:items-start">

        <figure class="relative w-fit rotate-[-1deg]">
            <x-avatar :user="$user" size="h-28 w-28 sm:h-32 sm:w-32" text="text-[38px]" />
            <span class="absolute -bottom-2.5 -right-2 border border-ink/40 bg-paper-4 px-1.5 py-0.5 font-mono text-[8px] uppercase tracking-[0.18em] text-ink/55">
                {{ $user->is_artist ? 'SSY · sanatçı' : 'SSY · üye' }}
            </span>
        </figure>

        <div class="min-w-0">
            <div class="flex flex-wrap items-baseline gap-x-3 gap-y-1">
                <h1 class="display text-[clamp(32px,4.8vw,50px)] leading-[0.95]">{{ $user->name }}</h1>
                @if ($isOwnProfile)
                    <span class="tag tag-rust">bu sensin</span>
                @endif
            </div>

            <p class="mt-3 max-w-[58ch] font-serif text-[15.5px] leading-[1.7] text-ink/70">
                {{ $user->bio ?: ($isOwnProfile
                    ? 'Henüz bir not yazmadın. Kendini birkaç cümleyle anlat; dinleyiciler bu satırı okuyor.'
                    : 'Bu kişi henüz kendisi hakkında bir not bırakmadı.') }}
            </p>

            <div class="mt-5 flex flex-wrap items-baseline gap-3">
                @if ($isOwnProfile)
                    <a href="{{ route('profile.edit') }}" class="btn-ink">Profili düzenle</a>
                    <a href="{{ route('profile.show') }}" class="link-ink">herkese açık görünüm</a>
                @else
                    <x-follow-button :user="$user" />
                    @if ($user->is_artist)
                        <a href="{{ route('search') }}?q={{ urlencode($user->name) }}" class="link-ink">kayıtlarını ara</a>
                    @endif
                @endif
            </div>
        </div>
    </section>

    {{-- Membership ledger strip --}}
    <dl class="mt-8 grid grid-cols-2 gap-y-4 border-y border-ink/30 py-3 sm:grid-cols-4">
        <div class="border-ink/15 pr-4 sm:border-r">
            <dt class="font-mono text-[9px] uppercase tracking-[0.16em] text-ink/40">Takipçi</dt>
            <dd class="mt-1 flex items-baseline gap-2">
                <span class="font-mono text-[22px] leading-none tabular-nums">{{ $user->followers_count }}</span>
                <button type="button" onclick="showSection('followers')" class="font-mono text-[9px] uppercase tracking-[0.14em] text-ink/40 transition-colors hover:text-rust">gör →</button>
            </dd>
        </div>
        <div class="pr-4 sm:border-r sm:border-ink/15 sm:pl-4">
            <dt class="font-mono text-[9px] uppercase tracking-[0.16em] text-ink/40">Takip</dt>
            <dd class="mt-1 flex items-baseline gap-2">
                <span class="font-mono text-[22px] leading-none tabular-nums">{{ $user->following_count }}</span>
                <button type="button" onclick="showSection('following')" class="font-mono text-[9px] uppercase tracking-[0.14em] text-ink/40 transition-colors hover:text-rust">gör →</button>
            </dd>
        </div>
        <div class="pr-4 sm:border-r sm:border-ink/15 sm:pl-4">
            <dt class="font-mono text-[9px] uppercase tracking-[0.16em] text-ink/40">Liste</dt>
            <dd class="mt-1 font-mono text-[22px] leading-none tabular-nums">{{ $visiblePlaylists->count() }}</dd>
        </div>
        <div class="sm:pl-4">
            <dt class="font-mono text-[9px] uppercase tracking-[0.16em] text-ink/40">Kayıt</dt>
            <dd class="mt-1 font-mono text-[22px] leading-none tabular-nums">{{ $visibleAlbums->count() }}</dd>
        </div>
    </dl>

    {{-- Tabs --}}
    <div class="mt-7 flex flex-wrap items-baseline gap-x-6 gap-y-2 border-b border-ink/25 pb-1">
        @foreach ($tabs as [$key, $label])
            <button type="button" onclick="showSection('{{ $key }}')" data-tab="{{ $key }}"
                    class="pill {{ $defaultSection === $key ? 'is-active' : '' }}">{{ $label }}</button>
        @endforeach
    </div>

    {{-- Playlists --}}
    <section id="section-playlists" class="mt-5 {{ $defaultSection === 'playlists' ? '' : 'hidden' }}">
        @if ($visiblePlaylists->isEmpty())
            <div class="border-t border-ink/15 pt-4">
                <p class="eyebrow">Liste yok</p>
                <p class="mt-2 max-w-[52ch] font-serif text-[15px] leading-relaxed text-ink/60">
                    {{ $isOwnProfile
                        ? 'İlk listeni yap: bir akşamın, bir yolculuğun ya da tek bir plağın etrafında.'
                        : 'Bu '.$roleNoun.' henüz herkese açık bir liste paylaşmadı.' }}
                </p>
                @if ($isOwnProfile)
                    <a href="{{ route('playlists.create') }}" class="btn-line mt-4">Liste oluştur</a>
                @endif
            </div>
        @else
            <div class="grid gap-x-12 gap-y-0 sm:grid-cols-2">
                @foreach ($visiblePlaylists as $playlist)
                    @php $cover = $playlist->cover_image ?: $playlist->songs->first()?->album?->cover_image; @endphp
                    <a href="{{ route('playlists.show', $playlist) }}"
                       class="group flex items-baseline gap-3 border-b border-ink/15 py-3 transition-colors hover:bg-ink/[0.035]">
                        <span class="w-5 shrink-0 font-mono text-[10px] tabular-nums text-ink/30">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <x-cover :src="$cover" :title="$playlist->name" class="h-10 w-10 shrink-0 border border-ink/25" />
                        <span class="min-w-0 flex-1">
                            <span class="block truncate font-serif text-[15.5px] text-ink transition-colors group-hover:text-rust">{{ $playlist->name }}</span>
                            <span class="mt-0.5 block truncate font-mono text-[9px] uppercase tracking-[0.14em] text-ink/45">
                                {{ $playlist->is_public ? 'herkese açık' : 'özel' }}
                                <span class="text-ink/20">·</span>
                                {{ $playlist->songs->count() }} parça
                            </span>
                        </span>
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Liked playlists --}}
    <section id="section-liked-playlists" class="mt-5 hidden">
        @if ($likedPlaylists->isEmpty())
            <div class="border-t border-ink/15 pt-4">
                <p class="eyebrow">Beğeni yok</p>
                <p class="mt-2 max-w-[52ch] font-serif text-[15px] leading-relaxed text-ink/60">
                    {{ $isOwnProfile
                        ? 'Beğendiğin listeler burada toplanır. Bir listeyi aç, kalbine bas.'
                        : 'Bu dinleyici henüz bir liste beğenmedi.' }}
                </p>
            </div>
        @else
            <div class="grid gap-x-12 gap-y-0 sm:grid-cols-2">
                @foreach ($likedPlaylists as $playlist)
                    <a href="{{ route('playlists.show', $playlist) }}"
                       class="group flex items-baseline gap-3 border-b border-ink/15 py-3 transition-colors hover:bg-ink/[0.035]">
                        <span class="w-5 shrink-0 font-mono text-[10px] tabular-nums text-ink/30">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <x-cover :src="$playlist->cover_image" :title="$playlist->name" class="h-10 w-10 shrink-0 border border-ink/25" />
                        <span class="min-w-0 flex-1">
                            <span class="block truncate font-serif text-[15.5px] text-ink transition-colors group-hover:text-rust">{{ $playlist->name }}</span>
                            <span class="mt-0.5 block truncate font-mono text-[9px] uppercase tracking-[0.14em] text-ink/45">
                                {{ $playlist->user->name ?? '—' }}
                                <span class="text-ink/20">·</span>
                                <span class="text-rust">beğenildi</span>
                            </span>
                        </span>
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Albums --}}
    @if ($user->is_artist)
        <section id="section-albums" class="mt-5 {{ $defaultSection === 'albums' ? '' : 'hidden' }}">
            @if ($visibleAlbums->isEmpty())
                <div class="border-t border-ink/15 pt-4">
                    <p class="eyebrow">Kayıt yok</p>
                    <p class="mt-2 max-w-[52ch] font-serif text-[15px] leading-relaxed text-ink/60">
                        {{ $isOwnProfile
                            ? 'İlk kaydını yükle; katalogda numarasıyla yerini alsın.'
                            : 'Bu sanatçı henüz bir kayıt yayınlamadı.' }}
                    </p>
                    @if ($isOwnProfile)
                        <a href="{{ route('albums.create') }}" class="btn-line mt-4">Kayıt ekle</a>
                    @endif
                </div>
            @else
                <div class="border-t border-ink/40">
                    <div class="hidden grid-cols-[2.25rem_3rem_minmax(0,1fr)_4.5rem_3.5rem] items-baseline gap-3 border-b border-ink/20 py-1.5 sm:grid">
                        <span class="font-mono text-[9px] uppercase tracking-[0.18em] text-ink/40">No</span>
                        <span></span>
                        <span class="font-mono text-[9px] uppercase tracking-[0.18em] text-ink/40">Kayıt</span>
                        <span class="text-right font-mono text-[9px] uppercase tracking-[0.18em] text-ink/40">Yıl</span>
                        <span class="text-right font-mono text-[9px] uppercase tracking-[0.18em] text-ink/40">Parça</span>
                    </div>

                    @foreach ($visibleAlbums as $album)
                        <a href="{{ route('albums.show', $album) }}"
                           class="group grid grid-cols-[2rem_minmax(0,1fr)_2rem] items-center gap-3 border-b border-ink/15 py-3 transition-colors hover:bg-ink/[0.035] sm:grid-cols-[2.25rem_3rem_minmax(0,1fr)_4.5rem_3.5rem]">
                            <span class="font-mono text-[10px] tabular-nums text-ink/30">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <x-cover :src="$album->cover_image" :title="$album->title" class="hidden h-10 w-10 border border-ink/25 sm:block" />
                            <span class="min-w-0">
                                <span class="block truncate font-display text-[19px] leading-tight text-ink transition-colors group-hover:text-rust">{{ $album->title }}</span>
                                <span class="mt-0.5 block font-mono text-[9px] uppercase tracking-[0.14em] text-ink/45 sm:hidden">
                                    {{ $album->created_at->format('Y') }} · {{ $album->songs->count() }} parça
                                </span>
                            </span>
                            <span class="hidden text-right font-mono text-[11px] tabular-nums text-ink/45 sm:block">{{ $album->created_at->format('Y') }}</span>
                            <span class="hidden text-right font-mono text-[11px] tabular-nums text-ink/45 sm:block">{{ $album->songs->count() }}</span>
                            <span class="text-right font-mono text-[11px] text-ink/30 transition-colors group-hover:text-rust sm:hidden">→</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </section>
    @endif

    {{-- Followers --}}
    <section id="section-followers" class="mt-5 hidden">
        @if ($user->followers->isEmpty())
            <div class="border-t border-ink/15 pt-4">
                <p class="eyebrow">Takipçi yok</p>
                <p class="mt-2 max-w-[52ch] font-serif text-[15px] leading-relaxed text-ink/60">
                    {{ $isOwnProfile
                        ? 'Seni takip edenler burada listelenecek. Kayıtlarını paylaşmak iyi bir başlangıç.'
                        : 'Bu kişiyi henüz kimse takip etmiyor.' }}
                </p>
            </div>
        @else
            <div class="border-t border-ink/40">
                @foreach ($user->followers as $follower)
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-ink/15 py-2.5 transition-colors hover:bg-ink/[0.035]">
                        <a href="{{ route('users.profile', $follower) }}" class="flex min-w-0 flex-1 items-center gap-3">
                            <x-avatar :user="$follower" size="h-9 w-9" />
                            <span class="min-w-0">
                                <span class="block truncate font-serif text-[15px] text-ink">{{ $follower->name }}</span>
                                <span class="block truncate font-mono text-[9px] uppercase tracking-[0.14em] text-ink/40">
                                    {{ $follower->is_artist ? 'sanatçı' : 'dinleyici' }}
                                    @if ($follower->bio)
                                        <span class="text-ink/20">·</span> {{ Str::limit($follower->bio, 56) }}
                                    @endif
                                </span>
                            </span>
                        </a>
                        <x-follow-button :user="$follower" />
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Following --}}
    <section id="section-following" class="mt-5 hidden">
        @if ($user->followings->isEmpty())
            <div class="border-t border-ink/15 pt-4">
                <p class="eyebrow">Takip yok</p>
                <p class="mt-2 max-w-[52ch] font-serif text-[15px] leading-relaxed text-ink/60">
                    {{ $isOwnProfile
                        ? 'Sanatçıları takip et; yeni kayıtları akışında görünsün.'
                        : 'Bu kişi henüz kimseyi takip etmiyor.' }}
                </p>
                @if ($isOwnProfile)
                    <a href="{{ route('search') }}" class="btn-line mt-4">Sanatçı bul</a>
                @endif
            </div>
        @else
            <div class="border-t border-ink/40">
                @foreach ($user->followings as $followedUser)
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-ink/15 py-2.5 transition-colors hover:bg-ink/[0.035]">
                        <a href="{{ route('users.profile', $followedUser) }}" class="flex min-w-0 flex-1 items-center gap-3">
                            <x-avatar :user="$followedUser" size="h-9 w-9" />
                            <span class="min-w-0">
                                <span class="block truncate font-serif text-[15px] text-ink">{{ $followedUser->name }}</span>
                                <span class="block truncate font-mono text-[9px] uppercase tracking-[0.14em] text-ink/40">
                                    {{ $followedUser->is_artist ? 'sanatçı' : 'dinleyici' }}
                                    @if ($followedUser->bio)
                                        <span class="text-ink/20">·</span> {{ Str::limit($followedUser->bio, 56) }}
                                    @endif
                                </span>
                            </span>
                        </a>
                        <x-follow-button :user="$followedUser" />
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <div class="mt-10 flex flex-wrap items-baseline justify-between gap-3 border-t border-ink/25 pt-3">
        <p class="edition-line">Ssyork · üye dosyası · {{ $memberNo }}</p>
        @if ($isOwnProfile)
            <a href="{{ route('profile.edit') }}" class="link-ink">ayarlar</a>
        @else
            <a href="{{ route('albums.index') }}" class="link-ink">kataloğa dön</a>
        @endif
    </div>
</div>

@push('scripts')
    <script>
        function showSection(sectionName) {
            document.querySelectorAll('[id^="section-"]').forEach((section) => section.classList.add('hidden'));
            document.querySelectorAll('[data-tab]').forEach((tab) => tab.classList.remove('is-active'));

            document.getElementById('section-' + sectionName)?.classList.remove('hidden');
            document.querySelector(`[data-tab="${sectionName}"]`)?.classList.add('is-active');
        }
    </script>
@endpush
