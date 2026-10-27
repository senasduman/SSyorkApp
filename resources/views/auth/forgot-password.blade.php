<x-guest-layout>
    <div class="mb-6">
        <p class="eyebrow-rust">Hesap kurtarma</p>
        <h1 class="display mt-2 text-[30px] leading-none">Şifremi unuttum</h1>
        <p class="mt-2 font-serif text-[14px] leading-relaxed text-ink/60">
            Kayıtlı e-posta adresini yaz; sana yeni bir şifre seçmen için bağlantı gönderelim.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div>
            <x-input-label for="email" value="E-posta" />
            <x-text-input id="email" class="mt-0.5 block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <x-primary-button class="mt-6 w-full">
            Sıfırlama bağlantısı gönder
        </x-primary-button>
    </form>

    <div class="mt-6 flex flex-wrap items-baseline justify-between gap-3 border-t border-ink/20 pt-3">
        <a href="{{ route('login') }}" class="link-ink">girişe dön</a>
        <p class="fineprint">bağlantı 60 dakika geçerli</p>
    </div>
</x-guest-layout>
