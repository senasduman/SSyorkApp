@php
    $user = auth()->user();
    $maxDaily = max(1, $daily->max('gross'));
    $pendingPayout = max(0, $earnings - $paidOut);
    $digitalProgress = min(100, $digitalLifetime / \App\Models\StoreItem::DIGITAL_REDUCED_AFTER_CENTS * 100);

    $weekGross = $daily->sum('gross');
    $weekOrders = $daily->sum('orders');
    $weekdays = ['Pzt', 'Sal', 'Çar', 'Per', 'Cum', 'Cmt', 'Paz'];

    $typeLabels = [
        'digital' => 'Dijital',
        'physical' => 'Fiziksel',
        'license' => 'Lisans',
    ];

    $pct = fn ($part, $whole) => $whole > 0 ? number_format($part / $whole * 100, 1, ',', '.') : '0,0';
@endphp

<x-app-layout>
    <div class="page mx-auto max-w-[1080px]">

        <div class="flex flex-wrap items-baseline justify-between gap-3 pb-2 pt-5">
            <a href="{{ route('albums.index') }}" class="link-ink">← Katalog</a>
            <p class="edition-line tnum">Sanatçı defteri · {{ now()->format('d.m.Y') }}</p>
        </div>
        <div class="rule-double"></div>

        <div class="mt-6 grid gap-x-12 gap-y-5 lg:grid-cols-[minmax(0,1fr)_auto] lg:items-end">
            <div>
                <p class="eyebrow-rust">Doğrudan satış · ekstre</p>
                <h1 class="display mt-2 text-[clamp(32px,4.8vw,46px)] leading-none">Satış &amp; ödemeler</h1>
                <p class="mt-2 max-w-[56ch] font-serif text-[15px] leading-[1.65] text-ink/70">
                    Dinleyicilerin doğrudan sana ödediği her şey — dijital, fiziksel ve lisans. Komisyon açık
                    yazılır; ödemeler günlük olarak toplanır.
                </p>
            </div>

            <div class="flex flex-wrap items-baseline gap-4">
                <a href="{{ route('artist.fans') }}" class="btn-line">Dinleyici listesi</a>
                <a href="{{ route('albums.index') }}" class="btn-ink">Vitrinleri yönet</a>
            </div>
        </div>

        {{-- Statement --}}
        <section class="sheet mt-8">
            <div class="flex flex-wrap items-baseline justify-between gap-3 border-b border-ink/30 px-4 py-2.5 sm:px-5">
                <p class="font-mono text-[9px] uppercase tracking-[0.22em] text-ink/55">Ekstre · tüm zamanlar</p>
                <p class="fineprint tnum">{{ $orderCount }} sipariş</p>
            </div>

            <div class="grid gap-x-10 gap-y-6 px-4 py-5 sm:px-5 lg:grid-cols-[minmax(0,1fr)_minmax(0,320px)] lg:items-start">
                <div>
                    <p class="eyebrow">Brüt satış</p>
                    <p class="mt-2 font-display text-[clamp(40px,6vw,58px)] leading-none text-ink">
                        <x-price :cents="$gross" />
                    </p>
                    <p class="credit mt-2">
                        {{ $orderCount }} sipariş
                        <span class="text-ink/20">·</span>
                        {{ $fans->count() }} izinli dinleyici
                        <span class="text-ink/20">·</span>
                        komisyon sonrası <span class="text-rust"><x-price :cents="$earnings" /></span>
                    </p>
                </div>

                <dl class="border-t border-ink/30 pt-2 lg:border-t-0 lg:border-l lg:border-ink/20 lg:pl-8 lg:pt-0">
                    <div class="flex items-baseline gap-2 border-b border-dotted border-ink/25 py-1.5">
                        <dt class="font-serif text-[14px] text-ink/70">Platform komisyonu</dt>
                        <span class="flex-1 border-b border-dotted border-ink/20" aria-hidden="true"></span>
                        <dd class="font-mono text-[12px] tabular-nums text-ink/60">
                            <x-price :cents="$fees" />
                            <span class="text-ink/30">· %{{ $pct($fees, $gross) }}</span>
                        </dd>
                    </div>
                    <div class="flex items-baseline gap-2 border-b border-dotted border-ink/25 py-1.5">
                        <dt class="font-serif text-[14px] text-ink">Sana kalan</dt>
                        <span class="flex-1 border-b border-dotted border-ink/20" aria-hidden="true"></span>
                        <dd class="font-mono text-[13px] font-medium tabular-nums text-rust"><x-price :cents="$earnings" /></dd>
                    </div>
                    <div class="flex items-baseline gap-2 border-b border-dotted border-ink/25 py-1.5">
                        <dt class="font-serif text-[14px] text-ink/70">Bugün netleşen</dt>
                        <span class="flex-1 border-b border-dotted border-ink/20" aria-hidden="true"></span>
                        <dd class="font-mono text-[12px] tabular-nums text-ink/75"><x-price :cents="$today" /></dd>
                    </div>
                    <div class="flex items-baseline gap-2 py-1.5">
                        <dt class="font-serif text-[14px] text-ink/70">Bugüne kadar ödenen</dt>
                        <span class="flex-1 border-b border-dotted border-ink/20" aria-hidden="true"></span>
                        <dd class="font-mono text-[12px] tabular-nums text-ink/75"><x-price :cents="$paidOut" /></dd>
                    </div>
                </dl>
            </div>
        </section>

        <div class="mt-6 grid gap-x-10 gap-y-8 lg:grid-cols-[minmax(0,1fr)_284px] lg:items-start">
            <div class="space-y-6">

                {{-- Last 7 days --}}
                <section class="sheet">
                    <div class="flex flex-wrap items-baseline justify-between gap-3 border-b border-ink/30 px-4 py-2.5 sm:px-5">
                        <p class="font-mono text-[9px] uppercase tracking-[0.22em] text-ink/55">Son 7 gün</p>
                        <p class="fineprint tnum">günlük toplam</p>
                    </div>

                    <div class="px-4 pb-4 pt-5 sm:px-5">
                        <div class="flex h-36 items-end gap-2 sm:gap-4">
                            @foreach ($daily as $day)
                                @php
                                    $height = $day['gross'] > 0 ? max(5, $day['gross'] / $maxDaily * 100) : 2;
                                    $share = $day['gross'] > 0 ? ($day['earnings'] / $day['gross']) * 100 : 0;
                                @endphp
                                <div class="group flex h-full min-w-0 flex-1 flex-col items-center justify-end gap-1.5">
                                    <span class="font-mono text-[9px] tabular-nums text-ink/45 opacity-0 transition-opacity group-hover:opacity-100">
                                        <x-price :cents="$day['gross']" />
                                    </span>

                                    <div class="relative w-full max-w-[44px] border-x border-t border-ink/25 bg-ink/[0.04]" style="height: {{ $height }}%">
                                        @if ($day['gross'] > 0)
                                            <div class="absolute inset-x-0 top-0 bg-ink/70" style="bottom: {{ $share }}%"></div>
                                            <div class="absolute inset-x-0 bottom-0 bg-rust" style="height: {{ $share }}%"></div>
                                        @endif
                                    </div>

                                    <span class="font-mono text-[9px] uppercase tracking-[0.1em] {{ $loop->last ? 'text-ink' : 'text-ink/40' }}">
                                        {{ $weekdays[$day['date']->dayOfWeekIso - 1] }}
                                    </span>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-4 flex flex-wrap items-baseline gap-x-5 gap-y-2 border-t border-ink/25 pt-3">
                            <span class="fineprint">koyu şerit: platform payı · kiremit: sana kalan</span>
                            <span class="ml-auto font-mono text-[10px] uppercase tracking-[0.14em] text-ink/55 tnum">
                                {{ $weekOrders }} sipariş · <x-price :cents="$weekGross" />
                            </span>
                        </div>
                    </div>
                </section>

                {{-- Revenue by format --}}
                <section class="sheet">
                    <div class="flex flex-wrap items-baseline justify-between gap-3 border-b border-ink/30 px-4 py-2.5 sm:px-5">
                        <p class="font-mono text-[9px] uppercase tracking-[0.22em] text-ink/55">Biçim dağılımı</p>
                        <p class="fineprint">brüt · sipariş adedi</p>
                    </div>

                    <div class="px-4 pt-2 sm:px-5">
                        @foreach ($typeLabels as $type => $label)
                            @php
                                $row = $typeBreakdown[$type] ?? ['count' => 0, 'gross' => 0];
                                $share = $gross > 0 ? $row['gross'] / $gross * 100 : 0;
                            @endphp

                            <div class="border-b border-ink/15 py-3">
                                <div class="flex flex-wrap items-baseline gap-x-3 gap-y-1">
                                    <p class="font-serif text-[16px] text-ink">{{ $label }}</p>
                                    <span class="credit tnum">{{ $row['count'] }} adet</span>
                                    <span class="ml-auto font-mono text-[13px] tabular-nums text-ink/80"><x-price :cents="$row['gross']" /></span>
                                    <span class="w-12 text-right font-mono text-[10px] tabular-nums text-ink/40">%{{ number_format($share, 0, ',', '.') }}</span>
                                </div>

                                <div class="mt-2 h-[3px] bg-ink/10">
                                    <div class="h-full bg-rust/80" style="width: {{ max(0, min(100, $share)) }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="px-4 py-4 sm:px-5">
                        <div class="flex items-baseline justify-between gap-3">
                            <p class="font-mono text-[9px] uppercase tracking-[0.18em] text-ink/50">Dijital eşik · €5.000</p>
                            <p class="font-mono text-[10px] tabular-nums text-ink/55">%{{ number_format($digitalProgress, 0, ',', '.') }}</p>
                        </div>

                        <div class="mt-2 h-[3px] bg-ink/15">
                            <div class="h-full bg-ink/70" style="width: {{ $digitalProgress }}%"></div>
                        </div>

                        <p class="fineprint mt-2.5">
                            <x-price :cents="$digitalLifetime" /> dijital satış birikti. Eşik geçilince komisyon %15'ten %10'a düşer.
                            @if ($thresholdRemaining > 0)
                                Kalan <x-price :cents="$thresholdRemaining" />.
                            @else
                                İndirimli oran etkin.
                            @endif
                        </p>
                    </div>
                </section>

                {{-- Recent orders --}}
                <section class="sheet">
                    <div class="flex flex-wrap items-baseline justify-between gap-3 border-b border-ink/30 px-4 py-2.5 sm:px-5">
                        <p class="font-mono text-[9px] uppercase tracking-[0.22em] text-ink/55">Son siparişler</p>
                        <p class="fineprint">yeni → eski</p>
                    </div>

                    @if ($recent->isEmpty())
                        <div class="px-4 py-8 text-center sm:px-5">
                            <p class="font-display text-[22px] leading-none text-ink">Henüz satış yok.</p>
                            <p class="mx-auto mt-2 max-w-[46ch] font-serif text-[14px] leading-relaxed text-ink/60">
                                Bir kaydın vitrinini aç; dijital albüm, fiziksel baskı ya da lisans ilanı eklediğinde
                                satışlar bu deftere düşer.
                            </p>
                            <a href="{{ route('albums.index') }}" class="btn-line mt-4">Kataloğa git</a>
                        </div>
                    @else
                        {{-- Mobile: stacked slips --}}
                        <div class="sm:hidden">
                            @foreach ($recent as $order)
                                @php $item = $order->items->first(); @endphp
                                <div class="border-b border-ink/15 px-4 py-3">
                                    <div class="flex items-baseline justify-between gap-3">
                                        <p class="truncate font-serif text-[15px] text-ink">{{ $order->name }}</p>
                                        <p class="shrink-0 font-mono text-[12px] tabular-nums text-ink/80"><x-price :cents="$order->subtotal_cents" /></p>
                                    </div>
                                    <p class="mt-0.5 truncate font-mono text-[9px] uppercase tracking-[0.14em] text-ink/45">
                                        {{ $item?->name }}
                                        <span class="text-ink/20">·</span>
                                        {{ $order->paid_at?->format('d.m.Y') }}
                                    </p>
                                    <p class="mt-1 font-mono text-[10px] text-ink/45">
                                        sana kalan <span class="text-rust"><x-price :cents="$order->artist_earnings_cents" /></span>
                                        @if ($order->consent_fan_contact)
                                            <span class="text-ink/20">·</span> e-posta paylaşıldı
                                        @endif
                                    </p>
                                </div>
                            @endforeach
                        </div>

                        {{-- Desktop: printed ledger --}}
                        <div class="hidden sm:block">
                            <div class="grid grid-cols-[minmax(0,1.3fr)_minmax(0,1.4fr)_5.5rem_5.5rem_4.5rem] items-baseline gap-4 border-b border-ink/20 px-4 py-1.5 sm:px-5">
                                <span class="font-mono text-[9px] uppercase tracking-[0.18em] text-ink/40">Alıcı</span>
                                <span class="font-mono text-[9px] uppercase tracking-[0.18em] text-ink/40">Kalem</span>
                                <span class="text-right font-mono text-[9px] uppercase tracking-[0.18em] text-ink/40">Brüt</span>
                                <span class="text-right font-mono text-[9px] uppercase tracking-[0.18em] text-ink/40">Sana</span>
                                <span class="text-right font-mono text-[9px] uppercase tracking-[0.18em] text-ink/40">Tarih</span>
                            </div>

                            @foreach ($recent as $order)
                                @php $item = $order->items->first(); @endphp
                                <div class="grid grid-cols-[minmax(0,1.3fr)_minmax(0,1.4fr)_5.5rem_5.5rem_4.5rem] items-baseline gap-4 border-b border-ink/10 px-4 py-2.5 transition-colors hover:bg-ink/[0.035] sm:px-5">
                                    <div class="flex min-w-0 items-baseline gap-2.5">
                                        <span class="flex h-6 w-6 shrink-0 items-center justify-center border border-ink/30 bg-paper-2 font-mono text-[9px] uppercase text-ink/60">
                                            {{ mb_strtoupper(mb_substr($order->name, 0, 1)) }}
                                        </span>
                                        <span class="min-w-0">
                                            <span class="block truncate font-serif text-[14.5px] text-ink">{{ $order->name }}</span>
                                            <span class="block font-mono text-[8.5px] uppercase tracking-[0.14em] text-ink/40">
                                                {{ $order->consent_fan_contact ? 'e-posta paylaşıldı' : 'yalnızca makbuz' }}
                                            </span>
                                        </span>
                                    </div>

                                    <div class="min-w-0">
                                        <p class="truncate font-serif text-[13.5px] text-ink/75">{{ $item?->name }}</p>
                                        <p class="truncate font-mono text-[8.5px] uppercase tracking-[0.14em] text-ink/40">{{ $order->album?->title }}</p>
                                    </div>

                                    <p class="text-right font-mono text-[12px] tabular-nums text-ink/70"><x-price :cents="$order->subtotal_cents" /></p>
                                    <p class="text-right font-mono text-[12px] tabular-nums text-rust"><x-price :cents="$order->artist_earnings_cents" /></p>
                                    <p class="text-right font-mono text-[10px] tabular-nums text-ink/45">{{ $order->paid_at?->format('d.m.Y') }}</p>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex flex-wrap items-baseline justify-between gap-3 border-t border-ink/25 px-4 py-3 sm:px-5">
                            <p class="fineprint">son {{ $recent->count() }} sipariş · her satır tek bir alıcıya ait</p>
                            <a href="{{ route('albums.index') }}" class="link-ink">kayıtlarına git</a>
                        </div>
                    @endif
                </section>

                <p class="marker pl-1 rotate-[-0.6deg]">komisyon sabittir; kalan her şey senin</p>
            </div>

            {{-- Margin --}}
            <aside class="space-y-6 lg:sticky lg:top-24">
                <div class="sheet">
                    <div class="flex flex-wrap items-baseline justify-between gap-2 border-b border-ink/30 px-4 py-2.5">
                        <p class="font-mono text-[9px] uppercase tracking-[0.22em] text-ink/55">Sıradaki ödeme</p>
                        <p class="fineprint tnum">{{ $nextPayout->format('d.m.Y') }}</p>
                    </div>

                    <div class="px-4 py-4">
                        <p class="font-display text-[34px] leading-none text-rust"><x-price :cents="$pendingPayout" /></p>
                        <p class="credit mt-1.5">netleşmiş bakiye</p>

                        <dl class="mt-4 space-y-2 border-t border-ink/20 pt-3">
                            <div class="flex items-baseline justify-between gap-3">
                                <dt class="font-serif text-[13.5px] text-ink/65">24 saat içinde netleşen</dt>
                                <dd class="font-mono text-[11px] tabular-nums text-ink/75"><x-price :cents="max(0, $today)" /></dd>
                            </div>
                            <div class="flex items-baseline justify-between gap-3">
                                <dt class="font-serif text-[13.5px] text-ink/65">Bugüne kadar ödenen</dt>
                                <dd class="font-mono text-[11px] tabular-nums text-ink/75"><x-price :cents="$paidOut" /></dd>
                            </div>
                            <div class="flex items-baseline justify-between gap-3">
                                <dt class="font-serif text-[13.5px] text-ink/65">Yöntem</dt>
                                <dd class="font-mono text-[11px] text-ink/75">banka havalesi</dd>
                            </div>
                        </dl>

                        <p class="fineprint mt-4 border-t border-ink/20 pt-3">
                            Demo kurulum: gerçek para hareketi yok, ödeme tarihleri simüle edilir.
                        </p>
                    </div>
                </div>

                <div class="sheet-2">
                    <div class="border-b border-ink/20 px-4 py-2">
                        <p class="font-mono text-[9px] uppercase tracking-[0.22em] text-ink/50">En çok satanlar</p>
                    </div>

                    <div class="px-4 py-2">
                        @forelse ($topAlbums as $row)
                            @if ($row['album'])
                                <a href="{{ route('albums.store.edit', $row['album']) }}"
                                   class="group flex items-baseline gap-3 border-b border-ink/15 py-2.5 transition-colors last:border-0 hover:text-rust">
                                    <x-cover :src="$row['album']->cover_image" :title="$row['album']->title" class="h-8 w-8 shrink-0 border border-ink/25" />
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate font-serif text-[14px] text-ink transition-colors group-hover:text-rust">{{ $row['album']->title }}</span>
                                        <span class="block font-mono text-[8.5px] uppercase tracking-[0.14em] text-ink/40">{{ $row['orders'] }} sipariş</span>
                                    </span>
                                    <span class="shrink-0 font-mono text-[11px] tabular-nums text-ink/70"><x-price :cents="$row['gross']" /></span>
                                </a>
                            @endif
                        @empty
                            <p class="py-3 font-serif text-[13.5px] leading-relaxed text-ink/55">
                                Henüz satış yok. Vitrin açtığında en çok satan kayıtlar burada sıralanır.
                            </p>
                        @endforelse
                    </div>

                    <div class="border-t border-ink/20 px-4 py-3">
                        <div class="flex items-baseline justify-between gap-2">
                            <p class="font-mono text-[9px] uppercase tracking-[0.2em] text-rust">İzinli dinleyiciler</p>
                            <p class="font-mono text-[10px] tabular-nums text-ink/50">{{ $fans->count() }}</p>
                        </div>

                        @forelse ($fans->take(4) as $fan)
                            <div class="flex items-baseline justify-between gap-3 border-b border-ink/10 py-1.5 last:border-0">
                                <span class="truncate font-serif text-[13px] text-ink/75">{{ $fan['name'] }}</span>
                                <span class="shrink-0 font-mono text-[10px] tabular-nums text-ink/50"><x-price :cents="$fan['total']" /></span>
                            </div>
                        @empty
                            <p class="mt-2 font-serif text-[13px] leading-relaxed text-ink/55">
                                Henüz kimse e-postasını paylaşmadı. İzin her zaman isteğe bağlı.
                            </p>
                        @endforelse

                        <a href="{{ route('artist.fans') }}" class="mt-3 flex items-baseline justify-between gap-3 border-t border-ink/20 pt-2.5 text-ink/70 transition-colors hover:text-rust">
                            <span class="font-mono text-[9px] uppercase tracking-[0.16em]">listeyi aç</span>
                            <span class="font-mono text-[10px]">→</span>
                        </a>
                    </div>
                </div>

                <p class="fineprint">
                    Dijital %15 (€5.000 sonrası %10), fiziksel %10, lisans %15. Ödeme sağlayıcı kesintisi
                    canlı kurulumda ayrıca gösterilir.
                </p>
            </aside>
        </div>

        <div class="mt-12 flex flex-wrap items-baseline justify-between gap-3 border-t border-ink/25 pt-3">
            <p class="edition-line">Ssyork · satış defteri · {{ $user->name }} · {{ $orderCount }} sipariş</p>
            <a href="{{ route('artist.fans') }}" class="link-ink">dinleyici listesi</a>
        </div>
    </div>
</x-app-layout>
