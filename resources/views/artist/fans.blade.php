@php
    $totalValue = $fans->sum('total');
    $repeatFans = $fans->where('orders', '>', 1)->count();
    $average = $fans->count() ? (int) round($totalValue / $fans->count()) : 0;
    $csv = $fans->map(fn ($fan) => [
        $fan['name'],
        $fan['email'],
        $fan['orders'],
        number_format($fan['total'] / 100, 2, '.', ''),
        $fan['last_order']?->format('Y-m-d'),
    ])->toArray();
@endphp

<x-app-layout>
    <div class="page mx-auto max-w-[1020px]">

        <div class="flex flex-wrap items-baseline justify-between gap-3 pb-2 pt-5">
            <a href="{{ route('artist.sales') }}" class="link-ink">← Satış defteri</a>
            <p class="edition-line tnum">Dinleyici defteri · {{ $fans->count() }} kayıt</p>
        </div>
        <div class="rule-double"></div>

        <div class="mt-6 grid gap-x-12 gap-y-5 lg:grid-cols-[minmax(0,1fr)_auto] lg:items-end">
            <div>
                <p class="eyebrow-rust">İzinli iletişim · sana ait</p>
                <h1 class="display mt-2 text-[clamp(32px,4.8vw,46px)] leading-none">Doğrudan dinleyiciler</h1>
                <p class="mt-2 max-w-[58ch] font-serif text-[15px] leading-[1.65] text-ink/70">
                    E-postasını seninle paylaşmayı seçen alıcılar. Liste sana ait: indir, yanında taşı,
                    doğrudan yaz. Arada platform yok.
                </p>
            </div>

            <div class="flex flex-wrap items-baseline gap-4">
                <a href="{{ route('artist.sales') }}" class="btn-line">Satış defteri</a>
                @if ($fans->isNotEmpty())
                    <button type="button" id="export-fans" class="btn-ink">CSV indir</button>
                @endif
            </div>
        </div>

        {{-- Ledger strip, not a KPI row --}}
        <dl class="mt-8 grid grid-cols-2 gap-y-4 border-y border-ink/30 py-3 sm:grid-cols-4">
            <div class="border-ink/15 pr-4 sm:border-r">
                <dt class="font-mono text-[9px] uppercase tracking-[0.16em] text-ink/40">İzinli dinleyici</dt>
                <dd class="mt-1 font-mono text-[22px] leading-none tabular-nums text-ink">{{ $fans->count() }}</dd>
            </div>
            <div class="pr-4 sm:border-r sm:border-ink/15 sm:pl-4">
                <dt class="font-mono text-[9px] uppercase tracking-[0.16em] text-ink/40">Toplam harcama</dt>
                <dd class="mt-1 font-mono text-[22px] leading-none tabular-nums text-rust"><x-price :cents="$totalValue" /></dd>
            </div>
            <div class="pr-4 sm:border-r sm:border-ink/15 sm:pl-4">
                <dt class="font-mono text-[9px] uppercase tracking-[0.16em] text-ink/40">Tekrar alan</dt>
                <dd class="mt-1 font-mono text-[22px] leading-none tabular-nums text-ink">{{ $repeatFans }}</dd>
            </div>
            <div class="sm:pl-4">
                <dt class="font-mono text-[9px] uppercase tracking-[0.16em] text-ink/40">Ortalama</dt>
                <dd class="mt-1 font-mono text-[22px] leading-none tabular-nums text-ink"><x-price :cents="$average" /></dd>
            </div>
        </dl>

        {{-- Consent note --}}
        <div class="mt-7 flex flex-wrap items-baseline gap-x-3 gap-y-2 border-l-2 border-rust/50 pl-4">
            <span class="stamp shrink-0 text-rust">izin</span>
            <p class="max-w-[68ch] font-serif text-[13.5px] leading-[1.7] text-ink/70">
                Burada yalnızca “e-postamı paylaş” kutusunu işaretleyen alıcılar var. Müzik ve konser
                haberleri için izin verdiler; ilgisiz listelere eklenmek için değil. Her gönderim kısa,
                ilgili ve kolay çıkılabilir olmalı.
            </p>
        </div>

        @if ($fans->isNotEmpty())
            <section class="sheet mt-7">
                <div class="flex flex-wrap items-baseline justify-between gap-3 border-b border-ink/30 px-4 py-2.5 sm:px-5">
                    <p class="font-mono text-[9px] uppercase tracking-[0.22em] text-ink/55">Defter · harcamaya göre</p>
                    <p class="fineprint tnum">{{ $fans->count() }} kişi</p>
                </div>

                <div class="hidden grid-cols-[2rem_minmax(0,1.2fr)_minmax(0,1.5fr)_3.5rem_5rem_5.5rem] items-baseline gap-4 border-b border-ink/20 px-4 py-1.5 sm:grid sm:px-5">
                    <span class="font-mono text-[9px] uppercase tracking-[0.18em] text-ink/40">No</span>
                    <span class="font-mono text-[9px] uppercase tracking-[0.18em] text-ink/40">Dinleyici</span>
                    <span class="font-mono text-[9px] uppercase tracking-[0.18em] text-ink/40">E-posta</span>
                    <span class="text-right font-mono text-[9px] uppercase tracking-[0.18em] text-ink/40">Sipariş</span>
                    <span class="text-right font-mono text-[9px] uppercase tracking-[0.18em] text-ink/40">Harcama</span>
                    <span class="text-right font-mono text-[9px] uppercase tracking-[0.18em] text-ink/40">Son</span>
                </div>

                @foreach ($fans as $fan)
                    <div class="grid gap-x-4 gap-y-1 border-b border-ink/10 px-4 py-3 transition-colors hover:bg-ink/[0.035] sm:grid-cols-[2rem_minmax(0,1.2fr)_minmax(0,1.5fr)_3.5rem_5rem_5.5rem] sm:items-baseline sm:px-5">
                        <span class="hidden font-mono text-[10px] tabular-nums text-ink/30 sm:block">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>

                        <div class="flex min-w-0 items-baseline gap-2.5">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center border border-ink/30 bg-paper-2 font-mono text-[9px] uppercase text-ink/60">
                                {{ mb_strtoupper(mb_substr($fan['name'], 0, 1)) }}
                            </span>
                            <span class="min-w-0">
                                <span class="block truncate font-serif text-[15px] text-ink">{{ $fan['name'] }}</span>
                                <span class="block truncate font-mono text-[8.5px] uppercase tracking-[0.14em] text-ink/40 sm:hidden">{{ $fan['email'] }}</span>
                            </span>
                        </div>

                        <p class="hidden truncate font-mono text-[10px] tracking-[0.02em] text-ink/50 sm:block">{{ $fan['email'] }}</p>

                        <p class="hidden text-right font-mono text-[11px] tabular-nums text-ink/60 sm:block">{{ $fan['orders'] }}</p>

                        <p class="font-mono text-[10px] tabular-nums text-ink/50 sm:hidden">
                            {{ $fan['orders'] }} sipariş
                            <span class="text-ink/20">·</span>
                            son {{ $fan['last_order']?->format('d.m.Y') }}
                            <span class="text-ink/20">·</span>
                            <span class="text-[11px] text-rust"><x-price :cents="$fan['total']" /></span>
                        </p>

                        <p class="hidden text-right font-mono text-[12px] tabular-nums text-ink/75 sm:block"><x-price :cents="$fan['total']" /></p>
                        <p class="hidden text-right font-mono text-[10px] tabular-nums text-ink/45 sm:block">{{ $fan['last_order']?->format('d.m.Y') }}</p>
                    </div>
                @endforeach

                <div class="flex flex-wrap items-baseline justify-between gap-3 px-4 py-3 sm:px-5">
                    <p class="fineprint">CSV: ad, e-posta, sipariş, harcama, son sipariş tarihi</p>
                    <button type="button" id="copy-emails"
                            class="font-mono text-[10px] uppercase tracking-[0.16em] text-ink/55 underline decoration-ink/25 underline-offset-4 transition-colors hover:text-rust">
                        tüm e-postaları kopyala
                    </button>
                </div>
            </section>
        @else
            <section class="sheet mt-7 px-5 py-10 sm:px-8">
                <p class="eyebrow-rust">Defter boş</p>
                <h2 class="display mt-2 max-w-[26ch] text-[clamp(26px,3.6vw,34px)] leading-[1.05]">Henüz kimse izin vermedi.</h2>
                <p class="mt-3 max-w-[54ch] font-serif text-[15px] leading-[1.7] text-ink/65">
                    Biri vitrininden satın alıp e-postasını paylaşmayı seçtiğinde burada sipariş geçmişiyle
                    birlikte görünür. İzin yalnızca alıcıdan gelebilir; sen ekleyemezsin.
                </p>
                <div class="mt-6 flex flex-wrap items-baseline gap-x-6 gap-y-3 border-t border-ink/25 pt-4">
                    <a href="{{ route('albums.index') }}" class="btn-ink">Vitrinleri aç</a>
                    <a href="{{ route('artist.sales') }}" class="link-ink">satış defterine dön</a>
                </div>
            </section>
        @endif

        <div class="mt-10 flex flex-wrap items-baseline justify-between gap-3 border-t border-ink/25 pt-3">
            <p class="edition-line">Ssyork · dinleyici defteri · izin kayıtları satın alma anında alınır</p>
            <a href="{{ route('artist.sales') }}" class="link-ink">satış defteri</a>
        </div>
    </div>

    @push('scripts')
        <script>
            (function () {
                const fans = @json($csv);
                const emails = fans.map((row) => row[1]);

                document.getElementById('export-fans')?.addEventListener('click', function () {
                    const rows = [['Ad', 'E-posta', 'Sipariş', 'Harcama (EUR)', 'Son sipariş'], ...fans];
                    const content = rows.map((row) => row.map((cell) => '"' + String(cell ?? '').replaceAll('"', '""') + '"').join(',')).join('\n');
                    const blob = new Blob(['\ufeff' + content], { type: 'text/csv;charset=utf-8;' });
                    const link = document.createElement('a');
                    link.href = URL.createObjectURL(blob);
                    link.download = 'ssyork-dinleyiciler.csv';
                    document.body.appendChild(link);
                    link.click();
                    link.remove();
                    URL.revokeObjectURL(link.href);
                });

                document.getElementById('copy-emails')?.addEventListener('click', async function () {
                    try {
                        await navigator.clipboard.writeText(emails.join(', '));
                        this.textContent = 'e-postalar kopyalandı';
                    } catch (error) {
                        this.textContent = 'kopyalanamadı';
                    }
                });
            })();
        </script>
    @endpush
</x-app-layout>
