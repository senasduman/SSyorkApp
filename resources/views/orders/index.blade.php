@php
    $purchases = $summary['orders'];
@endphp

<x-app-layout>
    <div class="page mx-auto max-w-[1080px]">

        <div class="flex items-baseline justify-between gap-4 pb-2 pt-5">
            <p class="eyebrow">Doğrudan destek · makbuzlar</p>
            <p class="edition-line tnum">{{ $purchases }} sipariş</p>
        </div>
        <div class="rule-double"></div>

        <div class="mt-6 flex flex-wrap items-end justify-between gap-x-8 gap-y-3">
            <div>
                <h1 class="display text-[clamp(34px,5vw,48px)] leading-none">Alımların</h1>
                <p class="mt-2 max-w-[54ch] font-serif text-[15px] leading-[1.65] text-ink/65">
                    Doğrudan sanatçıdan aldığın plaklar, indirmeler ve lisanslar. Buradaki her satır,
                    işi yapan kişiye ödeme yaptı.
                </p>
            </div>
            <a href="{{ route('search') }}" class="btn-line">Yeni müzik bul</a>
        </div>

        {{-- The running total, kept as one printed line instead of a dashboard --}}
        <div class="mt-6 flex flex-wrap items-baseline gap-x-7 gap-y-1.5 border-y border-ink/30 py-2 font-mono text-[10px] uppercase tracking-[0.14em] text-ink/45">
            <span><span class="text-ink">{{ $purchases }}</span> sipariş</span>
            <span>sanatçılara <span class="text-rust"><x-price :cents="$summary['to_artists']" /></span> / <x-price :cents="$summary['spent']" /></span>
            <span><span class="text-ink">{{ $summary['artists'] }}</span> sanatçı</span>
            <span><span class="text-ink">{{ $summary['licenses'] }}</span> lisans</span>
        </div>

        @if ($orders->isNotEmpty())
            <div class="mt-7">
                @foreach ($orders as $order)
                    @php
                        $first = $order->items->first();
                        $licenseItem = $order->items->firstWhere('type', 'license');
                        $itemCount = $order->items->sum('quantity');
                    @endphp
                    <article class="group grid grid-cols-[3rem_minmax(0,1fr)] items-start gap-x-4 gap-y-2 border-b border-ink/15 py-4 transition-colors hover:bg-ink/[0.035] sm:grid-cols-[3rem_minmax(0,1fr)_11rem_auto] sm:items-center">
                        <a href="{{ route('orders.show', $order) }}" class="block">
                            <x-cover :src="$order->album?->cover_image" :title="$order->album?->title ?? 'Ssyork'" class="h-12 w-12 border border-ink/25" />
                        </a>

                        <div class="min-w-0">
                            <div class="flex flex-wrap items-baseline gap-2">
                                <span class="tag {{ $order->isLicenseOrder() ? 'tag-rust' : '' }}">
                                    {{ $order->isLicenseOrder() ? 'Lisans' : 'Satın alma' }}
                                </span>
                                <span class="font-mono text-[10px] tabular-nums text-ink/40">{{ $order->number }}</span>
                            </div>
                            <h2 class="mt-1 truncate font-display text-[20px] leading-tight text-ink transition-colors group-hover:text-rust">
                                <a href="{{ route('orders.show', $order) }}">{{ $order->album?->title ?? $first?->name }}</a>
                            </h2>
                            <p class="mt-0.5 flex flex-wrap items-baseline gap-x-2 font-mono text-[9px] uppercase tracking-[0.14em] text-ink/45">
                                <span>{{ $order->artist?->name ?? 'Sanatçı' }}</span>
                                <span class="text-ink/20">·</span>
                                <span class="tnum">{{ $order->paid_at?->format('d.m.Y') }}</span>
                                <span class="text-ink/20">·</span>
                                <span>{{ $itemCount }} kalem</span>
                            </p>
                        </div>

                        <div class="col-start-2 text-left sm:col-start-auto sm:text-right">
                            <p class="font-mono text-[15px] tabular-nums text-ink"><x-price :cents="$order->subtotal_cents" :currency="$order->currency" /></p>
                            <p class="mt-0.5 font-mono text-[9px] uppercase tracking-[0.12em] text-ink/40">
                                sanatçıya <x-price :cents="$order->artist_earnings_cents" :currency="$order->currency" />
                            </p>
                        </div>

                        <div class="col-span-2 flex items-center justify-end gap-4 sm:col-span-1">
                            @if ($licenseItem)
                                <a href="{{ route('orders.license', $order) }}" class="link-ink">sertifika</a>
                            @endif
                            <a href="{{ route('orders.show', $order) }}"
                               class="flex h-8 w-8 items-center justify-center border border-ink/30 text-ink/65 transition-colors hover:border-ink hover:bg-ink hover:text-paper"
                               aria-label="{{ $order->number }} makbuzunu aç">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"><path d="m9 18 6-6-6-6"/></svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $orders->links() }}
            </div>
        @else
            <div class="mt-8 border-t border-ink/25 pt-6">
                <p class="eyebrow">Henüz alım yok</p>
                <p class="mt-3 max-w-md font-serif text-[15px] leading-relaxed text-ink/60">
                    Bir plak ya da lisans aldığında makbuz ve sertifika burada durur.
                </p>
                <a href="{{ route('albums.index') }}" class="btn-line mt-4">Kayıtlara bak</a>
            </div>
        @endif
    </div>
</x-app-layout>
