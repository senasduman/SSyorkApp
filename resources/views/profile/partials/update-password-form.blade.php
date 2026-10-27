<form method="post" action="{{ route('password.update') }}">
    @csrf
    @method('put')

    <div class="grid gap-x-8 gap-y-5 sm:grid-cols-3">
        <div>
            <label for="update_password_current_password" class="field-label">Mevcut şifre</label>
            <input id="update_password_current_password" name="current_password" type="password"
                   class="field-input" autocomplete="current-password">
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1.5" />
        </div>

        <div>
            <label for="update_password_password" class="field-label">Yeni şifre</label>
            <input id="update_password_password" name="password" type="password"
                   class="field-input" autocomplete="new-password">
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1.5" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="field-label">Yeni şifre (tekrar)</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password"
                   class="field-input" autocomplete="new-password">
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-1.5" />
        </div>
    </div>

    <div class="mt-6 flex flex-wrap items-baseline justify-between gap-3 border-t border-ink/20 pt-4">
        <p class="fineprint">uzun ve tek bir şifre seç · en az 8 karakter</p>

        <div class="flex items-baseline gap-4">
            @if (session('status') === 'password-updated')
                <span class="stamp stamp-red">Kaydedildi</span>
            @endif
            <x-primary-button>Şifreyi güncelle</x-primary-button>
        </div>
    </div>
</form>
