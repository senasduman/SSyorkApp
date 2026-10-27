@php
    $artist = $playlist->user;
    $firstSong = $playlist->songs->first();
    $cover = $playlist->cover_image ?: $firstSong?->album?->cover_image;
    $coverUrl = $cover ? asset('storage/' . $cover) : '';
    $isLiked = $playlist->isLikedBy(auth()->user());
    $isOwner = auth()->id() === $playlist->user_id;
    $isLikedMusic = (bool) $playlist->is_liked;

    $formatDuration = function (?int $seconds) {
        if (! $seconds) return '—';
        $minutes = intdiv($seconds, 60);
        $rest = $seconds % 60;
        if ($minutes >= 60) {
            return sprintf('%d:%02d:%02d', intdiv($minutes, 60), $minutes % 60, $rest);
        }
        return sprintf('%d:%02d', $minutes, $rest);
    };

    $tracks = [];
    $trackPositions = [];
    $position = 0;
    foreach ($playlist->songs as $song) {
        if (! filled($song->path) || ! $song->album) {
            continue;
        }
        $tracks[] = [
            'title' => $song->title,
            'artist' => $song->album->user->name ?? 'Bilinmeyen sanatçı',
            'cover' => $song->album->cover_image ? asset('storage/' . $song->album->cover_image) : '',
            'audioPath' => asset('storage/' . $song->path),
        ];
        $trackPositions[$song->id] = $position;
        $position++;
    }

    $totalDuration = $playlist->songs->sum('duration');
    $indexNo = 'MIX-'.str_pad((string) $playlist->id, 3, '0', STR_PAD_LEFT);
@endphp

<x-app-layout>
    <div class="page mx-auto">

        <div class="flex flex-wrap items-baseline justify-between gap-3 pb-2 pt-5">
            <a href="{{ route('playlists.index') }}" class="link-ink">← Kütüphane</a>
            <p class="edition-line tnum">{{ $indexNo }} · {{ $playlist->updated_at->format('d.m.Y') }}</p>
        </div>
        <div class="rule-double"></div>

        {{-- The mixtape card --}}
        <section class="mt-8 grid gap-x-12 gap-y-8 lg:grid-cols-12 lg:items-start">

            <figure class="lg:col-span-4">
                <div class="relative -rotate-[1.2deg]">
                    <x-cover :src="$cover" :title="$playlist->name" class="sleeve aspect-square w-full border border-ink/25" />
                    <span class="absolute -bottom-3 left-4 border border-ink/40 bg-paper-4 px-2 py-1 font-mono text-[9px] uppercase tracking-[0.2em] text-ink/60">
                        {{ $indexNo }}
                    </span>
                </div>
                <figcaption class="mt-7 flex items-baseline justify-between border-t border-ink/25 pt-2">
                    <span class="credit">{{ $playlist->songs->count() }} parça · {{ $formatDuration($totalDuration) }}</span>
                    <span class="credit">{{ $playlist->is_public ? 'paylaşılabilir' : 'yalnızca sana' }}</span>
                </figcaption>
            </figure>

            <div class="lg:col-span-8">
                <p class="eyebrow-rust">{{ $isLikedMusic ? 'Beğenilen parçalar · otomatik liste' : 'Mikstape · kişisel liste' }}</p>

                <div class="relative mt-3">
                    <h1 class="display pointer-events-none absolute left-[2px] top-[2px] w-full text-[clamp(34px,5.4vw,58px)] leading-[0.95] text-rust/25" aria-hidden="true">{{ $playlist->name }}</h1>
                    <h1 class="display ink-spread relative text-[clamp(34px,5.4vw,58px)] leading-[0.95]">{{ $playlist->name }}</h1>
                </div>

                <div class="mt-5 flex flex-wrap items-center gap-x-3 gap-y-1.5">
                    <a href="{{ route('users.profile', $artist) }}" class="inline-flex items-center gap-2 font-serif text-[15px] text-ink/85 transition-colors hover:text-rust">
                        <x-avatar :user="$artist" size="h-6 w-6" text="text-[10px]" />
                        {{ $artist->name ?? 'Ssyork' }}
                    </a>
                    <span class="text-ink/25">·</span>
                    <span class="credit">{{ $formatDuration($totalDuration) }}</span>
                    <span class="text-ink/25">·</span>
                    <span class="credit" id="playlist-like-count">{{ $playlist->likes()->count() }} beğeni</span>
                </div>

                @if ($playlist->description)
                    <p class="mt-5 max-w-[56ch] border-l-2 border-rust/40 pl-4 font-serif text-[15.5px] italic leading-[1.68] text-ink/75">
                        {{ $playlist->description }}
                    </p>
                @else
                    <p class="mt-5 max-w-[56ch] border-l-2 border-ink/20 pl-4 font-serif text-[15px] italic leading-[1.68] text-ink/50">
                        {{ $isOwner
                            ? 'Bu listeye bir not eklemek için düzenle.'
                            : 'Liste sahibi bir not bırakmadı.' }}
                    </p>
                @endif

                <div class="mt-7 flex flex-wrap items-center gap-x-6 gap-y-3">
                    @if (count($tracks))
                        <button type="button" onclick="playPlaylist()"
                                class="inline-flex items-baseline gap-2 border-b border-ink pb-1 font-mono text-[11px] uppercase tracking-[0.18em] text-ink transition-colors hover:border-rust hover:text-rust">
                            <span class="font-sans text-[10px] leading-none">▶</span>
                            Baştan çal
                        </button>
                    @endif

                    <button type="button" onclick="togglePlaylistLike(this)"
                            data-playlist-id="{{ $playlist->id }}"
                            data-liked="{{ $isLiked ? 'true' : 'false' }}"
                            class="inline-flex items-baseline gap-2 border-b pb-1 font-mono text-[11px] uppercase tracking-[0.18em] transition-colors {{ $isLiked ? 'border-rust text-rust' : 'border-ink/30 text-ink/60 hover:border-clay hover:text-rust' }}"
                            aria-label="Listeyi beğen" title="Listeyi beğen">
                        <svg class="h-3 w-3 translate-y-[1px]" viewBox="0 0 24 24" fill="{{ $isLiked ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 0 0 0-7.78Z"/>
                        </svg>
                        {{ $isLiked ? 'beğenildi' : 'beğen' }}
                    </button>

                    <button type="button" onclick="copyPlaylistLink()" class="link-ink">Bağlantıyı kopyala</button>

                    @if ($isOwner && ! $isLikedMusic)
                        <a href="{{ route('playlists.edit', $playlist) }}" class="link-ink">Düzenle</a>
                    @endif
                </div>

                {{-- Small credits table --}}
                <dl class="mt-8 grid grid-cols-2 gap-x-6 gap-y-2 border-t border-ink/25 pt-3 font-serif text-[13.5px] leading-snug sm:grid-cols-4">
                    <div>
                        <dt class="font-mono text-[9px] uppercase tracking-[0.14em] text-ink/40">Görünüm</dt>
                        <dd class="mt-0.5 text-ink/75">{{ $playlist->is_public ? 'Herkese açık' : 'Özel' }}</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[9px] uppercase tracking-[0.14em] text-ink/40">Parça</dt>
                        <dd class="mt-0.5 tnum text-ink/75">{{ $playlist->songs->count() }}</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[9px] uppercase tracking-[0.14em] text-ink/40">Süre</dt>
                        <dd class="mt-0.5 tnum text-ink/75">{{ $formatDuration($totalDuration) }}</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[9px] uppercase tracking-[0.14em] text-ink/40">Son dokunuş</dt>
                        <dd class="mt-0.5 tnum text-ink/75">{{ $playlist->updated_at->format('d.m.Y') }}</dd>
                    </div>
                </dl>
            </div>
        </section>

        {{-- Tracklist --}}
        <section class="mt-14">
            <div class="rule-double"></div>

            <div class="mt-6 flex flex-wrap items-baseline justify-between gap-3">
                <h2 class="font-display text-[27px] leading-none">Parça listesi</h2>
                <p class="fineprint">
                    {{ count($tracks) ? 'bir parçaya dokun, çalmaya başlar' : 'bu listede henüz dinlenebilir parça yok' }}
                </p>
            </div>

            @if ($playlist->songs->isEmpty())
                <div class="mt-5 border-t border-ink/25 pt-4">
                    <p class="eyebrow">Liste boş</p>
                    <p class="mt-2 max-w-[52ch] font-serif text-[15px] leading-relaxed text-ink/60">
                        {{ $isOwner
                            ? 'Bir albümden parça ekle; liste burada, sırasıyla basılsın.'
                            : 'Bu listede henüz parça yok.' }}
                    </p>
                    @if ($isOwner && ! $isLikedMusic)
                        <a href="{{ route('playlists.edit', $playlist) }}" class="btn-line mt-4">Parça ekle</a>
                    @endif
                </div>
            @else
                <div class="mt-5 border-t border-ink/40">
                    <div class="hidden items-baseline gap-4 border-b border-ink/20 py-1.5 sm:grid sm:grid-cols-[2.25rem_minmax(0,1fr)_11rem_3.5rem_1.5rem]">
                        <span class="font-mono text-[9px] uppercase tracking-[0.18em] text-ink/40">No</span>
                        <span class="font-mono text-[9px] uppercase tracking-[0.18em] text-ink/40">Parça</span>
                        <span class="font-mono text-[9px] uppercase tracking-[0.18em] text-ink/40">Albüm</span>
                        <span class="text-right font-mono text-[9px] uppercase tracking-[0.18em] text-ink/40">Süre</span>
                        <span></span>
                    </div>

                    @foreach ($playlist->songs as $index => $song)
                        @php $trackIndex = $trackPositions[$song->id] ?? null; @endphp
                        <div class="group grid grid-cols-[2rem_minmax(0,1fr)_auto] items-baseline gap-x-4 gap-y-0.5 border-b border-ink/15 px-1 py-[10px] transition-colors hover:bg-ink/[0.035] sm:grid-cols-[2.25rem_minmax(0,1fr)_11rem_3.5rem_1.5rem] sm:items-center">
                            <span class="font-mono text-[10px] tabular-nums text-ink/35">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>

                            <button type="button"
                                    @if ($trackIndex !== null) onclick="playTrack({{ $trackIndex }})" @endif
                                    class="flex min-w-0 items-baseline gap-2 text-left">
                                <span class="truncate font-serif text-[16px] text-ink transition-colors group-hover:text-rust">{{ $song->title }}</span>
                                <span class="hidden flex-1 border-b border-dotted border-ink/25 sm:block"></span>
                                <span class="truncate font-mono text-[9px] uppercase tracking-[0.14em] text-ink/40 sm:hidden">{{ $song->album?->user->name ?? 'Bilinmeyen sanatçı' }}</span>
                            </button>

                            <span class="hidden truncate font-mono text-[9px] uppercase tracking-[0.14em] text-ink/40 sm:block">
                                {{ $song->album?->title }}
                            </span>

                            <span class="col-start-3 row-start-1 text-right font-mono text-[11px] tabular-nums text-ink/45 sm:col-start-auto sm:row-start-auto">
                                {{ $formatDuration($song->duration) }}
                            </span>

                            @if ($isOwner)
                                <form method="POST" action="{{ route('playlists.removeSong', [$playlist, $song]) }}" class="hidden justify-self-end sm:col-start-auto sm:flex">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="flex h-5 w-5 items-center justify-center text-ink/25 opacity-0 transition-colors hover:text-clay group-hover:opacity-100"
                                            aria-label="{{ $song->title }} parçasını listeden çıkar">
                                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>

                <p class="marker mt-4 rotate-[-0.6deg]">{{ $isLikedMusic ? 'kalp attığın her şey burada birikiyor' : 'sıra önemli, liste bir akış' }}</p>
            @endif
        </section>

        <div class="mt-12 border-t border-ink/25 pt-3">
            <p class="edition-line">Ssyork · {{ $indexNo }} · {{ $playlist->name }} · {{ $playlist->songs->count() }} parça</p>
        </div>
    </div>

    @push('scripts')
        <script>
            const playlistTracks = @json($tracks);

            function playPlaylist() {
                if (!playlistTracks.length) return;
                const first = playlistTracks[0];
                window.playSong(first.title, first.artist, first.cover, first.audioPath, playlistTracks);
            }

            function playTrack(index) {
                const track = playlistTracks[index];
                if (!track) return;
                window.playSong(track.title, track.artist, track.cover, track.audioPath, playlistTracks);
            }

            async function togglePlaylistLike(button) {
                const playlistId = button.dataset.playlistId;
                try {
                    const response = await fetch(`/playlists/${playlistId}/like`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                    });
                    const data = await response.json();
                    if (!data.success) return;

                    button.dataset.liked = data.liked ? 'true' : 'false';
                    button.classList.toggle('border-rust', data.liked);
                    button.classList.toggle('text-rust', data.liked);
                    button.classList.toggle('border-ink/30', !data.liked);
                    button.classList.toggle('text-ink/60', !data.liked);
                    button.querySelector('svg').setAttribute('fill', data.liked ? 'currentColor' : 'none');
                    button.lastChild.textContent = data.liked ? ' beğenildi' : ' beğen';

                    const counter = document.getElementById('playlist-like-count');
                    if (counter) counter.textContent = `${data.likes_count} beğeni`;
                } catch (error) {
                    console.error('Liste beğenisi güncellenemedi', error);
                }
            }

            function copyPlaylistLink() {
                navigator.clipboard?.writeText(window.location.href).then(() => {
                    if (window.showToast) window.showToast('Bağlantı kopyalandı', 'success');
                });
            }
        </script>
    @endpush
</x-app-layout>
