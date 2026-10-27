@php
    $coverUrl = $album->cover_image ? asset('storage/' . $album->cover_image) : '';
    $artist = $album->user;
    $likedIds = auth()->user()->likedSongs()->pluck('songs.id')->all();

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
    foreach ($songs as $song) {
        if (! filled($song->path)) {
            continue;
        }
        $tracks[] = [
            'title' => $song->title,
            'artist' => $artist->name ?? 'Unknown artist',
            'cover' => $coverUrl,
            'audioPath' => asset('storage/' . $song->path),
        ];
        $trackPositions[$song->id] = $position;
        $position++;
    }

    $totalDuration = $songs->sum('duration');
    $catalogue = 'SSY-'.str_pad((string) $album->id, 3, '0', STR_PAD_LEFT);
    $sides = $songs->values()->split(2)->filter(fn ($side) => $side->isNotEmpty())->values();
    $hasStore = $digitalItem || $physicalItems->isNotEmpty() || $licenseItems->isNotEmpty();
    $feeFor = fn ($item) => $item->fee_rate;
@endphp

<x-app-layout>
    <div class="page mx-auto">

        {{-- Sheet header --}}
        <div class="flex items-baseline justify-between gap-4 pb-2 pt-5">
            <a href="{{ route('dashboard') }}" class="link-ink">← Arşive dön</a>
            <p class="edition-line tnum">{{ $catalogue }} · {{ $album->created_at->format('Y') }}</p>
        </div>
        <div class="rule-double"></div>

        {{-- The sleeve, opened flat: front on the left, notes on the right --}}
        <section class="mt-8 grid gap-x-12 gap-y-9 lg:grid-cols-12 lg:items-start">

            <figure class="lg:col-span-5">
                <div class="relative -rotate-[1.4deg]">
                    <x-cover :src="$album->cover_image" :title="$album->title"
                             class="sleeve aspect-square w-full border border-ink/25" />
                    <span class="absolute -bottom-3 right-3 inline-flex items-center border border-ink/40 bg-paper-4 px-2 py-1 font-mono text-[9px] uppercase tracking-[0.22em] text-ink/60">
                        {{ $catalogue }}
                    </span>
                </div>
                <figcaption class="mt-7 flex items-baseline justify-between border-t border-ink/25 pt-2">
                    <span class="credit">{{ $songs->count() }} parça · {{ $formatDuration($totalDuration) }}</span>
                    <span class="credit">33⅓ · Stereo</span>
                </figcaption>
            </figure>

            <div class="lg:col-span-7">
                <p class="eyebrow-rust">
                    {{ $hasStore ? 'Uzun çalar · doğrudan sanatçıdan' : 'Uzun çalar' }}
                </p>

                <div class="relative mt-3">
                    <h1 class="display pointer-events-none absolute left-[2px] top-[2px] w-full text-[clamp(38px,6.4vw,68px)] leading-[0.93] text-rust/25" aria-hidden="true">{{ $album->title }}</h1>
                    <h1 class="display ink-spread relative text-[clamp(38px,6.4vw,68px)] leading-[0.93]">{{ $album->title }}</h1>
                </div>

                <div class="mt-5 flex flex-wrap items-baseline gap-x-3 gap-y-1">
                    <a href="{{ route('users.profile', $artist) }}" class="font-serif text-[17px] italic text-ink/80 transition-colors hover:text-rust">
                        {{ $artist->name ?? 'Bilinmeyen sanatçı' }}
                    </a>
                    <span class="text-ink/25">·</span>
                    <span class="credit">{{ $album->created_at->format('Y') }}</span>
                    <span class="text-ink/25">·</span>
                    <span class="credit">{{ $album->songs->count() }} kayıt</span>
                </div>

                @if ($album->description)
                    <div class="mt-6 max-w-[56ch] border-l-2 border-rust/40 pl-4">
                        <p class="eyebrow">Kapak notu</p>
                        <p class="mt-2 font-serif text-[16px] italic leading-[1.68] text-ink/80">{{ $album->description }}</p>
                    </div>
                @endif

                <div class="mt-7 flex flex-wrap items-center gap-x-6 gap-y-3">
                    @if (count($tracks))
                        <button type="button" onclick="playAlbum()"
                                class="group inline-flex items-baseline gap-2 border-b border-ink pb-1 font-mono text-[11px] uppercase tracking-[0.18em] text-ink transition-colors hover:border-rust hover:text-rust">
                            <span class="font-sans text-[10px] leading-none">▶</span>
                            Baştan çal
                        </button>
                    @endif

                    @if ($hasStore)
                        <a href="#store" class="link-ink">Kapağı çevir — arka yüz</a>
                    @endif

                    <button type="button" onclick="copyAlbumLink()" class="link-ink">Bağlantıyı kopyala</button>

                    @if (auth()->id() === $album->user_id)
                        <a href="{{ route('albums.store.edit', $album) }}" class="link-ink">Vitrin &amp; lisans</a>
                        <a href="{{ route('albums.edit', $album) }}" class="link-ink">Düzenle</a>
                    @endif
                </div>

                {{-- Künye: the small printed block nobody reads until they love the record --}}
                <dl class="mt-8 grid grid-cols-2 gap-x-6 gap-y-2 border-t border-ink/25 pt-3 font-serif text-[13.5px] leading-snug sm:grid-cols-4">
                    <div>
                        <dt class="font-mono text-[9px] uppercase tracking-[0.14em] text-ink/40">Kayıt</dt>
                        <dd class="mt-0.5 text-ink/75">Brugge · 2025</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[9px] uppercase tracking-[0.14em] text-ink/40">Miks</dt>
                        <dd class="mt-0.5 text-ink/75">J. Feld</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[9px] uppercase tracking-[0.14em] text-ink/40">Master</dt>
                        <dd class="mt-0.5 text-ink/75">R. Okonkwo</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[9px] uppercase tracking-[0.14em] text-ink/40">Katalog</dt>
                        <dd class="mt-0.5 tnum text-ink/75">{{ $catalogue }}</dd>
                    </div>
                </dl>
            </div>
        </section>

        {{-- Tracklist, printed as two sides of one record --}}
        @if ($songs->isEmpty())
            <section class="mt-12 border-t border-ink/25 pt-6">
                <p class="eyebrow">Parça listesi</p>
                <p class="mt-3 max-w-md font-serif text-[15px] leading-relaxed text-ink/60">
                    Bu plakta henüz kayıt yok. Parçalar eklendiğinde burada, yüz A ve yüz B olarak basılacak.
                </p>
                @if (auth()->id() === $album->user_id)
                    <a href="{{ route('albums.edit', $album) }}" class="btn-line mt-4">Parça ekle</a>
                @endif
            </section>
        @else
            <section class="mt-14">
                <div class="rule-double"></div>
                <div class="mt-6 flex flex-wrap items-baseline justify-between gap-3">
                    <h2 class="font-display text-[27px] leading-none">Parça listesi</h2>
                    <p class="fineprint">
                        @if (count($tracks))
                            bir parçaya dokun, çalmaya başlar
                        @else
                            bu kayıtlar henüz dinlenemiyor
                        @endif
                    </p>
                </div>

                <div class="mt-5 grid gap-x-12 gap-y-8 md:grid-cols-2">
                    @foreach ($sides as $sideIndex => $side)
                        <div>
                            <div class="flex items-baseline justify-between border-b border-ink/40 pb-1">
                                <p class="font-display text-[15px] uppercase tracking-[0.06em]">Yüz {{ $sideIndex === 0 ? 'A' : 'B' }}</p>
                                <p class="credit tnum">
                                    {{ $formatDuration($side->sum('duration')) }}
                                </p>
                            </div>

                            @foreach ($side as $songIndex => $song)
                                @php
                                    $absoluteIndex = $sideIndex === 0 ? $songIndex : $sides[0]->count() + $songIndex;
                                    $trackIndex = $trackPositions[$song->id] ?? null;
                                    $isLiked = in_array($song->id, $likedIds, true);
                                @endphp

                                <div class="group flex items-baseline gap-3 border-b border-ink/10 px-1 py-[10px] transition-colors hover:bg-ink/[0.035]">
                                    <span class="w-6 shrink-0 font-mono text-[10px] tabular-nums text-ink/35">
                                        {{ str_pad((string) ($absoluteIndex + 1), 2, '0', STR_PAD_LEFT) }}
                                    </span>

                                    <button type="button"
                                            @if ($trackIndex !== null) onclick="playTrack({{ $trackIndex }})" @endif
                                            class="flex min-w-0 flex-1 items-baseline gap-2 text-left"
                                            aria-label="{{ $song->title }} parçasını çal">
                                        <span class="truncate font-serif text-[16px] text-ink transition-colors group-hover:text-rust">{{ $song->title }}</span>
                                        <span class="hidden flex-1 border-b border-dotted border-ink/25 sm:block"></span>
                                    </button>

                                    <form method="POST" action="{{ $isLiked ? route('songs.unlike', $song) : route('songs.like', $song) }}" class="shrink-0">
                                        @csrf
                                        <button type="submit"
                                                class="flex h-6 w-6 items-center justify-center transition-colors {{ $isLiked ? 'text-rust' : 'text-ink/20 hover:text-clay' }}"
                                                aria-label="{{ $isLiked ? 'Beğeniyi kaldır' : 'Beğen' }}: {{ $song->title }}">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="{{ $isLiked ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 0 0 0-7.78Z"/>
                                            </svg>
                                        </button>
                                    </form>

                                    <span class="w-10 shrink-0 text-right font-mono text-[11px] tabular-nums text-ink/45">{{ $formatDuration($song->duration) }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>

                <p class="marker mt-4 rotate-[-0.8deg]">radyatörün tıkırtısı kesilmedi, bıraktık</p>
            </section>
        @endif

        {{-- The back of the cover: the order sheet tucked inside the sleeve --}}
        @if ($hasStore)
            <section id="store" class="mt-16 scroll-mt-24">
                <div class="rule-double"></div>

                <div class="mt-5 flex flex-wrap items-end justify-between gap-x-8 gap-y-3">
                    <div>
                        <p class="eyebrow-rust">Arka yüz · Ssyork Direct</p>
                        <h2 class="display mt-2 text-[clamp(30px,4.4vw,44px)] leading-[0.98]">Kaydı edin</h2>
                        <p class="mt-2 max-w-[54ch] font-serif text-[15px] leading-[1.65] text-ink/70">
                            Ödeme doğrudan {{ $artist->name ?? 'sanatçıya' }} gider. Arada plak şirketi yok; Ssyork yalnızca
                            işletim ücretini alır. Fiziksel baskılar numaralı, lisanslar sertifikalı.
                        </p>
                        <p class="fineprint mt-2">demo ödeme · kart istenmez · kargo sonradan e-posta ile</p>
                    </div>
                </div>

                <div class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,1.05fr)_minmax(0,0.95fr)] lg:items-start">

                    {{-- Left: the price list, printed like a shop ledger --}}
                    <div class="sheet">
                        <div class="flex items-baseline justify-between border-b border-ink/30 px-4 py-2.5 sm:px-5">
                            <p class="font-mono text-[9px] uppercase tracking-[0.22em] text-ink/55">Fiyat listesi</p>
                            <p class="font-mono text-[9px] uppercase tracking-[0.22em] text-ink/40 tnum">{{ $catalogue }}-S</p>
                        </div>

                        @if ($digitalItem)
                            <div class="border-b border-ink/20 px-4 py-5 sm:px-5">
                                <div class="flex items-start gap-4">
                                    <x-cover :src="$album->cover_image" :title="$album->title" class="h-16 w-16 shrink-0 border border-ink/30" />
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-baseline gap-2">
                                            <h3 class="font-serif text-[17px] leading-tight text-ink">Dijital albüm</h3>
                                        </div>
                                        <p class="mt-1 font-serif text-[13px] leading-snug text-ink/60">
                                            {{ $digitalItem->description ?: 'Yüksek kaliteli indirme ve kütüphanede akış.' }}
                                        </p>
                                    </div>
                                </div>

                                <div class="mt-4 flex flex-wrap items-end justify-between gap-3">
                                    <div>
                                        <p class="font-mono text-[26px] leading-none tnum">
                                            €{{ number_format($digitalItem->is_name_your_price ? $digitalItem->starting_price_cents / 100 : $digitalItem->price_cents / 100, 0) }}
                                            <span class="font-sans text-[12px] tracking-normal text-ink/55">{{ $digitalItem->is_name_your_price ? 've üzeri' : '' }}</span>
                                        </p>
                                        <p class="credit mt-1">
                                            {{ $digitalItem->is_name_your_price ? 'fiyatı sen seç · ' : '' }}sanatçıya %{{ number_format((1 - $feeFor($digitalItem)) * 100) }}
                                        </p>
                                    </div>
                                    <a href="{{ route('store.checkout', $digitalItem) }}" class="btn-ink">
                                        {{ $digitalItem->is_name_your_price ? 'Fiyat seç' : 'Satın al' }}
                                    </a>
                                </div>
                            </div>
                        @endif

                        @foreach ($physicalItems as $item)
                            <div class="offer-row px-4 sm:px-5">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-baseline gap-2">
                                        <h3 class="font-serif text-[16px] leading-tight text-ink">{{ $item->name }}</h3>
                                        @if ($item->format_label)
                                            <span class="tag">{{ $item->format_label }}</span>
                                        @endif
                                    </div>
                                    <p class="mt-1 font-serif text-[13px] leading-snug text-ink/60">
                                        {{ $item->description ?: 'Sanatçının kendi baskısı.' }}
                                    </p>
                                    <p class="fineprint mt-1.5">
                                        @if ($item->stock !== null)
                                            {{ $item->stock > 0 ? $item->stock.' adet kaldı' : 'tükendi' }}
                                        @else
                                            sipariş üzerine basılır
                                        @endif
                                        · numaralı baskı
                                    </p>
                                </div>
                                <div class="flex flex-col items-end gap-2">
                                    <span class="price-tag">€{{ number_format($item->price_cents / 100, 0) }}</span>
                                    @if ($item->isSoldOut())
                                        <span class="font-mono text-[9px] uppercase tracking-[0.18em] text-ink/35">tükendi</span>
                                    @else
                                        <a href="{{ route('store.checkout', $item) }}" class="btn-line">Al</a>
                                    @endif
                                </div>
                            </div>
                        @endforeach

                        <p class="fineprint px-4 py-3 sm:px-5">
                            Fiyatlara kargo dahil değil. Dijital siparişler anında teslim edilir; fiziksel siparişler
                            {{ $artist->name ?? 'sanatçı' }} tarafından elle paketlenir.
                        </p>
                    </div>

                    {{-- Right: licence stubs, torn from the same sheet --}}
                    <div class="space-y-4">
                        <div class="flex items-baseline justify-between">
                            <p class="eyebrow">Lisans · haklar</p>
                            <p class="credit">sertifikalı</p>
                        </div>

                        @forelse ($licenseItems as $item)
                            <div class="stub relative overflow-hidden pl-4">
                                <div class="perf-y absolute inset-y-0 left-0 w-2.5" aria-hidden="true"></div>

                                <div class="flex items-start justify-between gap-3 border-b border-dashed border-ink/25 px-4 py-2.5">
                                    <p class="font-mono text-[9px] uppercase tracking-[0.2em] text-ink/50">
                                        {{ $item->license_label ?? 'Kullanım' }} lisansı
                                    </p>
                                    <span class="stamp stamp-red shrink-0">{{ ucfirst(str_replace('-', ' ', $item->territory ?? 'worldwide')) }}</span>
                                </div>

                                <div class="px-4 pb-3 pt-3">
                                    <div class="flex items-start justify-between gap-4">
                                        <div class="min-w-0">
                                            <h3 class="font-serif text-[15px] leading-snug text-ink">{{ $item->name }}</h3>
                                            <p class="mt-1 font-serif text-[13px] leading-snug text-ink/60">
                                                {{ $item->description ?: 'Tek kullanım, münhasır olmayan hak.' }}
                                            </p>
                                        </div>
                                        <p class="price-tag shrink-0">€{{ number_format($item->price_cents / 100, 0) }}</p>
                                    </div>

                                    <div class="mt-3 flex flex-wrap items-baseline justify-between gap-2 border-t border-ink/15 pt-2.5">
                                        <p class="fineprint max-w-[24ch]">
                                            münhasır değil · sertifika numaralı · haklar sanatçıda kalır
                                        </p>
                                        <a href="{{ route('store.checkout', $item) }}" class="link-ink">Lisansla →</a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="fineprint border-t border-ink/25 pt-3">
                                Bu kayıt için henüz lisans ilanı yok. Kullanım talebi için doğrudan
                                {{ $artist->name ?? 'sanatçı' }} ile iletişime geç.
                            </p>
                        @endforelse

                        <div class="border-t border-ink/25 pt-3">
                            <p class="fineprint">
                                Lisans satın alındığında adına düzenlenmiş numaralı bir sertifika üretilir;
                                sertifika kullanım alanını, bölgeyi ve süreyi yazılı olarak kayda geçirir.
                                Demo kurulumda gerçek bir ödeme alınmaz.
                            </p>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        <div class="mt-14 border-t border-ink/25 pt-3">
            <p class="edition-line">Ssyork · bağımsız arşiv · {{ $catalogue }} · bu sayfa yalnızca dinlemek ve doğrudan desteklemek için</p>
        </div>
    </div>

    @push('scripts')
        <script>
            const albumTracks = @json($tracks);

            function playAlbum() {
                if (!albumTracks.length) return;
                const first = albumTracks[0];
                window.playSong(first.title, first.artist, first.cover, first.audioPath, albumTracks);
            }

            function playTrack(index) {
                const track = albumTracks[index];
                if (!track) return;
                window.playSong(track.title, track.artist, track.cover, track.audioPath, albumTracks);
            }

            function copyAlbumLink() {
                navigator.clipboard?.writeText(window.location.href).then(() => {
                    if (window.showToast) window.showToast('Bağlantı kopyalandı', 'success');
                });
            }
        </script>
    @endpush
</x-app-layout>
