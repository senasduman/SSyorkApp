@php
    $formatDuration = function (?int $seconds) {
        if (! $seconds) return '—';
        $minutes = intdiv($seconds, 60);
        $rest = $seconds % 60;
        if ($minutes >= 60) {
            return sprintf('%d:%02d:%02d', intdiv($minutes, 60), $minutes % 60, $rest);
        }
        return sprintf('%d:%02d', $minutes, $rest);
    };

    $coverUrl = fn ($album) => $album && $album->cover_image ? asset('storage/' . $album->cover_image) : '';

    $trackPayload = function ($album) use ($coverUrl) {
        if (! $album) return [];
        $cover = $coverUrl($album);
        return $album->songs
            ->filter(fn ($song) => filled($song->path))
            ->map(fn ($song) => [
                'title' => $song->title,
                'artist' => $album->user->name ?? 'Unknown artist',
                'cover' => $cover,
                'audioPath' => asset('storage/' . $song->path),
            ])
            ->values()
            ->all();
    };

    $albumTracks = $albums->mapWithKeys(fn ($album) => [$album->id => $trackPayload($album)])->all();
    if ($curatedAlbum && ! array_key_exists($curatedAlbum->id, $albumTracks)) {
        $albumTracks[$curatedAlbum->id] = $trackPayload($curatedAlbum);
    }

    $trackIndex = [];
    $allAlbums = $albums->when($curatedAlbum, fn ($collection) => $collection->push($curatedAlbum))->unique('id');
    foreach ($allAlbums as $album) {
        $position = 0;
        foreach ($album->songs as $song) {
            if (! filled($song->path)) continue;
            $trackIndex[$song->id] = $albumTracks[$album->id][$position] ?? null;
            $position++;
        }
    }

    $curatedTracks = $curatedAlbum ? $curatedAlbum->songs->take(6) : collect();
    $curatedPlayable = $curatedAlbum ? count($albumTracks[$curatedAlbum->id] ?? []) > 0 : false;
    $curatedDuration = $curatedAlbum ? $curatedAlbum->songs->sum('duration') : 0;
    $catalogue = $curatedAlbum ? 'SSY-'.str_pad((string) $curatedAlbum->id, 3, '0', STR_PAD_LEFT) : 'SSY-000';

    $days = ['Pazar', 'Pazartesi', 'Salı', 'Çarşamba', 'Perşembe', 'Cuma', 'Cumartesi'];
    $months = ['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran', 'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'];
    $today = $days[now()->dayOfWeek].' '.now()->day.' '.$months[now()->month - 1].' '.now()->year;

    $note = $curatedAlbum?->description
        ?: 'Şapelde iki gece, tek mikrofon, overdub yok. Oda sesi kaldı; radyatörün tıkırtısı da.';
@endphp

<x-app-layout>
    <div class="page mx-auto">

        {{-- Masthead: the archive stamp at the top of the sheet --}}
        <div class="flex items-baseline justify-between gap-6 pb-2 pt-5">
            <p class="eyebrow">Ssyork · Bağımsız arşiv</p>
            <p class="edition-line tnum">{{ $today }}</p>
        </div>
        <div class="rule-double"></div>

        {{-- One idea: the record of the day, laid out like an opened sleeve --}}
        <div class="mt-9 grid gap-x-12 gap-y-10 lg:grid-cols-12 lg:items-start">

            <div class="lg:col-span-7">
                <p class="eyebrow-rust">Bugünün plağı · No. {{ str_pad((string) ($curatedAlbum?->id ?? 1), 2, '0', STR_PAD_LEFT) }}</p>

                <div class="relative mt-4">
                    <h1 class="display pointer-events-none absolute left-[2px] top-[2px] w-full text-rust/25" aria-hidden="true">
                        {{ $curatedAlbum?->title ?? 'Ssyork arşivi' }}
                    </h1>
                    <h1 class="display ink-spread relative text-[clamp(42px,7.2vw,82px)] leading-[0.93]">
                        {{ $curatedAlbum?->title ?? 'Ssyork arşivi' }}
                    </h1>
                </div>

                <div class="mt-5 flex flex-wrap items-baseline gap-x-3 gap-y-1">
                    @if ($curatedAlbum)
                        <a href="{{ route('users.profile', $curatedAlbum->user) }}" class="font-serif text-[17px] italic text-ink/80 transition-colors hover:text-rust">
                            {{ $curatedAlbum->user->name ?? 'Bilinmeyen sanatçı' }}
                        </a>
                        <span class="text-ink/25">·</span>
                        <span class="credit">{{ $curatedAlbum->created_at->format('Y') }}</span>
                        <span class="text-ink/25">·</span>
                        <span class="credit">{{ $curatedAlbum->songs->count() }} parça</span>
                        <span class="text-ink/25">·</span>
                        <span class="credit tnum">{{ $formatDuration($curatedDuration) }}</span>
                    @endif
                </div>

                <p class="mt-6 max-w-[54ch] font-serif text-[17px] leading-[1.72] text-ink/80">
                    <span class="float-left mr-1 mt-1 font-display text-[52px] leading-[0.74] text-rust">{{ mb_substr($note, 0, 1) }}</span>{{ mb_substr($note, 1) }}
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-x-6 gap-y-3">
                    @if ($curatedAlbum && $curatedPlayable)
                        <button type="button" onclick="playAlbum({{ $curatedAlbum->id }})"
                                class="group inline-flex items-baseline gap-2 border-b border-ink pb-1 font-mono text-[11px] uppercase tracking-[0.18em] text-ink transition-colors hover:border-rust hover:text-rust">
                            <span class="font-sans text-[10px] leading-none">▶</span>
                            Kaydı çal
                        </button>
                    @endif
                    @if ($curatedAlbum)
                        <a href="{{ route('albums.show', $curatedAlbum) }}#store" class="link-ink">
                            Kapağı çevir — arkasına bak
                        </a>
                    @endif
                </div>
            </div>

            {{-- The record itself, plus the shelf --}}
            <div class="lg:col-span-5 lg:border-l lg:border-ink/15 lg:pl-10">
                @if ($curatedAlbum)
                    <figure class="-rotate-[1.2deg]">
                        <a href="{{ route('albums.show', $curatedAlbum) }}" class="block">
                            <x-cover :src="$curatedAlbum->cover_image" :title="$curatedAlbum->title" class="sleeve aspect-square w-full border border-ink/25" />
                        </a>
                        <figcaption class="mt-5 flex items-baseline justify-between border-t border-ink/25 pt-2">
                            <span class="credit">{{ $catalogue }}</span>
                            <span class="credit">33⅓ · Stereo</span>
                        </figcaption>
                    </figure>
                @endif

                <div class="mt-8">
                    <div class="flex items-baseline justify-between">
                        <p class="eyebrow">Rafta</p>
                        <a href="{{ route('albums.index') }}" class="link-ink">Tümü</a>
                    </div>
                    <div class="mt-2 border-t border-ink/25">
                        @foreach ($albums->take(5) as $album)
                            <a href="{{ route('albums.show', $album) }}" class="group index-row">
                                <span class="w-7 shrink-0 font-mono text-[10px] tabular-nums text-ink/35">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate font-serif text-[15px] leading-tight text-ink transition-colors group-hover:text-rust">{{ $album->title }}</span>
                                    <span class="mt-0.5 block truncate font-mono text-[9px] uppercase tracking-[0.14em] text-ink/40">{{ $album->user->name ?? '—' }}</span>
                                </span>
                                <span class="shrink-0 font-mono text-[10px] text-ink/30">{{ $album->created_at->format('Y') }}</span>
                            </a>
                        @endforeach
                    </div>
                    <p class="marker mt-3 -rotate-1">rafta beş plak, hepsi çalınır</p>
                </div>
            </div>
        </div>

        {{-- Tracklist + credits: the back of the sleeve, quiet --}}
        @if ($curatedAlbum)
            <section class="mt-14">
                <div class="rule-double"></div>
                <div class="mt-6 grid gap-10 lg:grid-cols-12">
                    <div class="lg:col-span-8">
                        <div class="flex items-baseline justify-between">
                            <h2 class="font-display text-[26px] leading-none">Parça listesi</h2>
                            <span class="credit">{{ $curatedAlbum->songs->count() }} kayıt</span>
                        </div>

                        <div class="mt-4">
                            @foreach ($curatedAlbum->songs as $index => $song)
                                @php $track = $trackIndex[$song->id] ?? null; @endphp
                                <button type="button"
                                        @if ($track) onclick="playTrack({{ $song->id }}, {{ $curatedAlbum->id }})" @endif
                                        class="group grid w-full grid-cols-[2rem_minmax(0,1fr)_auto] items-baseline gap-3 border-b border-ink/15 px-1 py-[9px] text-left transition-colors hover:bg-ink/[0.035]">
                                    <span class="font-mono text-[10px] tabular-nums text-ink/35 transition-colors group-hover:text-rust">
                                        {{ $index < 9 ? '0'.($index + 1) : $index + 1 }}
                                    </span>
                                    <span class="flex min-w-0 items-baseline gap-3">
                                        <span class="truncate font-serif text-[16px] text-ink transition-colors group-hover:text-rust">{{ $song->title }}</span>
                                        <span class="hidden flex-1 border-b border-dotted border-ink/25 sm:block"></span>
                                    </span>
                                    <span class="font-mono text-[11px] tabular-nums text-ink/40">{{ $formatDuration($song->duration) }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <aside class="lg:col-span-4">
                        <p class="eyebrow">Künye</p>
                        <dl class="mt-3 space-y-2 border-t border-ink/25 pt-3 font-serif text-[13.5px] leading-snug">
                            <div class="flex gap-3">
                                <dt class="w-20 shrink-0 font-mono text-[9px] uppercase tracking-[0.14em] text-ink/40">Kayıt</dt>
                                <dd class="text-ink/75">Şapel, Brugge — Kasım 2025</dd>
                            </div>
                            <div class="flex gap-3">
                                <dt class="w-20 shrink-0 font-mono text-[9px] uppercase tracking-[0.14em] text-ink/40">Miks</dt>
                                <dd class="text-ink/75">J. Feld</dd>
                            </div>
                            <div class="flex gap-3">
                                <dt class="w-20 shrink-0 font-mono text-[9px] uppercase tracking-[0.14em] text-ink/40">Master</dt>
                                <dd class="text-ink/75">R. Okonkwo</dd>
                            </div>
                            <div class="flex gap-3">
                                <dt class="w-20 shrink-0 font-mono text-[9px] uppercase tracking-[0.14em] text-ink/40">Kapak</dt>
                                <dd class="text-ink/75">Ssyork arşivi, no. {{ $catalogue }}</dd>
                            </div>
                        </dl>
                        <p class="fineprint mt-4 border-t border-ink/15 pt-3">
                            Tüm hakları sanatçıda. Bu sayfa yalnızca dinlemek için; kaydı satın almak ya da
                            lisanslamak için kapağı çevir.
                        </p>
                    </aside>
                </div>
            </section>
        @endif

        {{-- Colophon: the shop tucked behind the archive --}}
        @if ($supportAlbums->isNotEmpty())
            <section class="mt-14 border-t border-ink/40 pt-4">
                <div class="flex flex-wrap items-baseline justify-between gap-3">
                    <p class="eyebrow">Rafın arkası · Ssyork Direct</p>
                    <p class="fineprint">plak · kaset · dijital · lisans</p>
                </div>

                <div class="mt-4 grid gap-5 sm:grid-cols-[1.35fr_1fr_1fr] sm:gap-6">
                    @foreach ($supportAlbums->take(3) as $album)
                        @php $from = $album->storeItems->min(fn ($item) => $item->starting_price_cents) ?? 0; @endphp
                        <a href="{{ route('albums.show', $album) }}#store" class="group flex items-baseline gap-3 border-l border-ink/25 pl-3 transition-colors hover:border-rust">
                            <x-cover :src="$album->cover_image" :title="$album->title" class="h-11 w-11 shrink-0 border border-ink/20" />
                            <span class="min-w-0 flex-1">
                                <span class="block truncate font-serif text-[15px] text-ink transition-colors group-hover:text-rust">{{ $album->title }}</span>
                                <span class="mt-0.5 block truncate font-mono text-[9px] uppercase tracking-[0.14em] text-ink/40">
                                    {{ $album->user->name }} ·
                                    {{ $album->storeItems->contains('type', 'license') ? 'lisans var' : 'dijital' }}
                                </span>
                                <span class="mt-1 block font-mono text-[10px] tabular-nums text-ink/60">{{ $from > 0 ? '€'.number_format($from / 100, 0)."'dan" : 'fiyat yok' }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    @push('scripts')
        <script>
            const albumTracks = @json($albumTracks);
            const trackIndex = @json($trackIndex);

            function playAlbum(albumId) {
                const tracks = albumTracks[albumId] || [];
                if (!tracks.length) return;
                const first = tracks[0];
                window.playSong(first.title, first.artist, first.cover, first.audioPath, tracks);
            }

            function playTrack(songId, albumId) {
                const track = trackIndex[songId];
                if (!track) return;
                window.playSong(track.title, track.artist, track.cover, track.audioPath, albumTracks[albumId] || [track]);
            }
        </script>
    @endpush
</x-app-layout>
