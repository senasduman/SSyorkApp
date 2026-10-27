<x-guest-layout>
    <div class="mb-6">
        <p class="eyebrow-rust">Hesap kurtarma</p>
        <h1 class="display mt-2 text-[30px] leading-none">Yeni şifre</h1>
        <p class="mt-2 font-serif text-[14px] leading-relaxed text-ink/60">
            Uzun ve tek bir şifre seç. Kaydettiğinde diğer oturumlar kapanır.
        </p>
    </div>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <x-input-label for="email" value="E-posta" />
            <x-text-input id="email" class="mt-0.5 block w-full" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Yeni şifre" />
            <x-text-input id="password" class="mt-0.5 block w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Yeni şifre (tekrar)" />
            <x-text-input id="password_confirmation" class="mt-0.5 block w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        <x-primary-button class="mt-6 w-full">
            Şifreyi kaydet
        </x-primary-button>
    </form>

    <div class="mt-6 flex flex-wrap items-baseline justify-between gap-3 border-t border-ink/20 pt-3">
        <a href="{{ route('login') }}" class="link-ink">girişe dön</a>
        <p class="fineprint">en az 8 karakter</p>
    </div>
</x-guest-layout>
