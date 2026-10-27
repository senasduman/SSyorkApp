@php
    $licenseItem = $order->items->firstWhere('type', 'license');
    $trackCount = $order->album?->songs()->count() ?? 0;
    $territory = $licenseItem?->territory ? ucfirst(str_replace('-', ' ', $licenseItem->territory)) : 'Worldwide';
    $licenseType = match ($licenseItem?->license_type) {
        'sync' => 'Sync',
        'commercial' => 'Ticari kullanım',
        'personal' => 'Kişisel kullanım',
        default => $licenseItem?->license_label ?? 'Kullanım',
    };
    $catalogue = $order->album ? 'SSY-'.str_pad((string) $order->album->id, 3, '0', STR_PAD_LEFT) : 'SSY-000';
    $issued = $order->paid_at ?? $order->created_at;
@endphp

<x-app-layout>
    <div class="page mx-auto max-w-[980px]">

        <div class="flex flex-wrap items-baseline justify-between gap-3 pb-2 pt-5 print:hidden">
            <a href="{{ route('orders.show', $order) }}" class="link-ink">← Makbuza dön</a>
            <div class="flex items-baseline gap-4">
                <span class="stamp stamp-red text-[9px]">Kayıt altında</span>
                <button type="button" onclick="window.print()" class="link-ink">Yazdır / PDF</button>
            </div>
        </div>
        <div class="rule-double print:hidden"></div>

        <div class="mt-6 flex flex-wrap items-baseline justify-between gap-x-6 gap-y-2 print:hidden">
            <div>
                <p class="eyebrow-rust">Sertifika · düzenlendi</p>
                <h1 class="display mt-1.5 text-[clamp(28px,4.4vw,40px)] leading-none">Kullanım lisansı</h1>
            </div>
            <p class="fineprint max-w-[42ch]">
                Bu belge, sanatçının verdiği kullanım hakkını kayda geçirir. Hakların sahibi sanatçıdır;
                lisans münhasır değildir.
            </p>
        </div>

        <article class="certificate relative mt-6 bg-paper-4 p-6 text-ink sm:p-9 print:mt-0 print:p-8">

            {{-- Double rule frame, set slightly inside the sheet like a printed border --}}
            <div class="pointer-events-none absolute inset-3 border border-ink/45" aria-hidden="true"></div>
            <div class="pointer-events-none absolute inset-[17px] border border-ink/20" aria-hidden="true"></div>

            <div class="relative px-1 sm:px-2">

                {{-- Letterhead --}}
                <header class="flex flex-wrap items-start justify-between gap-5 border-b border-ink/40 pb-4">
                    <div class="flex items-start gap-3">
                        <img src="{{ asset('images/ssyork-mark.png') }}" alt="Ssyork" class="mt-0.5 h-10 w-10 object-contain mix-blend-multiply">
                        <div>
                            <p class="font-type text-[15px] font-bold uppercase tracking-[0.22em] text-ink">Ssyork</p>
                            <p class="mt-0.5 font-type text-[10px] uppercase tracking-[0.16em] text-ink/55">Bağımsız arşiv · doğrudan lisans</p>
                        </div>
                    </div>

                    <div class="text-right">
                        <p class="font-type text-[9px] uppercase tracking-[0.18em] text-ink/50">Sertifika no.</p>
                        <p class="mt-0.5 font-type text-[13px] font-bold tracking-[0.04em] text-ink">{{ $order->license_key }}</p>
                        <p class="mt-0.5 font-type text-[10px] text-ink/55">{{ $issued?->format('d.m.Y') }} · {{ $catalogue }}</p>
                    </div>
                </header>

                {{-- Title + grant --}}
                <div class="mt-6">
                    <p class="font-type text-[9px] uppercase tracking-[0.28em] text-rust">Lisans sertifikası</p>
                    <h2 class="mt-2 max-w-[26ch] font-display text-[clamp(26px,3.6vw,36px)] leading-[1.06]">
                        {{ $licenseType }} lisansı —
                        <span class="italic">“{{ $order->album?->title }}”</span>
                    </h2>

                    <p class="mt-4 max-w-[62ch] font-type text-[12.5px] leading-[1.85] text-ink/80">
                        {{ $order->artist?->name }} (<span class="text-ink/50">“Lisans veren”</span>) işbu belgeyle
                        {{ $order->name }} (<span class="text-ink/50">“Lisans alan”</span>) adına, aşağıda tanımlanan
                        kayıt üzerinde, belirtilen bölge ve kapsamla sınırlı olmak üzere münhasır olmayan bir kullanım
                        hakkı tanır. Hakların mülkiyeti sanatçıda kalır.
                    </p>
                </div>

                {{-- Field block, filled like a form --}}
                <div class="mt-6 grid gap-x-8 gap-y-0 sm:grid-cols-2">
                    @foreach ([
                        ['Lisans alan', $order->name, $order->email],
                        ['Lisans veren', $order->artist?->name, 'Hakların sahibi · münhasır değil'],
                        ['Lisanslanan eser', $order->album?->title, $trackCount.' kayıt · '.$catalogue],
                        ['Lisans türü', $licenseType, 'Bölge: '.$territory],
                    ] as [$label, $value, $sub])
                        <div class="flex items-baseline gap-4 border-b border-dotted border-ink/30 py-2">
                            <span class="w-[104px] shrink-0 font-type text-[9px] uppercase tracking-[0.12em] text-ink/50">{{ $label }}</span>
                            <span class="min-w-0 flex-1">
                                <span class="block truncate font-type text-[13px] font-bold text-ink">{{ $value }}</span>
                                <span class="mt-0.5 block truncate font-type text-[10.5px] text-ink/55">{{ $sub }}</span>
                            </span>
                        </div>
                    @endforeach

                    <div class="flex items-baseline gap-4 border-b border-dotted border-ink/30 py-2">
                        <span class="w-[104px] shrink-0 font-type text-[9px] uppercase tracking-[0.12em] text-ink/50">Düzenleme</span>
                        <span class="min-w-0 flex-1">
                            <span class="block font-type text-[13px] font-bold text-ink">{{ $issued?->format('d.m.Y') }}</span>
                            <span class="mt-0.5 block font-type text-[10.5px] text-ink/55">Sipariş {{ $order->number }}</span>
                        </span>
                    </div>

                    <div class="flex items-center gap-4 py-2">
                        <span class="w-[104px] shrink-0 font-type text-[9px] uppercase tracking-[0.12em] text-ink/50">Kaşe</span>
                        <span class="stamp stamp-red text-[10px]">{{ $territory }}</span>
                    </div>
                </div>

                {{-- Clauses --}}
                <div class="mt-6 border-t border-ink/40 pt-4">
                    <p class="font-type text-[9px] uppercase tracking-[0.22em] text-ink/50">Verilen haklar</p>
                    <ol class="mt-2.5 space-y-1.5">
                        @foreach (array_filter([
                            'Lisans alan, eseri yukarıda belirtilen bölgede, münhasır olmayan biçimde kullanabilir.',
                            'Lisans veren eserin tam mülkiyetini korur ve eseri başkalarına da lisanslayabilir.',
                            'Lisans alan eseri tek başına bir varlık olarak satamaz, devredemez veya yeniden dağıtamaz.',
                            'Prodüksiyonun izin verdiği her yerde '.$order->artist?->name.' adına atıf yapılır.',
                            $licenseItem?->territory && $licenseItem->territory !== 'worldwide'
                                ? $territory.' dışındaki kullanımlar ayrı bir lisans gerektirir.'
                                : 'Bu lisans dünya genelinde geçerlidir; süre sertifikada yazılıdır.',
                        ]) as $clause)
                            <li class="flex gap-3 font-type text-[12px] leading-[1.75] text-ink/80">
                                <span class="shrink-0 text-rust">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <span>{{ $clause }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>

                @if ($order->license_notes)
                    <div class="mt-5 border border-ink/25 bg-paper-3/70 px-4 py-3">
                        <p class="font-type text-[9px] uppercase tracking-[0.18em] text-ink/50">Lisans alanın bildirdiği kullanım</p>
                        <p class="mt-1.5 font-type text-[12px] leading-[1.7] text-ink/85">{{ $order->license_notes }}</p>
                    </div>
                @endif

                {{-- Signature + verification --}}
                <div class="mt-8 flex flex-wrap items-end justify-between gap-x-10 gap-y-6">
                    <div class="min-w-[210px]">
                        <p class="font-type text-[9px] uppercase tracking-[0.16em] text-ink/50">Hak sahibi adına</p>
                        <p class="mt-2 font-hand text-[30px] leading-none text-prussian">Ssyork</p>
                        <div class="mt-1 w-[210px] border-t border-ink/50"></div>
                        <p class="mt-1 font-type text-[10px] text-ink/55">Ssyork · doğrudan lisans kaydı</p>
                    </div>

                    <div class="text-left sm:text-right">
                        <p class="font-type text-[9px] uppercase tracking-[0.16em] text-ink/50">Doğrulama</p>
                        <p class="mt-1 font-type text-[11px] text-ink/80">ssyork.test/licences/{{ $order->license_key }}</p>
                        <p class="mt-1 font-type text-[10px] uppercase tracking-[0.1em] text-ink/45">
                            {{ $order->number }} · {{ $issued?->format('Y-m-d') }}
                        </p>
                        <p class="mt-2 font-type text-[9px] text-ink/40">Demo sertifikası — hukuki belge niteliği taşımaz.</p>
                    </div>
                </div>
            </div>
        </article>

        <div class="mt-5 flex flex-wrap items-baseline justify-between gap-3 print:hidden">
            <p class="fineprint max-w-[58ch]">
                Bu lisansı sanatçı doğrudan sattı ve haklarını elinde tutuyor. Ssyork yalnızca barındırma,
                ödeme kaydı ve sertifika kaydını sağlar.
            </p>
            <a href="{{ route('orders.index') }}" class="link-ink">tüm alımlar</a>
        </div>
    </div>

    @push('scripts')
        <style>
            @media print {
                body { background: #ffffff !important; }
                body * { visibility: hidden; }
                .certificate, .certificate * { visibility: visible; }
                .certificate {
                    position: absolute;
                    inset: 0;
                    width: 100%;
                    max-width: none;
                    margin: 0;
                    border: 0;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }
            }
        </style>
    @endpush
</x-app-layout>
