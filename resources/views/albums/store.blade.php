@php
    $catalogue = 'SSY-'.str_pad((string) $album->id, 3, '0', STR_PAD_LEFT);

    $physicalLive = $physical->where('is_active', true)->count();
    $licensesLive = $licenses->where('is_active', true)->count();
    $anyLive = ($digital?->is_active) || $physicalLive || $licensesLive;

    $money = fn (?int $cents) => '€'.number_format((int) $cents / 100, 0, ',', '.');
    $threshold = min(100, $lifetimeDigital / \App\Models\StoreItem::DIGITAL_REDUCED_AFTER_CENTS * 100);

    $formatLabel = fn (?string $format) => match ($format) {
        'vinyl' => 'Plak',
        'cassette' => 'Kaset',
        'cd' => 'CD',
        'merch' => 'Ürün',
        default => 'Baskı',
    };

    $licenseLabel = fn (?string $type) => match ($type) {
        'sync' => 'Senkron',
        'commercial' => 'Reklam',
        'mechanical' => 'Mekanik',
        'performance' => 'Performans',
        'personal' => 'Kişisel kullanım',
        default => 'Kullanım',
    };

    $territoryLabel = fn (?string $territory) => match ($territory) {
        'europe' => 'Avrupa',
        'north-america' => 'Kuzey Amerika',
        'uk' => 'Birleşik Krallık',
        'asia' => 'Asya',
        'latin-america' => 'Latin Amerika',
        'africa' => 'Afrika',
        default => 'Dünya geneli',
    };
@endphp

<x-app-layout>
    <div class="page mx-auto max-w-[1080px]">

        <div class="flex flex-wrap items-baseline justify-between gap-3 pb-2 pt-5">
            <a href="{{ route('albums.show', $album) }}" class="link-ink">← Kapağa dön</a>
            <p class="edition-line tnum">{{ $catalogue }} · vitrin defteri</p>
        </div>
        <div class="rule-double"></div>

        {{-- Letterhead --}}
        <div class="mt-6 grid gap-x-12 gap-y-5 lg:grid-cols-[minmax(0,1fr)_auto] lg:items-end">
            <div>
                <p class="eyebrow-rust">Kapağın arkası · doğrudan satış</p>
                <h1 class="display mt-2 text-[clamp(32px,4.8vw,46px)] leading-none">Vitrin &amp; lisans</h1>
                <p class="mt-2 max-w-[56ch] font-serif text-[15px] leading-[1.65] text-ink/70">
                    Kaydı, fiziksel baskıları ve kullanım haklarını doğrudan dinleyiciye sat. Haklar sende kalır;
                    Ssyork yalnızca vitrini ve ödemeyi yürütür.
                </p>
            </div>

            <div class="flex flex-wrap items-baseline gap-4">
                <a href="{{ route('albums.edit', $album) }}" class="btn-line">Kaydı düzenle</a>
                @if ($anyLive)
                    <a href="{{ route('albums.show', $album) }}#store" class="btn-ink">Vitrini gör</a>
                @endif
            </div>
        </div>

        @if ($errors->any())
            <div class="mt-6 flex flex-wrap items-baseline gap-3 border-y border-clay/50 bg-clay/[0.06] px-4 py-2.5">
                <span class="stamp stamp-red shrink-0">Hata</span>
                <p class="font-serif text-[14px] leading-snug text-clay">{{ $errors->first() }}</p>
            </div>
        @endif

        @if (session('success'))
            <div class="mt-6 flex flex-wrap items-baseline gap-3 border-y border-moss/45 bg-moss/[0.05] px-4 py-2.5">
                <span class="stamp shrink-0 text-moss">Kayıt</span>
                <p class="font-serif text-[14px] leading-snug text-ink/75">{{ session('success') }}</p>
            </div>
        @endif

        <div class="mt-8 grid gap-x-12 gap-y-8 lg:grid-cols-[minmax(0,1fr)_284px] lg:items-start">
            <div class="space-y-6">

                {{-- 01 · Digital --}}
                <section class="sheet">
                    <div class="flex flex-wrap items-baseline justify-between gap-3 border-b border-ink/30 px-4 py-2.5 sm:px-5">
                        <p class="font-mono text-[9px] uppercase tracking-[0.22em] text-ink/55">01 · Dijital albüm</p>
                        @if ($digital)
                            <span class="stamp shrink-0 {{ $digital->is_active ? 'text-moss' : 'text-ink/40' }}">
                                {{ $digital->is_active ? 'yayında' : 'duraklatıldı' }}
                            </span>
                        @else
                            <p class="fineprint">henüz açılmadı</p>
                        @endif
                    </div>

                    <p class="border-b border-ink/15 px-4 py-3 font-serif text-[13.5px] leading-snug text-ink/60 sm:px-5">
                        Yüksek kaliteli indirme ve kütüphanede akış. İstersen fiyatı dinleyiciye bırak;
                        alt sınırı sen koyarsın.
                    </p>

                    <form action="{{ route('albums.store.digital', $album) }}" method="POST" class="px-4 py-5 sm:px-5">
                        @csrf

                        <div class="grid gap-x-8 gap-y-5 sm:grid-cols-2">
                            <div>
                                <label class="field-label" for="digital_price">Fiyat (€)</label>
                                <input id="digital_price" name="price" type="number" step="0.01" min="0" max="1000" required
                                       value="{{ old('price', $digital ? number_format($digital->price_cents / 100, 2, '.', '') : '8.00') }}"
                                       class="field-input">
                                @error('price')
                                    <p class="mt-1.5 font-mono text-[10px] text-clay">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="field-label" for="digital_min">En düşük fiyat (€)</label>
                                <input id="digital_min" name="min_price" type="number" step="0.01" min="0" max="1000"
                                       value="{{ old('min_price', $digital?->min_price_cents ? number_format($digital->min_price_cents / 100, 2, '.', '') : '') }}"
                                       placeholder="yalnızca serbest fiyatta" class="field-input">
                                <p class="fineprint mt-1">serbest fiyat açıksa zorunlu</p>
                                @error('min_price')
                                    <p class="mt-1.5 font-mono text-[10px] text-clay">{{ $message }}</p>
                                @enderror
                            </div>

                            <label class="flex cursor-pointer items-start gap-3 border-t border-ink/20 pt-4 sm:col-span-2">
                                <input type="checkbox" name="is_name_your_price" value="1"
                                       class="mt-1 h-3.5 w-3.5 border-ink/40 text-rust focus:ring-0 focus:ring-offset-0"
                                       @checked(old('is_name_your_price', $digital?->is_name_your_price))>
                                <span>
                                    <span class="block font-serif text-[15px] text-ink">Fiyatı dinleyici seçsin</span>
                                    <span class="fineprint mt-0.5 block">alt sınırın üstünde istediği kadar ödeyebilir · desteğe açık</span>
                                </span>
                            </label>

                            <div class="sm:col-span-2">
                                <label class="field-label" for="digital_description">Alıcıya not</label>
                                <textarea id="digital_description" name="description" rows="2" class="field-input resize-none"
                                          placeholder="24 bit indirme ve dijital kitapçık dahil.">{{ old('description', $digital?->description) }}</textarea>
                                <p class="fineprint mt-1">fiyat listesinde ürün adının altında görünür</p>
                                @error('description')
                                    <p class="mt-1.5 font-mono text-[10px] text-clay">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-6 flex flex-wrap items-baseline justify-between gap-3 border-t border-ink/20 pt-4">
                            <label class="flex cursor-pointer items-baseline gap-2.5">
                                <input type="checkbox" name="is_active" value="1"
                                       class="h-3.5 w-3.5 translate-y-[1px] border-ink/40 text-rust focus:ring-0 focus:ring-offset-0"
                                       @checked(old('is_active', $digital?->is_active ?? true))>
                                <span class="font-mono text-[9px] uppercase tracking-[0.16em] text-ink/60">albüm sayfasında sat</span>
                            </label>

                            <button type="submit" class="btn-ink">
                                {{ $digital ? 'Dijital ayarları kaydet' : 'Dijital albümü aç' }}
                            </button>
                        </div>
                    </form>
                </section>

                {{-- 02 · Physical editions --}}
                <section class="sheet">
                    <div class="flex flex-wrap items-baseline justify-between gap-3 border-b border-ink/30 px-4 py-2.5 sm:px-5">
                        <p class="font-mono text-[9px] uppercase tracking-[0.22em] text-ink/55">02 · Fiziksel baskılar</p>
                        <p class="fineprint tnum">{{ $physicalLive }} / {{ $physical->count() }} yayında</p>
                    </div>

                    @if ($physical->isEmpty())
                        <p class="border-b border-ink/15 px-4 py-4 font-serif text-[14px] leading-relaxed text-ink/60 sm:px-5">
                            Henüz fiziksel baskı yok. Plak, kaset ya da CD eklediğinde sipariş üzerine basılır ve
                            numaralı olarak gönderilir.
                        </p>
                    @else
                        <div class="hidden items-baseline gap-4 border-b border-ink/20 px-1 py-1.5 sm:grid sm:grid-cols-[4.5rem_minmax(0,1fr)_5rem_6.5rem_2rem]">
                            <span class="font-mono text-[9px] uppercase tracking-[0.18em] text-ink/40">Biçim</span>
                            <span class="font-mono text-[9px] uppercase tracking-[0.18em] text-ink/40">Baskı</span>
                            <span class="text-right font-mono text-[9px] uppercase tracking-[0.18em] text-ink/40">Fiyat</span>
                            <span class="text-right font-mono text-[9px] uppercase tracking-[0.18em] text-ink/40">Stok</span>
                            <span></span>
                        </div>

                        @foreach ($physical as $item)
                            <details class="group border-b border-ink/15">
                                <summary class="grid cursor-pointer list-none grid-cols-[4.2rem_minmax(0,1fr)_auto] items-baseline gap-x-4 gap-y-0.5 px-1 py-3 transition-colors hover:bg-ink/[0.035] sm:grid-cols-[4.5rem_minmax(0,1fr)_5rem_6.5rem_2rem] sm:items-center">
                                    <span class="font-mono text-[9px] uppercase tracking-[0.14em] {{ $item->is_active ? 'text-ink/60' : 'text-ink/30' }}">
                                        {{ $formatLabel($item->format) }}
                                    </span>

                                    <span class="min-w-0">
                                        <span class="block truncate font-serif text-[15.5px] {{ $item->is_active ? 'text-ink' : 'text-ink/45' }}">
                                            {{ $item->name }}
                                        </span>
                                        <span class="mt-0.5 block font-mono text-[9px] uppercase tracking-[0.14em] text-ink/40 sm:hidden">
                                            {{ $item->stock !== null ? $item->stock.' adet' : 'sipariş üzerine' }}
                                            <span class="text-ink/20">·</span>
                                            {{ $item->is_active ? 'yayında' : 'duraklatıldı' }}
                                        </span>
                                    </span>

                                    <span class="text-right font-mono text-[13px] tabular-nums text-ink/75">{{ $money($item->price_cents) }}</span>

                                    <span class="hidden text-right font-mono text-[10px] tabular-nums text-ink/45 sm:block">
                                        {{ $item->stock !== null ? $item->stock : '—' }}
                                    </span>

                                    <span class="hidden justify-self-end font-mono text-[10px] text-ink/30 transition-colors group-open:text-rust sm:block" aria-hidden="true">＋</span>
                                </summary>

                                <div class="border-t border-dashed border-ink/25 bg-paper-2/70 px-1 py-4">
                                    <form id="physical-{{ $item->id }}" action="{{ route('store-items.update', $item) }}" method="POST"
                                          class="grid gap-x-6 gap-y-4 sm:grid-cols-[minmax(0,1fr)_6.5rem_5.5rem]">
                                        @csrf
                                        @method('PATCH')

                                        <div>
                                            <label class="field-label" for="physical-name-{{ $item->id }}">Baskı adı</label>
                                            <input id="physical-name-{{ $item->id }}" name="name" value="{{ $item->name }}" class="field-input" required>
                                        </div>

                                        <div>
                                            <label class="field-label" for="physical-price-{{ $item->id }}">Fiyat (€)</label>
                                            <input id="physical-price-{{ $item->id }}" name="price" type="number" step="0.01" min="0"
                                                   value="{{ number_format($item->price_cents / 100, 2, '.', '') }}" class="field-input" required>
                                        </div>

                                        <div>
                                            <label class="field-label" for="physical-stock-{{ $item->id }}">Stok</label>
                                            <input id="physical-stock-{{ $item->id }}" name="stock" type="number" min="0"
                                                   value="{{ $item->stock }}" placeholder="—" class="field-input">
                                        </div>

                                        <div class="sm:col-span-3">
                                            <label class="field-label" for="physical-desc-{{ $item->id }}">Baskı notu</label>
                                            <textarea id="physical-desc-{{ $item->id }}" name="description" rows="2" class="field-input resize-none"
                                                      placeholder="180 g plak, kapak içinde imzalı insert.">{{ $item->description }}</textarea>
                                        </div>

                                        <div class="flex flex-wrap items-baseline justify-between gap-3 border-t border-ink/20 pt-3 sm:col-span-3">
                                            <label class="flex cursor-pointer items-baseline gap-2.5">
                                                <input type="checkbox" name="is_active" value="1"
                                                       class="h-3.5 w-3.5 translate-y-[1px] border-ink/40 text-rust focus:ring-0 focus:ring-offset-0"
                                                       @checked($item->is_active)>
                                                <span class="font-mono text-[9px] uppercase tracking-[0.16em] text-ink/60">yayında</span>
                                            </label>

                                            <button type="submit" class="btn-line">Kaydet</button>
                                        </div>
                                    </form>

                                    <form action="{{ route('store-items.destroy', $item) }}" method="POST"
                                          onsubmit="return confirm('Bu baskı vitrinden kaldırılsın mı?')"
                                          class="mt-2 flex justify-end">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-mono text-[9px] uppercase tracking-[0.16em] text-ink/35 transition-colors hover:text-clay">
                                            ilanı kaldır
                                        </button>
                                    </form>
                                </div>
                            </details>
                        @endforeach
                    @endif

                    <details class="group">
                        <summary class="flex cursor-pointer list-none items-baseline justify-between gap-3 px-4 py-3 transition-colors hover:bg-ink/[0.03] sm:px-5">
                            <span class="font-mono text-[10px] uppercase tracking-[0.16em] text-rust">＋ Fiziksel baskı ekle</span>
                            <span class="fineprint">plak · kaset · CD · ürün</span>
                        </summary>

                        <form action="{{ route('albums.store.items.store', $album) }}" method="POST"
                              class="grid gap-x-6 gap-y-4 border-t border-ink/20 px-4 py-4 sm:grid-cols-2 sm:px-5">
                            @csrf
                            <input type="hidden" name="type" value="physical">

                            <div class="sm:col-span-2">
                                <label class="field-label" for="new_physical_name">Baskı adı</label>
                                <input id="new_physical_name" name="name" class="field-input"
                                       placeholder="12&quot; plak — şeffaf mavi" required>
                            </div>

                            <div>
                                <label class="field-label" for="new_physical_format">Biçim</label>
                                <select id="new_physical_format" name="format" class="field-input" required>
                                    <option value="vinyl">Plak</option>
                                    <option value="cassette">Kaset</option>
                                    <option value="cd">CD</option>
                                    <option value="merch">Ürün</option>
                                </select>
                            </div>

                            <div class="grid grid-cols-2 gap-x-6">
                                <div>
                                    <label class="field-label" for="new_physical_price">Fiyat (€)</label>
                                    <input id="new_physical_price" name="price" type="number" step="0.01" min="0.5" value="22.00" class="field-input" required>
                                </div>
                                <div>
                                    <label class="field-label" for="new_physical_stock">Stok</label>
                                    <input id="new_physical_stock" name="stock" type="number" min="0" placeholder="50" class="field-input">
                                </div>
                            </div>

                            <div class="sm:col-span-2">
                                <label class="field-label" for="new_physical_desc">Baskı notu</label>
                                <textarea id="new_physical_desc" name="description" rows="2" class="field-input resize-none"
                                          placeholder="180 g plak, kapak içinde imzalı insert."></textarea>
                                <p class="fineprint mt-1">stok boş bırakılırsa sipariş üzerine basılır</p>
                            </div>

                            <div class="flex justify-end border-t border-ink/20 pt-3 sm:col-span-2">
                                <button type="submit" class="btn-line">Baskıyı ekle</button>
                            </div>
                        </form>
                    </details>
                </section>

                {{-- 03 · Licence offers --}}
                <section class="sheet">
                    <div class="flex flex-wrap items-baseline justify-between gap-3 border-b border-ink/30 px-4 py-2.5 sm:px-5">
                        <p class="font-mono text-[9px] uppercase tracking-[0.22em] text-ink/55">03 · Lisans ilanları</p>
                        <p class="fineprint tnum">{{ $licensesLive }} / {{ $licenses->count() }} yayında</p>
                    </div>

                    @if ($licenses->isEmpty())
                        <p class="border-b border-ink/15 px-4 py-4 font-serif text-[14px] leading-relaxed text-ink/60 sm:px-5">
                            Henüz lisans ilanı yok. Senkron, reklam ya da kişisel kullanım hakkı satışa açıldığında
                            alıcıya numaralı bir sertifika düzenlenir.
                        </p>
                    @else
                        <div class="hidden items-baseline gap-4 border-b border-ink/20 px-1 py-1.5 sm:grid sm:grid-cols-[8.5rem_minmax(0,1fr)_5.5rem_2rem]">
                            <span class="font-mono text-[9px] uppercase tracking-[0.18em] text-ink/40">Hak</span>
                            <span class="font-mono text-[9px] uppercase tracking-[0.18em] text-ink/40">İlan</span>
                            <span class="text-right font-mono text-[9px] uppercase tracking-[0.18em] text-ink/40">Fiyat</span>
                            <span></span>
                        </div>

                        @foreach ($licenses as $item)
                            <details class="group border-b border-ink/15">
                                <summary class="grid cursor-pointer list-none grid-cols-[minmax(0,1fr)_auto] items-baseline gap-x-4 gap-y-0.5 px-1 py-3 transition-colors hover:bg-ink/[0.035] sm:grid-cols-[8.5rem_minmax(0,1fr)_5.5rem_2rem] sm:items-center">
                                    <span class="col-span-2 font-mono text-[9px] uppercase tracking-[0.14em] {{ $item->is_active ? 'text-ink/60' : 'text-ink/30' }} sm:col-span-1">
                                        {{ $licenseLabel($item->license_type) }}
                                    </span>

                                    <span class="col-span-2 min-w-0 sm:col-span-1">
                                        <span class="flex items-baseline justify-between gap-3">
                                            <span class="flex min-w-0 flex-wrap items-baseline gap-x-2 gap-y-1">
                                                <span class="truncate font-serif text-[15.5px] {{ $item->is_active ? 'text-ink' : 'text-ink/45' }}">
                                                    {{ $item->name }}
                                                </span>
                                                <span class="tag shrink-0">{{ $territoryLabel($item->territory) }}</span>
                                            </span>
                                            <span class="shrink-0 font-mono text-[13px] tabular-nums text-ink/75 sm:hidden">
                                                {{ $money($item->price_cents) }}
                                            </span>
                                        </span>
                                        <span class="mt-0.5 block font-mono text-[9px] uppercase tracking-[0.14em] text-ink/40 sm:hidden">
                                            {{ $item->is_active ? 'yayında' : 'duraklatıldı' }}
                                        </span>
                                    </span>

                                    <span class="hidden text-right font-mono text-[13px] tabular-nums text-ink/75 sm:block">
                                        {{ $money($item->price_cents) }}
                                    </span>

                                    <span class="hidden justify-self-end font-mono text-[10px] text-ink/30 transition-colors group-open:text-rust sm:block" aria-hidden="true">＋</span>
                                </summary>

                                <div class="border-t border-dashed border-ink/25 bg-paper-2/70 px-1 py-4">
                                    <form id="license-{{ $item->id }}" action="{{ route('store-items.update', $item) }}" method="POST"
                                          class="grid gap-x-6 gap-y-4 sm:grid-cols-[minmax(0,1fr)_7rem]">
                                        @csrf
                                        @method('PATCH')

                                        <div>
                                            <label class="field-label" for="license-name-{{ $item->id }}">İlan adı</label>
                                            <input id="license-name-{{ $item->id }}" name="name" value="{{ $item->name }}" class="field-input" required>
                                        </div>

                                        <div>
                                            <label class="field-label" for="license-price-{{ $item->id }}">Fiyat (€)</label>
                                            <input id="license-price-{{ $item->id }}" name="price" type="number" step="0.01" min="0"
                                                   value="{{ number_format($item->price_cents / 100, 2, '.', '') }}" class="field-input" required>
                                        </div>

                                        <div class="sm:col-span-2">
                                            <label class="field-label" for="license-desc-{{ $item->id }}">Kapsam</label>
                                            <textarea id="license-desc-{{ $item->id }}" name="description" rows="2" class="field-input resize-none"
                                                      placeholder="Tek prodüksiyonda tek seferlik senkron kullanımı, dünya geneli, 5 yıl.">{{ $item->description }}</textarea>
                                        </div>

                                        <div class="flex flex-wrap items-baseline justify-between gap-3 border-t border-ink/20 pt-3 sm:col-span-2">
                                            <label class="flex cursor-pointer items-baseline gap-2.5">
                                                <input type="checkbox" name="is_active" value="1"
                                                       class="h-3.5 w-3.5 translate-y-[1px] border-ink/40 text-rust focus:ring-0 focus:ring-offset-0"
                                                       @checked($item->is_active)>
                                                <span class="font-mono text-[9px] uppercase tracking-[0.16em] text-ink/60">yayında</span>
                                            </label>

                                            <button type="submit" class="btn-line">Kaydet</button>
                                        </div>
                                    </form>

                                    <form action="{{ route('store-items.destroy', $item) }}" method="POST"
                                          onsubmit="return confirm('Bu lisans ilanı kaldırılsın mı?')"
                                          class="mt-2 flex justify-end">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-mono text-[9px] uppercase tracking-[0.16em] text-ink/35 transition-colors hover:text-clay">
                                            ilanı kaldır
                                        </button>
                                    </form>
                                </div>
                            </details>
                        @endforeach
                    @endif

                    <details class="group">
                        <summary class="flex cursor-pointer list-none items-baseline justify-between gap-3 px-4 py-3 transition-colors hover:bg-ink/[0.03] sm:px-5">
                            <span class="font-mono text-[10px] uppercase tracking-[0.16em] text-rust">＋ Lisans ilanı ekle</span>
                            <span class="fineprint">senkron · reklam · kişisel</span>
                        </summary>

                        <form action="{{ route('albums.store.items.store', $album) }}" method="POST"
                              class="grid gap-x-6 gap-y-4 border-t border-ink/20 px-4 py-4 sm:grid-cols-2 sm:px-5">
                            @csrf
                            <input type="hidden" name="type" value="license">

                            <div class="sm:col-span-2">
                                <label class="field-label" for="new_license_name">İlan adı</label>
                                <input id="new_license_name" name="name" class="field-input"
                                       placeholder="Senkron lisans — dünya geneli" required>
                            </div>

                            <div>
                                <label class="field-label" for="new_license_type">Hak türü</label>
                                <select id="new_license_type" name="license_type" class="field-input" required>
                                    <option value="sync">Senkron (film, TV, oyun)</option>
                                    <option value="commercial">Reklam</option>
                                    <option value="mechanical">Mekanik</option>
                                    <option value="performance">Performans</option>
                                    <option value="personal">Kişisel kullanım</option>
                                </select>
                            </div>

                            <div>
                                <label class="field-label" for="new_license_territory">Bölge</label>
                                <select id="new_license_territory" name="territory" class="field-input">
                                    <option value="worldwide">Dünya geneli</option>
                                    <option value="europe">Avrupa</option>
                                    <option value="north-america">Kuzey Amerika</option>
                                    <option value="uk">Birleşik Krallık</option>
                                    <option value="asia">Asya</option>
                                    <option value="latin-america">Latin Amerika</option>
                                    <option value="africa">Afrika</option>
                                </select>
                            </div>

                            <div class="sm:col-span-2">
                                <label class="field-label" for="new_license_price">Fiyat (€)</label>
                                <input id="new_license_price" name="price" type="number" step="0.01" min="0.5" value="250.00" class="field-input" required>
                            </div>

                            <div class="sm:col-span-2">
                                <label class="field-label" for="new_license_desc">Kapsam</label>
                                <textarea id="new_license_desc" name="description" rows="2" class="field-input resize-none"
                                          placeholder="Tek prodüksiyonda tek seferlik kullanım; bölge ve süre yazılı."></textarea>
                                <p class="fineprint mt-1">satışta sertifikaya basılır · münhasır olmayan hak</p>
                            </div>

                            <div class="flex justify-end border-t border-ink/20 pt-3 sm:col-span-2">
                                <button type="submit" class="btn-line">İlanı aç</button>
                            </div>
                        </form>
                    </details>
                </section>

                <p class="marker pl-1 rotate-[-0.6deg]">fiyatı sen koyarsın, komisyon sabittir</p>
            </div>

            {{-- Margin ledger --}}
            <aside class="space-y-6 lg:sticky lg:top-24">
                <div class="sheet">
                    <div class="flex flex-wrap items-baseline justify-between gap-2 border-b border-ink/30 px-4 py-2.5">
                        <p class="font-mono text-[9px] uppercase tracking-[0.22em] text-ink/55">Komisyon defteri</p>
                        <p class="fineprint">sanatçı / platform</p>
                    </div>

                    <dl class="px-4 py-3">
                        @foreach ([
                            ['Dijital', 85, 15],
                            ['Fiziksel', 90, 10],
                            ['Lisans', 85, 15],
                        ] as [$label, $artistShare, $platformShare])
                            <div class="flex items-baseline gap-2 border-b border-dotted border-ink/25 py-2 last:border-0">
                                <dt class="font-serif text-[14px] text-ink/75">{{ $label }}</dt>
                                <span class="flex-1 border-b border-dotted border-ink/20" aria-hidden="true"></span>
                                <dd class="font-mono text-[12px] tabular-nums text-ink">%{{ $artistShare }}</dd>
                                <dd class="w-12 text-right font-mono text-[10px] tabular-nums text-ink/40">%{{ $platformShare }}</dd>
                            </div>
                        @endforeach
                    </dl>

                    <div class="border-t border-ink/25 px-4 py-4">
                        <div class="flex items-baseline justify-between gap-3">
                            <p class="font-mono text-[9px] uppercase tracking-[0.18em] text-ink/50">Dijital eşik</p>
                            <p class="font-mono text-[10px] tabular-nums text-ink/60">%{{ number_format($threshold, 0, ',', '.') }}</p>
                        </div>

                        <div class="mt-2 h-[3px] bg-ink/15">
                            <div class="h-full bg-rust" style="width: {{ $threshold }}%"></div>
                        </div>

                        <p class="fineprint mt-2.5">
                            €5.000 dijital satıştan sonra komisyon %15'ten %10'a düşer.
                            Şu an €{{ number_format($lifetimeDigital / 100, 0, ',', '.') }}.
                        </p>
                    </div>
                </div>

                <div class="sheet-2">
                    <div class="border-b border-ink/20 px-4 py-2">
                        <p class="font-mono text-[9px] uppercase tracking-[0.22em] text-ink/50">Bu kayıt</p>
                    </div>

                    <div class="px-4 py-4">
                        <p class="font-display text-[34px] leading-none text-ink">{{ \App\Models\Order::money($albumSales) }}</p>
                        <p class="credit mt-1.5">bugüne kadar brüt satış</p>

                        <div class="mt-4 space-y-2 border-t border-ink/20 pt-3">
                            <a href="{{ route('artist.sales') }}" class="flex items-baseline justify-between gap-3 transition-colors hover:text-rust">
                                <span class="font-serif text-[14px] text-ink/75">Satış defteri</span>
                                <span class="font-mono text-[10px] text-ink/35">→</span>
                            </a>
                            <a href="{{ route('artist.fans') }}" class="flex items-baseline justify-between gap-3 transition-colors hover:text-rust">
                                <span class="font-serif text-[14px] text-ink/75">Dinleyici listesi</span>
                                <span class="font-mono text-[10px] text-ink/35">→</span>
                            </a>
                        </div>

                        <p class="fineprint mt-4 border-t border-ink/20 pt-3">
                            Ödemeler satıştan 24 saat sonra netleşir ve günlük olarak toplanır.
                            Sıradaki ödeme {{ now()->addDay()->format('d.m.Y') }}.
                        </p>
                    </div>
                </div>

                <div class="border border-ink/25 bg-rust/[0.045] px-4 py-4">
                    <p class="font-mono text-[9px] uppercase tracking-[0.2em] text-rust">Dinleyici verisi</p>
                    <p class="mt-2 font-serif text-[13.5px] leading-[1.65] text-ink/75">
                        Alıcılar e-postalarını seninle paylaşmayı seçebilir. İzin verenler dinleyici listende
                        görünür; listeyi dışa aktarabilirsin, platformda kilitli kalmaz.
                    </p>
                </div>
            </aside>
        </div>

        <div class="mt-12 flex flex-wrap items-baseline justify-between gap-3 border-t border-ink/25 pt-3">
            <p class="edition-line">Ssyork · vitrin defteri · {{ $catalogue }} · demo ödeme, gerçek tahsilat yok</p>
            <a href="{{ route('albums.show', $album) }}" class="link-ink">vitrini gör</a>
        </div>
    </div>
</x-app-layout>
