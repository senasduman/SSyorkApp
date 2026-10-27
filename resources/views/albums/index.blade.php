@php
    $albumTracks = [];
    foreach ($albums as $album) {
        $cover = $album->cover_image ? asset('storage/' . $album->cover_image) : '';
        $albumTracks[$album->id] = $album->songs
            ->filter(fn ($song) => filled($song->path))
            ->map(fn ($song) => [
                'title' => $song->title,
                'artist' => $album->user->name ?? 'Unknown artist',
                'cover' => $cover,
                'audioPath' => asset('storage/' . $song->path),
            ])
            ->values()
            ->all();
    }

    $totalSongs = $albums->sum(fn ($album) => $album->songs->count());
@endphp

<x-app-layout>
    <div class="page mx-auto">

        <div class="flex items-baseline justify-between gap-4 pb-2 pt-5">
            <p class="eyebrow">Katalog · plak rafı</p>
            <p class="edition-line tnum">{{ $albums->count() }} kayıt · {{ $totalSongs }} parça</p>
        </div>
        <div class="rule-double"></div>

        <div class="mt-6 flex flex-wrap items-end justify-between gap-x-8 gap-y-3">
            <div>
                <h1 class="display text-[clamp(34px,5vw,52px)] leading-none">Kayıtlar</h1>
                <p class="mt-2 max-w-[52ch] font-serif text-[15px] leading-[1.65] text-ink/65">
                    Arşivdeki tüm uzunçalarlar, katalog numarasına göre. Her satır çalınabilir;
                    kapağı açmak için başlığa dokun.
                </p>
            </div>

            @if (auth()->user()?->is_artist)
                <a href="{{ route('albums.create') }}" class="btn-ink">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                    Yeni kayıt
                </a>
            @endif
        </div>

        @if ($albums->isEmpty())
            <div class="mt-8 border-t border-ink/25 pt-6">
                <p class="eyebrow">Raf boş</p>
                <p class="mt-3 max-w-md font-serif text-[15px] leading-relaxed text-ink/60">
                    {{ auth()->user()?->is_artist
                        ? 'İlk kaydını yükle; burada katalog numarasıyla yerini alsın.'
                        : 'Takip ettiğin sanatçıların kayıtları burada listelenecek.' }}
                </p>
                @if (auth()->user()?->is_artist)
                    <a href="{{ route('albums.create') }}" class="btn-line mt-4">Kayıt ekle</a>
                @endif
            </div>
        @else
            <div class="mt-7 border-t border-ink/40">
                <div class="hidden items-baseline gap-4 border-b border-ink/20 py-1.5 sm:grid sm:grid-cols-[2.5rem_3.25rem_minmax(0,1fr)_4.5rem_3.5rem_2.5rem]">
                    <span class="font-mono text-[9px] uppercase tracking-[0.18em] text-ink/40">No</span>
                    <span></span>
                    <span class="font-mono text-[9px] uppercase tracking-[0.18em] text-ink/40">Kayıt</span>
                    <span class="text-right font-mono text-[9px] uppercase tracking-[0.18em] text-ink/40">Yıl</span>
                    <span class="text-right font-mono text-[9px] uppercase tracking-[0.18em] text-ink/40">Parça</span>
                    <span></span>
                </div>

                @foreach ($albums as $album)
                    @php $playable = count($albumTracks[$album->id] ?? []) > 0; @endphp
                    <div class="group grid grid-cols-[2.25rem_minmax(0,1fr)] items-center gap-x-3 gap-y-1 border-b border-ink/15 py-3 transition-colors hover:bg-ink/[0.035] sm:grid-cols-[2.5rem_3.25rem_minmax(0,1fr)_4.5rem_3.5rem_2.5rem]">
                        <span class="font-mono text-[10px] tabular-nums text-ink/35">
                            {{ str_pad((string) ($loop->iteration), 2, '0', STR_PAD_LEFT) }}
                        </span>

                        <a href="{{ route('albums.show', $album) }}" class="hidden sm:block">
                            <x-cover :src="$album->cover_image" :title="$album->title" class="h-12 w-12 border border-ink/25" />
                        </a>

                        <div class="min-w-0">
                            <a href="{{ route('albums.show', $album) }}" class="block truncate font-display text-[20px] leading-tight text-ink transition-colors group-hover:text-rust">
                                {{ $album->title }}
                            </a>
                            <p class="mt-0.5 flex flex-wrap items-baseline gap-x-2 gap-y-0.5 font-mono text-[9px] uppercase tracking-[0.14em] text-ink/45">
                                <a href="{{ route('users.profile', $album->user) }}" class="transition-colors hover:text-rust">{{ $album->user->name ?? 'Bilinmeyen' }}</a>
                                <span class="text-ink/20 sm:hidden">·</span>
                                <span class="tnum sm:hidden">{{ $album->created_at->format('Y') }}</span>
                                <span class="text-ink/20 sm:hidden">·</span>
                                <span class="tnum sm:hidden">{{ $album->songs->count() }} parça</span>
                            </p>
                        </div>

                        <span class="hidden text-right font-mono text-[11px] tabular-nums text-ink/45 sm:block">{{ $album->created_at->format('Y') }}</span>
                        <span class="hidden text-right font-mono text-[11px] tabular-nums text-ink/45 sm:block">{{ $album->songs->count() }}</span>

                        <div class="col-span-2 flex justify-end sm:col-span-1">
                            <button type="button"
                                    onclick="playAlbum({{ $album->id }})"
                                    @disabled(! $playable)
                                    class="flex h-7 w-7 items-center justify-center border border-ink/30 text-ink transition-colors hover:border-ink hover:bg-ink hover:text-paper disabled:cursor-not-allowed disabled:opacity-25"
                                    aria-label="{{ $album->title }} çal">
                                <svg class="ml-0.5 h-3 w-3" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7L8 5Z"/></svg>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <p class="marker mt-4 -rotate-1">rafta {{ $albums->count() }} plak, hepsi çalınır</p>
        @endif
    </div>

    @push('scripts')
        <script>
            const albumTracks = @json($albumTracks);

            function playAlbum(albumId) {
                const tracks = albumTracks[albumId] || [];
                if (!tracks.length) return;
                const first = tracks[0];
                window.playSong(first.title, first.artist, first.cover, first.audioPath, tracks);
            }
        </script>
    @endpush
</x-app-layout>
