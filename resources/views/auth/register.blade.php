<x-guest-layout>
    <div class="mb-6">
        <p class="eyebrow-rust">Arşive katıl</p>
        <h1 class="display mt-2 text-[30px] leading-none">Hesap aç</h1>
        <p class="mt-2 font-serif text-[14px] leading-relaxed text-ink/60">
            Kütüphanen, listelerin ve doğrudan desteklediğin kayıtlar tek yerde durur.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <x-input-label for="name" value="Ad soyad" />
            <x-text-input id="name" class="mt-0.5 block w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" value="E-posta" />
            <x-text-input id="email" class="mt-0.5 block w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Şifre" />
            <x-text-input id="password" class="mt-0.5 block w-full"
                          type="password"
                          name="password"
                          required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Şifre (tekrar)" />
            <x-text-input id="password_confirmation" class="mt-0.5 block w-full"
                          type="password"
                          name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        <div class="mt-6 flex items-baseline justify-between gap-4">
            <a class="link-ink" href="{{ route('login') }}">
                Zaten hesabın var mı?
            </a>

            <x-primary-button>
                Kayıt ol
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
