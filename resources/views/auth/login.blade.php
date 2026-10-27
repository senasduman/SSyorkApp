<x-guest-layout>
    <div class="mb-6">
        <p class="eyebrow-rust">Tekrar hoş geldin</p>
        <h1 class="display mt-2 text-[30px] leading-none">Arşive giriş</h1>
        <p class="mt-2 font-serif text-[14px] leading-relaxed text-ink/60">
            Kaldığın yerden devam et. Kütüphanen, beğendiklerin ve siparişlerin seni bekliyor.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="email" value="E-posta" />
            <x-text-input id="email" class="mt-0.5 block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Şifre" />
            <x-text-input id="password" class="mt-0.5 block w-full"
                          type="password"
                          name="password"
                          required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div class="mt-4 flex items-baseline justify-between gap-4">
            <label for="remember_me" class="inline-flex cursor-pointer items-center gap-2">
                <input id="remember_me" type="checkbox" class="h-3.5 w-3.5 border-ink/40 text-rust focus:ring-0 focus:ring-offset-0" name="remember">
                <span class="font-mono text-[9px] uppercase tracking-[0.16em] text-ink/55">Beni hatırla</span>
            </label>

            @if (Route::has('password.request'))
                <a class="link-ink" href="{{ route('password.request') }}">
                    Şifremi unuttum
                </a>
            @endif
        </div>

        <x-primary-button class="mt-6 w-full">
            Giriş yap
        </x-primary-button>
    </form>

    <div class="mt-6 border-t border-ink/20 pt-3">
        <p class="font-mono text-[9px] uppercase tracking-[0.2em] text-ink/40">Demo hesapları</p>
        <dl class="mt-2 space-y-1 font-mono text-[10px] leading-relaxed text-ink/60">
            <div class="flex justify-between gap-3">
                <dt class="uppercase tracking-[0.12em] text-ink/40">Dinleyici</dt>
                <dd>demo@ssyork.test · password</dd>
            </div>
            <div class="flex justify-between gap-3">
                <dt class="uppercase tracking-[0.12em] text-ink/40">Sanatçı</dt>
                <dd>the-stranders@ssyork.test · password</dd>
            </div>
        </dl>
        <p class="mt-3 font-serif text-[13px] text-ink/55">
            Hesabın yok mu?
            <a href="{{ route('register') }}" class="link-ink ml-1">Kayıt ol</a>
        </p>
    </div>
</x-guest-layout>
