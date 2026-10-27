@php
    $artist = $item->album->user;
    $album = $item->album;
    $isPhysical = $item->isPhysical();
    $isLicense = $item->isLicense();
    $isNameYourPrice = $item->is_name_your_price;
    $unitPrice = $item->price_cents;
    $minimum = $item->starting_price_cents;
    $quantity = old('quantity', 1);

    $catalogue = 'SSY-'.str_pad((string) $album->id, 3, '0', STR_PAD_LEFT);
    $fileNo = $catalogue.'/'.($isLicense ? 'L' : ($isPhysical ? 'P' : 'D')).$item->id;

    $artistShare = $isNameYourPrice ? $minimum : $unitPrice;
    $territoryLabel = $item->territory ? ucfirst(str_replace('-', ' ', $item->territory)) : 'Worldwide';
    $licenseType = match ($item->license_type) {
        'sync' => 'Sync',
        'commercial' => 'Ticari kullanım',
        'personal' => 'Kişisel kullanım',
        default => $item->license_label ?? 'Kullanım',
    };
@endphp

<x-app-layout>
    <div class="page mx-auto max-w-[1080px]">

        <div class="flex flex-wrap items-baseline justify-between gap-3 pb-2 pt-5">
            <a href="{{ route('albums.show', $album) }}#store" class="link-ink">← {{ $album->title }} · arka yüz</a>
            <p class="edition-line tnum">Dosya {{ $fileNo }}</p>
        </div>
        <div class="rule-double"></div>

        <div class="mt-7 flex flex-wrap items-end justify-between gap-x-8 gap-y-3">
            <div>
                <p class="eyebrow-rust">{{ $isLicense ? 'Lisans dosyası' : 'Doğrudan sipariş' }}</p>
                <h1 class="display mt-2 text-[clamp(32px,5vw,52px)] leading-[0.95]">
                    {{ $isLicense ? 'Kullanım hakkı' : 'Sipariş fişi' }}
                </h1>
            </div>
            <p class="max-w-[44ch] font-serif text-[14.5px] leading-[1.65] text-ink/70">
                @if ($isLicense)
                    {{ $artist->name }} bu kaydın kullanım hakkını doğrudan sana veriyor. Sipariş tamamlandığında
                    adına düzenlenmiş, numaralı bir lisans sertifikası üretilir.
                @else
                    Ödemenin tamamı {{ $artist->name }} ile Ssyork arasında paylaşılır; arada aracı yok.
                    Bu bir demo kasasıdır, gerçek kart bilgisi istenmez.
                @endif
            </p>
        </div>

        @if ($errors->any())
            <div class="mt-6 border border-clay/40 bg-clay/[0.06] px-4 py-3">
                <p class="font-mono text-[9px] uppercase tracking-[0.2em] text-clay">Form okunamadı</p>
                <ul class="mt-1.5 space-y-1 font-serif text-[14px] text-ink/80">
                    @foreach ($errors->all() as $error)
                        <li>— {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mt-8 grid items-start gap-8 lg:grid-cols-[minmax(0,1fr)_minmax(0,392px)] lg:gap-10">

            {{-- ------------------- the file ------------------- --}}
            <div class="space-y-6">
                <article class="sheet">
                    <div class="flex items-baseline justify-between gap-3 border-b border-ink/35 px-5 py-2.5">
                        <p class="font-mono text-[9px] uppercase tracking-[0.22em] text-ink/55">
                            {{ $isLicense ? 'Lisans konusu' : 'Sipariş konusu' }}
                        </p>
                        <div class="flex items-center gap-2">
                            <span class="tag">{{ $isLicense ? 'Lisans' : ($isPhysical ? 'Fiziksel' : 'Dijital') }}</span>
                            @if ($isLicense)
                                <span class="stamp stamp-red">{{ $territoryLabel }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-col gap-5 px-5 py-5 sm:flex-row sm:items-start">
                        <x-cover :src="$album->cover_image" :title="$album->title" class="aspect-square w-24 shrink-0 border border-ink/30 sm:w-28" />

                        <div class="min-w-0 flex-1">
                            <h2 class="font-display text-[24px] leading-tight">{{ $item->name }}</h2>
                            <p class="mt-1.5 font-serif text-[14px] text-ink/75">
                                <a href="{{ route('users.profile', $artist) }}" class="transition-colors hover:text-rust">{{ $artist->name }}</a>
                                <span class="mx-1.5 text-ink/30">·</span>
                                <a href="{{ route('albums.show', $album) }}" class="transition-colors hover:text-rust">{{ $album->title }}</a>
                                <span class="mx-1.5 text-ink/30">·</span>
                                <span class="font-mono text-[11px] text-ink/50 tnum">{{ $album->created_at->format('Y') }}</span>
                            </p>

                            <p class="mt-3 max-w-[52ch] font-serif text-[14px] leading-[1.65] text-ink/70">
                                {{ $item->description ?: ($isLicense
                                    ? 'Aşağıda yazılı kullanım için tek seferlik, münhasır olmayan lisans.'
                                    : 'Sanatçının kendi baskısından doğrudan satın alma.') }}
                            </p>

                            @if ($isNameYourPrice)
                                <p class="mt-3 inline-flex items-baseline gap-2 border border-rust/40 bg-rust/[0.06] px-2 py-1">
                                    <span class="font-mono text-[9px] uppercase tracking-[0.18em] text-rust">fiyatı sen seç</span>
                                    <span class="font-mono text-[11px] text-ink/60 tnum">en az €{{ number_format($minimum / 100, 0) }}</span>
                                </p>
                            @endif
                        </div>
                    </div>

                    {{-- Terms, set like a filling-in form rather than a feature list --}}
                    <dl class="border-t border-ink/25 px-5 py-4">
                        @if ($isLicense)
                            @foreach ([
                                ['Lisans türü', $licenseType],
                                ['Bölge', $territoryLabel],
                                ['Münhasırlık', 'Münhasır değil'],
                                ['Süre', 'Sertifikada yazılı'],
                                ['Hak sahibi', $artist->name],
                            ] as [$label, $value])
                                <div class="flex items-baseline gap-4 border-b border-dotted border-ink/25 py-1.5 last:border-0">
                                    <dt class="w-28 shrink-0 font-mono text-[9px] uppercase tracking-[0.16em] text-ink/45">{{ $label }}</dt>
                                    <dd class="font-type text-[13.5px] text-ink">{{ $value }}</dd>
                                </div>
                            @endforeach
                        @elseif ($isPhysical)
                            @foreach ([
                                ['Baskı', $item->format_label ?? 'Fiziksel'],
                                ['Durum', $item->stock !== null ? ($item->stock > 0 ? $item->stock.' adet kaldı' : 'tükendi') : 'sipariş üzerine'],
                                ['Numaralandırma', 'elle numaralı'],
                                ['Kargo', 'sipariş sonrası e-posta ile'],
                                ['Satıcı', $artist->name],
                            ] as [$label, $value])
                                <div class="flex items-baseline gap-4 border-b border-dotted border-ink/25 py-1.5 last:border-0">
                                    <dt class="w-28 shrink-0 font-mono text-[9px] uppercase tracking-[0.16em] text-ink/45">{{ $label }}</dt>
                                    <dd class="font-type text-[13.5px] text-ink">{{ $value }}</dd>
                                </div>
                            @endforeach
                        @else
                            @foreach ([
                                ['Teslim', 'anında indirme bağlantısı'],
                                ['Biçim', 'yüksek kalite dijital dosya'],
                                ['Akış', 'kütüphanede sınırsız'],
                                ['Satıcı', $artist->name],
                                ['Katalog', $catalogue],
                            ] as [$label, $value])
                                <div class="flex items-baseline gap-4 border-b border-dotted border-ink/25 py-1.5 last:border-0">
                                    <dt class="w-28 shrink-0 font-mono text-[9px] uppercase tracking-[0.16em] text-ink/45">{{ $label }}</dt>
                                    <dd class="font-type text-[13.5px] text-ink">{{ $value }}</dd>
                                </div>
                            @endforeach
                        @endif
                    </dl>

                    <p class="border-t border-ink/25 px-5 py-3">
                        <span class="fineprint">
                            @if ($isLicense)
                                Haklar sanatçıda kalır; lisans münhasır değildir ve üçüncü kişilere devredilemez.
                                Sertifika, kullanım alanını ve bölgeyi yazılı kayda geçirir.
                            @else
                                Bu sipariş demo ortamında tamamlanır. Fiziksel ürünler gerçekten gönderilmez,
                                ancak sipariş kaydı ve makbuz kalıcı olarak saklanır.
                            @endif
                        </span>
                    </p>
                </article>

                {{-- What arrives, in plain words --}}
                <section class="border-t border-ink/25 pt-4">
                    <p class="eyebrow">Sipariş sonrası</p>
                    <ul class="mt-3 space-y-2">
                        @if ($isLicense)
                            @foreach ([
                                'Numaralı lisans sertifikası — yazdırılabilir, adına düzenlenmiş.',
                                'Kullanım bölgesi ve süresi sertifikada yazılı olarak belirtilir.',
                                'Sertifika numarası ile kayıt doğrulanabilir.',
                            ] as $line)
                                <li class="flex gap-3 font-serif text-[14px] leading-snug text-ink/75">
                                    <span class="mt-[2px] shrink-0 font-mono text-[10px] text-rust">§</span>
                                    {{ $line }}
                                </li>
                            @endforeach
                        @elseif ($isPhysical)
                            @foreach ([
                                'Elle paketlenmiş, numaralı baskı; kargo bilgisi e-posta ile.',
                                'Kaydı hemen dinleyebilmen için dijital kopya.',
                                'Makbuz ve sipariş numarası hesabında saklanır.',
                            ] as $line)
                                <li class="flex gap-3 font-serif text-[14px] leading-snug text-ink/75">
                                    <span class="mt-[2px] shrink-0 font-mono text-[10px] text-rust">§</span>
                                    {{ $line }}
                                </li>
                            @endforeach
                        @else
                            @foreach ([
                                'Albümün tamamı, indirme bağlantısıyla birlikte.',
                                'Kütüphanende kalıcı akış erişimi.',
                                'Sanatçının kendi master dosyalarından kapak ve notlar.',
                            ] as $line)
                                <li class="flex gap-3 font-serif text-[14px] leading-snug text-ink/75">
                                    <span class="mt-[2px] shrink-0 font-mono text-[10px] text-rust">§</span>
                                    {{ $line }}
                                </li>
                            @endforeach
                        @endif
                    </ul>
                </section>

                <p class="border-t border-ink/15 pt-3">
                    <span class="fineprint">
                        E-posta adresin yalnızca bu siparişin makbuzu için kullanılır. Sanatçıyla paylaşmak
                        isteyip istemediğine aşağıdaki kutudan sen karar verirsin — varsayılan olarak hayır.
                        @if ($item->isDigital())
                            Dijital satışlarda platform payı, sanatçının ömür boyu €5.000 dijital satışına
                            ulaştığında %10'a düşer.
                        @endif
                    </span>
                </p>
            </div>

            {{-- ------------------- the carbon copy ------------------- --}}
            <aside class="lg:sticky lg:top-20">
                <form action="{{ route('store.purchase', $item) }}" method="POST" class="sheet-2 relative">
                    @csrf

                    <div class="flex items-baseline justify-between gap-3 border-b border-ink/30 px-4 pb-2 pt-4">
                        <p class="font-type text-[11px] uppercase tracking-[0.18em] text-ink/65">Sipariş fişi</p>
                        <p class="font-mono text-[9px] uppercase tracking-[0.16em] text-ink/40">nüsha 2/2</p>
                    </div>

                    <div class="px-4 py-4">
                        <p class="fineprint">
                            {{ $isLicense ? 'Lisans bedeli' : 'Tutar' }}
                            <span class="mx-1 text-ink/25">·</span>
                            KDV dahil
                        </p>

                        <div class="mt-4 space-y-4">
                            <div>
                                <label class="field-label" for="checkout-name">Ad soyad</label>
                                <input id="checkout-name" name="name" type="text" required maxlength="120"
                                       value="{{ old('name', auth()->user()->name) }}" class="field-line" autocomplete="name">
                            </div>
                            <div>
                                <label class="field-label" for="checkout-email">E-posta</label>
                                <input id="checkout-email" name="email" type="email" required maxlength="180"
                                       value="{{ old('email', auth()->user()->email) }}" class="field-line" autocomplete="email">
                                <p class="fineprint mt-1">makbuz ve indirme bağlantıları buraya</p>
                            </div>

                            @if ($isPhysical)
                                <div>
                                    <label class="field-label" for="checkout-quantity">Adet</label>
                                    <div class="flex items-baseline gap-3">
                                        <button type="button" data-quantity-step="-1"
                                                class="h-7 w-7 shrink-0 border border-ink/35 font-mono text-[13px] leading-none text-ink/70 transition-colors hover:border-ink hover:bg-ink hover:text-paper"
                                                aria-label="Adedi azalt">−</button>
                                        <input id="checkout-quantity" name="quantity" type="number" min="1"
                                               max="{{ $item->stock !== null ? max(1, min(10, $item->stock)) : 10 }}"
                                               value="{{ $quantity }}" class="field-line w-14 text-center tnum" inputmode="numeric">
                                        <button type="button" data-quantity-step="1"
                                                class="h-7 w-7 shrink-0 border border-ink/35 font-mono text-[13px] leading-none text-ink/70 transition-colors hover:border-ink hover:bg-ink hover:text-paper"
                                                aria-label="Adedi artır">+</button>
                                        @if ($item->stock !== null)
                                            <span class="fineprint">{{ $item->stock }} adet var</span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if ($isNameYourPrice)
                                <div>
                                    <label class="field-label" for="checkout-amount">Ödeyeceğin tutar (€)</label>
                                    <input id="checkout-amount" name="amount" type="number" step="0.01"
                                           min="{{ number_format($minimum / 100, 2, '.', '') }}" max="10000" required
                                           value="{{ old('amount', number_format($minimum / 100, 2, '.', '')) }}"
                                           class="field-line tnum" inputmode="decimal">
                                    <div class="mt-2 flex flex-wrap gap-1.5">
                                        @foreach ([$minimum, 1500, 2500, 5000] as $preset)
                                            @if ($preset >= $minimum)
                                                <button type="button" data-amount="{{ number_format($preset / 100, 2, '.', '') }}"
                                                        class="border border-ink/30 px-2 py-1 font-mono text-[10px] tabular-nums text-ink/65 transition-colors hover:border-ink hover:bg-ink hover:text-paper">
                                                    €{{ number_format($preset / 100, 0) }}
                                                </button>
                                            @endif
                                        @endforeach
                                    </div>
                                    <p class="fineprint mt-1.5">en az €{{ number_format($minimum / 100, 2) }} · fazlası sanatçıya kalır</p>
                                </div>
                            @endif

                            @if ($isLicense)
                                <div>
                                    <label class="field-label" for="checkout-notes">Kullanım notu <span class="normal-case tracking-normal text-ink/35">(isteğe bağlı)</span></label>
                                    <textarea id="checkout-notes" name="license_notes" rows="3" maxlength="600" class="field-line"
                                              placeholder="örn. 30 saniyelik marka filmi, Avrupa, 2 yıl">{{ old('license_notes') }}</textarea>
                                    <p class="fineprint mt-1">sertifikaya basılır, sanatçıyla paylaşılır</p>
                                </div>
                            @endif

                            <label class="flex cursor-pointer items-start gap-2.5 border border-ink/20 bg-paper-3/60 px-3 py-2.5">
                                <input type="checkbox" name="consent_fan_contact" value="1"
                                       class="mt-0.5 h-3.5 w-3.5 border-ink/40 text-rust focus:ring-0 focus:ring-offset-0"
                                       @checked(old('consent_fan_contact'))>
                                <span>
                                    <span class="block font-serif text-[13.5px] leading-snug text-ink/85">E-postamı {{ $artist->name }} ile paylaş</span>
                                    <span class="fineprint mt-0.5 block">yeni kayıtlar ve konserler için · istediğim an vazgeçerim</span>
                                </span>
                            </label>
                        </div>

                        {{-- Ledger: the split, printed where you sign --}}
                        <div class="mt-5 border-t border-ink/30 pt-3">
                            <div class="flex items-baseline justify-between gap-3">
                                <span class="font-mono text-[9px] uppercase tracking-[0.16em] text-ink/50" id="checkout-line-label">
                                    {{ $isPhysical ? 'Ara toplam' : 'Bedel' }}
                                </span>
                                <span id="checkout-subtotal" class="font-type text-[14px] text-ink tnum">
                                    €{{ number_format(($isNameYourPrice ? $minimum : $unitPrice) / 100, 2) }}
                                </span>
                            </div>
                            <div class="mt-1 flex items-baseline justify-between gap-3">
                                <span class="font-mono text-[9px] uppercase tracking-[0.16em] text-ink/50">
                                    platform payı (%{{ number_format($feeRate * 100) }})
                                </span>
                                <span id="checkout-fee" class="font-type text-[13px] text-ink/60 tnum">
                                    −€{{ number_format(round(($isNameYourPrice ? $minimum : $unitPrice) * $feeRate) / 100, 2) }}
                                </span>
                            </div>
                            <div class="mt-1 flex items-baseline justify-between gap-3">
                                <span class="font-mono text-[9px] uppercase tracking-[0.16em] text-ink/50">{{ $artist->name }} payı</span>
                                <span id="checkout-artist" class="font-type text-[13px] text-moss tnum">
                                    @if ($isNameYourPrice)
                                        €{{ number_format(($minimum - (int) round($minimum * $feeRate)) / 100, 2) }}
                                    @else
                                        €{{ number_format(($unitPrice - (int) round($unitPrice * $feeRate)) / 100, 2) }}
                                    @endif
                                </span>
                            </div>

                            <div class="mt-3 flex items-baseline justify-between gap-3 border-t border-ink/40 pt-2.5">
                                <span class="font-mono text-[10px] uppercase tracking-[0.18em] text-ink">Ödenecek</span>
                                <span id="checkout-total" class="font-display text-[26px] leading-none tnum">
                                    €{{ number_format(($isNameYourPrice ? $minimum : $unitPrice) / 100, 2) }}
                                </span>
                            </div>
                        </div>

                        <button type="submit" class="btn-ink mt-4 w-full">
                            {{ $isLicense ? 'Onayla & sertifikayı düzenle' : 'Onayla & öde' }}
                        </button>

                        <p class="fineprint mt-2.5 text-center">
                            demo işlem · gerçek ödeme alınmaz · kart istenmez
                        </p>
                    </div>
                </form>

                <div class="mt-4 flex items-baseline justify-between gap-3 border-t border-ink/25 pt-2">
                    <p class="fineprint">
                        makbuz hesabında saklanır
                    </p>
                    <a href="{{ route('orders.index') }}" class="link-ink">alımlarım</a>
                </div>
            </aside>
        </div>
    </div>

    @push('scripts')
        <script>
            (function () {
                const unitCents = {{ $isNameYourPrice ? 0 : $unitPrice }};
                const minimumCents = {{ $minimum }};
                const feeRate = {{ $feeRate }};
                const isNameYourPrice = {{ $isNameYourPrice ? 'true' : 'false' }};
                const quantityInput = document.getElementById('checkout-quantity');
                const amountInput = document.getElementById('checkout-amount');

                const money = (cents) => '€' + (cents / 100).toFixed(2);

                function unitPrice() {
                    if (isNameYourPrice) {
                        const value = parseFloat(amountInput?.value || '0');
                        return Math.max(minimumCents, Math.round((isNaN(value) ? 0 : value) * 100));
                    }
                    return unitCents;
                }

                function update() {
                    const quantity = Math.max(1, parseInt(quantityInput?.value || '1', 10) || 1);
                    const subtotal = unitPrice() * quantity;
                    const fee = Math.round(subtotal * feeRate);
                    const artist = subtotal - fee;

                    document.getElementById('checkout-subtotal').textContent = money(subtotal);
                    document.getElementById('checkout-fee').textContent = '−' + money(fee);
                    document.getElementById('checkout-total').textContent = money(subtotal);
                    document.getElementById('checkout-artist').textContent = money(artist);
                }

                quantityInput?.addEventListener('input', update);
                amountInput?.addEventListener('input', update);

                document.querySelectorAll('[data-quantity-step]').forEach((button) => {
                    button.addEventListener('click', function () {
                        const input = document.getElementById('checkout-quantity');
                        if (! input) return;
                        const next = Math.max(
                            parseInt(input.min || '1', 10),
                            Math.min(parseInt(input.max || '10', 10), (parseInt(input.value || '1', 10) || 1) + parseInt(this.dataset.quantityStep, 10))
                        );
                        input.value = next;
                        update();
                    });
                });

                document.querySelectorAll('[data-amount]').forEach((button) => {
                    button.addEventListener('click', function () {
                        if (! amountInput) return;
                        amountInput.value = this.dataset.amount;
                        update();
                    });
                });
            })();
        </script>
    @endpush
</x-app-layout>
