@php
    $coverUrl = fn ($album) => $album && $album->cover_image ? asset('storage/' . $album->cover_image) : '';
    $formatDuration = function (?int $seconds) {
        if (! $seconds) return '—';
        $minutes = intdiv($seconds, 60);
        return sprintf('%d:%02d', $minutes, $seconds % 60);
    };

    $tracks = $songs
        ->filter(fn ($song) => filled($song->path) && $song->album)
        ->map(fn ($song) => [
            'title' => $song->title,
            'artist' => $song->album->user->name ?? 'Bilinmeyen sanatçı',
            'cover' => $coverUrl($song->album),
            'audioPath' => asset('storage/' . $song->path),
        ])
        ->values()
        ->all();

    $trackMap = [];
    $position = 0;
    foreach ($songs as $song) {
        if (! filled($song->path) || ! $song->album) continue;
        $trackMap[$song->id] = $position++;
    }

    $total = $albums->count() + $songs->count() + $playlists->count();
    $isEmpty = $albums->isEmpty() && $songs->isEmpty() && $playlists->isEmpty();
@endphp

<x-app-layout>
    <div class="page mx-auto">

        <div class="flex flex-wrap items-baseline justify-between gap-3 pb-2 pt-5">
            <p class="eyebrow">Arşiv · indeks</p>
            <p class="edition-line tnum">{{ $q !== '' ? $total.' eşleşme' : $total.' kayıt' }}</p>
        </div>
        <div class="rule-double"></div>

        <div class="mt-6 grid gap-x-12 gap-y-7 lg:grid-cols-[minmax(0,1fr)_minmax(0,360px)] lg:items-end">
            <div>
                <h1 class="display text-[clamp(34px,5vw,52px)] leading-none">
                    @if ($q !== '')
                        “{{ $q }}”
                    @else
                        Arşivde ara
                    @endif
                </h1>
                <p class="mt-2 max-w-[52ch] font-serif text-[15px] leading-[1.65] text-ink/65">
                    @if ($q !== '')
                        Kayıt, parça ve herkese açık listeler arasında bulunanlar. Aradığın burada yoksa
                        sanatçı adıyla ya da albüm başlığıyla yeniden dene.
                    @else
                        Kayıt adı, sanatçı, parça ya da liste adı yaz. Arşivdeki her şey tek indekste.
                    @endif
                </p>
            </div>

            <form method="GET" action="{{ route('search') }}" class="flex items-baseline gap-3 border-b border-ink pb-1.5">
                <input type="search" name="q" value="{{ $q }}" placeholder="ne arıyorsun?"
                       class="min-w-0 flex-1 border-0 bg-transparent px-0 py-1 font-serif text-[17px] text-ink placeholder:text-ink/30 focus:ring-0 [&::-webkit-search-cancel-button]:hidden"
                       autofocus>
                <button type="submit" class="shrink-0 font-mono text-[10px] uppercase tracking-[0.16em] text-ink/55 transition-colors hover:text-rust">
                    ara →
                </button>
            </form>
        </div>

        @if ($isEmpty)
            <section class="mt-10 border-t border-ink/25 pt-6">
                <p class="eyebrow-rust">Eşleşme yok</p>
                <h2 class="display mt-2 text-[26px] leading-tight">Bu kelime arşivde geçmiyor.</h2>
                <p class="mt-2 max-w-[54ch] font-serif text-[15px] leading-[1.7] text-ink/65">
                    @if ($q !== '')
                        “{{ $q }}” için kayıt, parça ya da liste bulunamadı. Daha kısa bir kelime dene;
                        sanatçı adları ve albüm başlıkları da aranıyor.
                    @else
                        Arşiv boş görünüyor. Kayıtlar yüklendiğinde bu indeks kendini doldurur.
                    @endif
                </p>
                <div class="mt-5 flex flex-wrap items-baseline gap-x-6 gap-y-2">
                    <a href="{{ route('albums.index') }}" class="btn-line">Kataloğa bak</a>
                    <a href="{{ route('search') }}" class="link-ink">aramayı temizle</a>
                </div>
            </section>
        @endif

        @if ($albums->isNotEmpty())
            <section class="mt-10 grid gap-x-10 gap-y-3 border-t border-ink/40 pt-4 lg:grid-cols-[8.5rem_minmax(0,1fr)]">
                <div>
                    <p class="font-display text-[19px] leading-none">Kayıtlar</p>
                    <p class="credit mt-1.5 tnum">{{ $albums->count() }} sonuç</p>
                </div>

                <div>
                    @foreach ($albums as $album)
                        <a href="{{ route('albums.show', $album) }}"
                           class="group flex items-baseline gap-3 border-b border-ink/15 py-2.5 transition-colors hover:bg-ink/[0.035]">
                            <span class="w-5 shrink-0 font-mono text-[10px] tabular-nums text-ink/30">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <x-cover :src="$album->cover_image" :title="$album->title" class="h-10 w-10 shrink-0 border border-ink/25" />
                            <span class="min-w-0 flex-1">
                                <span class="block truncate font-serif text-[16px] text-ink transition-colors group-hover:text-rust">{{ $album->title }}</span>
                                <span class="mt-0.5 block truncate font-mono text-[9px] uppercase tracking-[0.14em] text-ink/45">
                                    {{ $album->user->name ?? 'Bilinmeyen sanatçı' }}
                                    <span class="text-ink/20">·</span>
                                    {{ $album->songs->count() }} parça
                                </span>
                            </span>
                            <span class="hidden shrink-0 font-mono text-[10px] tabular-nums text-ink/40 sm:block">{{ $album->created_at->format('Y') }}</span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($songs->isNotEmpty())
            <section class="mt-10 grid gap-x-10 gap-y-3 border-t border-ink/40 pt-4 lg:grid-cols-[8.5rem_minmax(0,1fr)]">
                <div>
                    <p class="font-display text-[19px] leading-none">Parçalar</p>
                    <p class="credit mt-1.5 tnum">{{ $songs->count() }} sonuç</p>
                    <p class="fineprint mt-1">dokun, çalmaya başlar</p>
                </div>

                <div>
                    @foreach ($songs as $song)
                        @php $trackPosition = $trackMap[$song->id] ?? null; @endphp
                        <button type="button"
                                @if ($trackPosition !== null) onclick="playSearchTrack({{ $trackPosition }})" @endif
                                class="group flex w-full items-baseline gap-3 border-b border-ink/15 px-1 py-2.5 text-left transition-colors hover:bg-ink/[0.035]">
                            <span class="w-5 shrink-0 font-mono text-[10px] tabular-nums text-ink/30">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="min-w-0 flex-1">
                                <span class="block truncate font-serif text-[15.5px] text-ink transition-colors group-hover:text-rust">{{ $song->title }}</span>
                                <span class="mt-0.5 block truncate font-mono text-[9px] uppercase tracking-[0.14em] text-ink/45">
                                    {{ $song->album?->user->name ?? 'Bilinmeyen sanatçı' }}
                                    <span class="text-ink/20">·</span>
                                    {{ $song->album?->title }}
                                </span>
                            </span>
                            @if ($trackPosition === null)
                                <span class="hidden shrink-0 font-mono text-[9px] uppercase tracking-[0.14em] text-ink/30 sm:block">dinlenemiyor</span>
                            @endif
                            <span class="w-10 shrink-0 text-right font-mono text-[11px] tabular-nums text-ink/45">{{ $formatDuration($song->duration) }}</span>
                        </button>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($playlists->isNotEmpty())
            <section class="mt-10 grid gap-x-10 gap-y-3 border-t border-ink/40 pt-4 lg:grid-cols-[8.5rem_minmax(0,1fr)]">
                <div>
                    <p class="font-display text-[19px] leading-none">Listeler</p>
                    <p class="credit mt-1.5 tnum">{{ $playlists->count() }} sonuç</p>
                </div>

                <div>
                    @foreach ($playlists as $playlist)
                        <a href="{{ route('playlists.show', $playlist) }}"
                           class="group flex items-baseline gap-3 border-b border-ink/15 py-2.5 transition-colors hover:bg-ink/[0.035]">
                            <span class="w-5 shrink-0 font-mono text-[10px] tabular-nums text-ink/30">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <x-cover :src="$playlist->cover_image" :title="$playlist->name" class="h-10 w-10 shrink-0 border border-ink/25" />
                            <span class="min-w-0 flex-1">
                                <span class="block truncate font-serif text-[16px] text-ink transition-colors group-hover:text-rust">{{ $playlist->name }}</span>
                                <span class="mt-0.5 block truncate font-mono text-[9px] uppercase tracking-[0.14em] text-ink/45">
                                    {{ $playlist->user->name ?? 'Ssyork' }}
                                    <span class="text-ink/20">·</span>
                                    {{ $playlist->songs_count }} parça
                                </span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        <div class="mt-10 flex flex-wrap items-baseline justify-between gap-3 border-t border-ink/25 pt-3">
            <p class="edition-line">Ssyork · birleşik indeks · kayıt + parça + liste</p>
            <a href="{{ route('dashboard') }}" class="link-ink">rafa dön</a>
        </div>
    </div>

    @push('scripts')
        <script>
            const searchTracks = @json($tracks);

            function playSearchTrack(index) {
                const track = searchTracks[index];
                if (!track) return;
                window.playSong(track.title, track.artist, track.cover, track.audioPath, searchTracks);
            }
        </script>
    @endpush
</x-app-layout>
