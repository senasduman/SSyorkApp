@php
    $licenseItem = $order->items->firstWhere('type', 'license');
    $digitalItem = $order->items->firstWhere('type', 'digital');
    $physicalItems = $order->items->where('type', 'physical');
    $itemCount = $order->items->sum('quantity');
    $typeLabel = fn ($type) => ['physical' => 'Fiziksel', 'license' => 'Lisans', 'digital' => 'Dijital'][$type] ?? 'Ürün';
    $statusLabel = ['paid' => 'Ödendi', 'pending' => 'Bekliyor', 'cancelled' => 'İptal'][$order->status] ?? ucfirst($order->status);
@endphp

<x-app-layout>
    <div class="page mx-auto max-w-[940px]">

        <div class="flex flex-wrap items-baseline justify-between gap-3 pb-2 pt-5 print:hidden">
            <a href="{{ route('orders.index') }}" class="link-ink">← Tüm alımlar</a>
            <button type="button" onclick="window.print()" class="link-ink">Yazdır / PDF</button>
        </div>
        <div class="rule-double print:hidden"></div>

        <article class="receipt-paper mt-6 border border-ink/40 bg-paper-4 p-6 sm:p-9">
            {{-- Letterhead --}}
            <header class="flex flex-wrap items-start justify-between gap-5 border-b border-ink/40 pb-4">
                <div class="flex items-start gap-3">
                    <img src="{{ asset('images/ssyork-mark.png') }}" alt="" class="mt-0.5 h-9 w-9 object-contain mix-blend-multiply">
                    <div>
                        <p class="font-type text-[14px] font-bold uppercase tracking-[0.22em] text-ink">Ssyork</p>
                        <p class="mt-0.5 font-type text-[10px] uppercase tracking-[0.16em] text-ink/55">Doğrudan satış makbuzu</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-type text-[9px] uppercase tracking-[0.18em] text-ink/50">Makbuz no.</p>
                    <p class="mt-0.5 font-type text-[15px] font-bold tracking-[0.04em] text-ink">{{ $order->number }}</p>
                    <p class="mt-0.5 font-type text-[10px] text-ink/55">{{ $order->paid_at?->format('d.m.Y · H:i') }}</p>
                </div>
            </header>

            <div class="mt-5 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="font-type text-[9px] uppercase tracking-[0.28em] text-rust">Makbuz</p>
                    <h1 class="mt-1.5 font-display text-[clamp(28px,4vw,38px)] leading-none">{{ $order->album?->title }}</h1>
                    <p class="mt-1.5 font-serif text-[14px] italic text-ink/65">{{ $order->artist?->name }}</p>
                </div>
                <div class="flex flex-col items-start gap-1.5 sm:items-end">
                    <span class="stamp stamp-red">{{ $statusLabel }}</span>
                    <p class="font-type text-[10px] text-ink/55">{{ $itemCount }} kalem · {{ number_format($order->fee_rate * 100, 0) }}% platform payı</p>
                </div>
            </div>

            {{-- Parties --}}
            <dl class="mt-6 grid gap-x-8 gap-y-3 border-y border-ink/25 py-4 sm:grid-cols-3">
                <div>
                    <dt class="font-type text-[9px] uppercase tracking-[0.16em] text-ink/50">Alıcı</dt>
                    <dd class="mt-1 font-serif text-[14px] leading-snug text-ink">{{ $order->name }}</dd>
                    <dd class="font-type text-[10.5px] text-ink/55">{{ $order->email }}</dd>
                </div>
                <div>
                    <dt class="font-type text-[9px] uppercase tracking-[0.16em] text-ink/50">Satıcı · hak sahibi</dt>
                    <dd class="mt-1">
                        <a href="{{ route('users.profile', $order->artist) }}" class="font-serif text-[14px] leading-snug text-ink transition-colors hover:text-rust">{{ $order->artist?->name }}</a>
                    </dd>
                    <dd class="font-type text-[10.5px] text-ink/55">eseri doğrudan satar</dd>
                </div>
                <div>
                    <dt class="font-type text-[9px] uppercase tracking-[0.16em] text-ink/50">Kayıt</dt>
                    <dd class="mt-1">
                        <a href="{{ route('albums.show', $order->album) }}" class="font-serif text-[14px] leading-snug text-ink transition-colors hover:text-rust">{{ $order->album?->title }}</a>
                    </dd>
                    <dd class="font-type text-[10.5px] text-ink/55">
                        {{ $order->album ? 'SSY-'.str_pad((string) $order->album->id, 3, '0', STR_PAD_LEFT) : '—' }}
                    </dd>
                </div>
            </dl>

            {{-- Items, as a printed line-item table --}}
            <div class="mt-5 hidden sm:block">
                <table class="w-full min-w-[520px] text-left">
                    <thead>
                        <tr class="border-b border-ink/40">
                            <th class="pb-1.5 font-type text-[9px] font-normal uppercase tracking-[0.16em] text-ink/50">Kalem</th>
                            <th class="pb-1.5 font-type text-[9px] font-normal uppercase tracking-[0.16em] text-ink/50">Tür</th>
                            <th class="pb-1.5 text-right font-type text-[9px] font-normal uppercase tracking-[0.16em] text-ink/50">Adet</th>
                            <th class="pb-1.5 text-right font-type text-[9px] font-normal uppercase tracking-[0.16em] text-ink/50">Birim</th>
                            <th class="pb-1.5 text-right font-type text-[9px] font-normal uppercase tracking-[0.16em] text-ink/50">Toplam</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr class="border-b border-dotted border-ink/25 align-baseline">
                                <td class="py-2.5 pr-3">
                                    <p class="font-serif text-[14px] leading-snug text-ink">{{ $item->name }}</p>
                                    <p class="font-type text-[10px] text-ink/55">
                                        @if ($item->license_type)
                                            {{ $item->license_label }} · {{ ucfirst(str_replace('-', ' ', $item->territory)) }}
                                        @elseif ($item->format)
                                            {{ $item->format_label }}
                                        @else
                                            dijital dosya
                                        @endif
                                    </p>
                                </td>
                                <td class="py-2.5 pr-3">
                                    <span class="tag">{{ $typeLabel($item->type) }}</span>
                                </td>
                                <td class="py-2.5 pr-3 text-right font-type text-[12px] tabular-nums text-ink/70">{{ $item->quantity }}</td>
                                <td class="py-2.5 pr-3 text-right font-type text-[12px] tabular-nums text-ink/70"><x-price :cents="$item->unit_price_cents" :currency="$order->currency" /></td>
                                <td class="py-2.5 text-right font-type text-[12px] font-bold tabular-nums text-ink"><x-price :cents="$item->line_total_cents" :currency="$order->currency" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Compact item list on phones --}}
            <div class="mt-5 space-y-2.5 sm:hidden">
                @foreach ($order->items as $item)
                    <div class="border-b border-dotted border-ink/25 pb-2.5">
                        <div class="flex items-start justify-between gap-3">
                            <p class="font-serif text-[14px] leading-snug text-ink">{{ $item->name }}</p>
                            <span class="tag shrink-0">{{ $typeLabel($item->type) }}</span>
                        </div>
                        <div class="mt-1 flex items-baseline justify-between font-type text-[11px] text-ink/60">
                            <span>{{ $item->quantity }} × <x-price :cents="$item->unit_price_cents" :currency="$order->currency" /></span>
                            <span class="font-bold text-ink"><x-price :cents="$item->line_total_cents" :currency="$order->currency" /></span>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Ledger --}}
            <div class="mt-5 flex justify-end">
                <div class="w-full max-w-[300px]">
                    <div class="flex items-baseline justify-between gap-3">
                        <span class="font-type text-[10px] uppercase tracking-[0.14em] text-ink/50">Ara toplam</span>
                        <span class="font-type text-[12px] tabular-nums text-ink/80"><x-price :cents="$order->subtotal_cents" :currency="$order->currency" /></span>
                    </div>
                    <div class="mt-1 flex items-baseline justify-between gap-3">
                        <span class="font-type text-[10px] uppercase tracking-[0.14em] text-ink/50">Platform payı</span>
                        <span class="font-type text-[12px] tabular-nums text-ink/60"><x-price :cents="$order->platform_fee_cents" :currency="$order->currency" /></span>
                    </div>
                    <div class="mt-1 flex items-baseline justify-between gap-3">
                        <span class="font-type text-[10px] uppercase tracking-[0.14em] text-ink/50">{{ $order->artist?->name }} payı</span>
                        <span class="font-type text-[12px] tabular-nums text-moss"><x-price :cents="$order->artist_earnings_cents" :currency="$order->currency" /></span>
                    </div>
                    <div class="mt-2.5 flex items-baseline justify-between gap-3 border-t border-ink/40 pt-2">
                        <span class="font-type text-[10px] uppercase tracking-[0.16em] text-ink">Ödenen</span>
                        <span class="font-display text-[24px] leading-none tabular-nums"><x-price :cents="$order->subtotal_cents" :currency="$order->currency" /></span>
                    </div>
                </div>
            </div>

            {{-- What happens next --}}
            <div class="mt-6 border-t border-ink/25 pt-4">
                <p class="font-type text-[9px] uppercase tracking-[0.18em] text-ink/50">Sipariş sonrası</p>
                <ul class="mt-2 space-y-1.5">
                    @if ($digitalItem)
                        <li class="flex gap-3 font-type text-[11.5px] leading-[1.7] text-ink/75">
                            <span class="shrink-0 text-rust">§</span>
                            İndirme bağlantıları {{ $order->email }} adresine gönderildi. Demo kurulumda dosya üretilmez.
                        </li>
                    @endif
                    @if ($licenseItem)
                        <li class="flex flex-wrap items-baseline gap-x-2 gap-y-1 font-type text-[11.5px] leading-[1.7] text-ink/75">
                            <span class="shrink-0 text-rust">§</span>
                            <span>Lisans sertifikası düzenlendi: <span class="text-ink">{{ $order->license_key }}</span>.</span>
                            <a href="{{ route('orders.license', $order) }}" class="link-ink">sertifikayı aç</a>
                        </li>
                    @endif
                    @if ($physicalItems->isNotEmpty())
                        <li class="flex gap-3 font-type text-[11.5px] leading-[1.7] text-ink/75">
                            <span class="shrink-0 text-rust">§</span>
                            Fiziksel baskıyı {{ $order->artist?->name }} elle paketler; kargo bilgisi e-posta ile gelir.
                        </li>
                    @endif
                    <li class="flex gap-3 font-type text-[11.5px] leading-[1.7] text-ink/75">
                        <span class="shrink-0 text-rust">§</span>
                        @if ($order->consent_fan_contact)
                            E-postanı sanatçıyla paylaşmayı kabul ettin.
                        @else
                            E-postan sanatçıyla paylaşılmadı; yalnızca bu makbuz için kullanıldı.
                        @endif
                    </li>
                </ul>
            </div>

            <p class="mt-4 border-t border-ink/20 pt-2 text-center font-type text-[9px] leading-relaxed text-ink/45">
                Demo makbuz · Ssyork · gerçek ödeme alınmadı · platform payı {{ number_format($order->fee_rate * 100, 0) }}%
            </p>
        </article>

        <div class="mt-4 flex flex-wrap items-baseline justify-between gap-3 print:hidden">
            <a href="{{ route('albums.show', $order->album) }}#store" class="link-ink">bu kayıttan daha fazlası</a>
            <a href="{{ route('search') }}" class="link-ink">arşivde gezin</a>
        </div>
    </div>

    @push('scripts')
        <style>
            @media print {
                body { background: #ffffff !important; }
                body * { visibility: hidden; }
                .receipt-paper, .receipt-paper * { visibility: visible; }
                .receipt-paper {
                    position: absolute;
                    inset: 0;
                    width: 100%;
                    max-width: none;
                    margin: 0;
                    border: 0;
                    background: #ffffff !important;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }
            }
        </style>
    @endpush
</x-app-layout>
