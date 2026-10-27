<x-guest-layout>
    <div class="mb-6">
        <p class="eyebrow-rust">Kapalı bölüm</p>
        <h1 class="display mt-2 text-[30px] leading-none">Şifreni doğrula</h1>
        <p class="mt-2 font-serif text-[14px] leading-relaxed text-ink/60">
            Burası hesabının güvenli bölümü. Devam etmek için şifreni yeniden yaz.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div>
            <x-input-label for="password" value="Şifre" />
            <x-text-input id="password" class="mt-0.5 block w-full" type="password" name="password" required autofocus autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <x-primary-button class="mt-6 w-full">
            Doğrula
        </x-primary-button>
    </form>

    <div class="mt-6 flex flex-wrap items-baseline justify-between gap-3 border-t border-ink/20 pt-3">
        <a href="{{ route('dashboard') }}" class="link-ink">vazgeç</a>
        <p class="fineprint">doğrulama 3 saat geçerli</p>
    </div>
</x-guest-layout>
