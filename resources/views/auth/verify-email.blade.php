<x-guest-layout>
    <div class="mb-6">
        <p class="eyebrow-rust">Son adım</p>
        <h1 class="display mt-2 text-[30px] leading-none">E-postanı doğrula</h1>
        <p class="mt-2 font-serif text-[14px] leading-relaxed text-ink/60">
            Kayıt olurken verdiğin adrese bir bağlantı gönderdik. Bağlantıya dokunduğunda hesabın açılır.
            Mektup gelmediyse aşağıdan yeniden isteyebilirsin.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 flex flex-wrap items-baseline gap-2 border-y border-moss/45 bg-moss/[0.05] px-3 py-2">
            <span class="stamp shrink-0 text-moss">Gönderildi</span>
            <p class="font-serif text-[13px] leading-snug text-ink/70">
                Yeni doğrulama bağlantısı kayıtlı adresine yollandı.
            </p>
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <x-primary-button class="w-full">
            Doğrulama e-postasını yeniden gönder
        </x-primary-button>
    </form>

    <div class="mt-6 flex flex-wrap items-baseline justify-between gap-3 border-t border-ink/20 pt-3">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="link-ink">çıkış yap</button>
        </form>
        <p class="fineprint">spam klasörüne de bak</p>
    </div>
</x-guest-layout>
