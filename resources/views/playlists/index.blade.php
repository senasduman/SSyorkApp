@php
    $playlistTracks = [];
    foreach ($playlists as $playlist) {
        $cover = $playlist->cover_image ?: $playlist->songs->first()?->album?->cover_image;
        $playlistTracks[$playlist->id] = $playlist->songs
            ->filter(fn ($song) => filled($song->path) && $song->album)
            ->map(fn ($song) => [
                'title' => $song->title,
                'artist' => $song->album->user->name ?? 'Unknown artist',
                'cover' => $song->album->cover_image ? asset('storage/' . $song->album->cover_image) : '',
                'audioPath' => asset('storage/' . $song->path),
            ])
            ->values()
            ->all();
    }
@endphp

<x-app-layout>
    <div class="page mx-auto">

        <div class="flex items-baseline justify-between gap-4 pb-2 pt-5">
            <p class="eyebrow">Kütüphane · listeler</p>
            <p class="edition-line tnum">{{ $playlists->total() }} liste</p>
        </div>
        <div class="rule-double"></div>

        <div class="mt-6 flex flex-wrap items-end justify-between gap-x-8 gap-y-3">
            <div>
                <h1 class="display text-[clamp(34px,5vw,52px)] leading-none">Kütüphanen</h1>
                <p class="mt-2 max-w-[50ch] font-serif text-[15px] leading-[1.65] text-ink/65">
                    Kendi yaptığın listeler ve beğendiğin parçalar. Sıralama yok, tarih yok — sadece
                    tekrar tekrar dönmek istediğin kayıtlar.
                </p>
            </div>

            <a href="{{ route('playlists.create') }}" class="btn-ink">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                Yeni liste
            </a>
        </div>

        @if ($likedPlaylist)
            <a href="{{ route('favorites.index') }}"
               class="group mt-7 flex items-center gap-4 border-y border-ink/30 py-3 transition-colors hover:bg-ink/[0.035]">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center border border-rust/45 text-rust">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 0 0 0-7.78Z"/></svg>
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block font-display text-[21px] leading-tight text-ink transition-colors group-hover:text-rust">Beğenilen parçalar</span>
                    <span class="mt-0.5 block font-mono text-[9px] uppercase tracking-[0.16em] text-ink/45">
                        otomatik liste · {{ $likedPlaylist->songs_count }} parça
                    </span>
                </span>
                <span class="shrink-0 font-mono text-[10px] uppercase tracking-[0.16em] text-ink/45 transition-colors group-hover:text-rust">aç →</span>
            </a>
        @endif

        @if ($playlists->isEmpty())
            <div class="mt-8 border-t border-ink/25 pt-6">
                <p class="eyebrow">Liste yok</p>
                <p class="mt-3 max-w-md font-serif text-[15px] leading-relaxed text-ink/60">
                    İlk listeni yap: bir akşamın, bir yolculuğun ya da tek bir plağın etrafında.
                </p>
                <a href="{{ route('playlists.create') }}" class="btn-line mt-4">Liste oluştur</a>
            </div>
        @else
            <div class="mt-7 border-t border-ink/40">
                @foreach ($playlists as $playlist)
                    @php
                        $cover = $playlist->cover_image ?: $playlist->songs->first()?->album?->cover_image;
                        $playable = count($playlistTracks[$playlist->id] ?? []) > 0;
                    @endphp
                    <div class="group grid grid-cols-[2rem_3rem_minmax(0,1fr)_auto] items-center gap-3 border-b border-ink/15 py-3 transition-colors hover:bg-ink/[0.035] sm:grid-cols-[2.5rem_3rem_minmax(0,1fr)_5rem_3rem_auto]">
                        <span class="font-mono text-[10px] tabular-nums text-ink/35">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>

                        <a href="{{ route('playlists.show', $playlist) }}" class="block">
                            <x-cover :src="$cover" :title="$playlist->name" class="h-11 w-11 border border-ink/25" />
                        </a>

                        <div class="min-w-0">
                            <a href="{{ route('playlists.show', $playlist) }}" class="block truncate font-display text-[19px] leading-tight text-ink transition-colors group-hover:text-rust">
                                {{ $playlist->name }}
                            </a>
                            <p class="mt-0.5 flex flex-wrap items-baseline gap-x-2 font-mono text-[9px] uppercase tracking-[0.14em] text-ink/45">
                                <span>{{ $playlist->is_public ? 'herkese açık' : 'özel' }}</span>
                                <span class="text-ink/20">·</span>
                                <span class="tnum">{{ $playlist->songs_count }} parça</span>
                            </p>
                        </div>

                        <span class="hidden text-right font-mono text-[9px] uppercase tracking-[0.14em] text-ink/35 sm:block">
                            {{ $playlist->updated_at->format('d.m.Y') }}
                        </span>

                        <div class="hidden justify-end sm:flex">
                            <button type="button"
                                    onclick="playPlaylist({{ $playlist->id }})"
                                    @disabled(! $playable)
                                    class="flex h-7 w-7 items-center justify-center border border-ink/30 text-ink transition-colors hover:border-ink hover:bg-ink hover:text-paper disabled:cursor-not-allowed disabled:opacity-25"
                                    aria-label="{{ $playlist->name }} çal">
                                <svg class="ml-0.5 h-3 w-3" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7L8 5Z"/></svg>
                            </button>
                        </div>

                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('playlists.edit', $playlist) }}" class="link-ink" aria-label="{{ $playlist->name }} düzenle">düzenle</a>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($playlists->hasPages())
                <div class="mt-8">{{ $playlists->links() }}</div>
            @endif
        @endif
    </div>

    @push('scripts')
        <script>
            const playlistTracks = @json($playlistTracks);

            function playPlaylist(playlistId) {
                const tracks = playlistTracks[playlistId] || [];
                if (!tracks.length) return;
                const first = tracks[0];
                window.playSong(first.title, first.artist, first.cover, first.audioPath, tracks);
            }
        </script>
    @endpush
</x-app-layout>
