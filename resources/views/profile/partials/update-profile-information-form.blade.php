<section class="space-y-5">
    <div>
        <h2 class="font-display text-lg text-ink">{{ __('Profile information') }}</h2>
        <p class="mt-1 text-sm text-ink/50">{{ __("Update your account's profile information and email address.") }}</p>
    </div>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-5">
        @csrf
        @method('patch')

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="name" class="field-label">{{ __('Name') }}</label>
                <input id="name" name="name" type="text" class="field-input" :value="old('name', $user->name)" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
                <x-input-error class="mt-1.5 text-xs" :messages="$errors->get('name')" />
            </div>

            <div>
                <label for="email" class="field-label">{{ __('Email') }}</label>
                <input id="email" name="email" type="email" class="field-input" value="{{ old('email', $user->email) }}" required autocomplete="username">
                <x-input-error class="mt-1.5 text-xs" :messages="$errors->get('email')" />
            </div>
        </div>

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <div class="rounded-xl border border-amber-300/25 bg-amber-300/[0.07] px-4 py-3 text-sm text-amber-100">
                <p>{{ __('Your email address is unverified.') }}</p>
                <button form="send-verification" class="mt-1 text-xs font-semibold uppercase tracking-widest text-mustard-dark underline underline-offset-4 hover:text-ink">
                    {{ __('Click here to re-send the verification email.') }}
                </button>

                @if (session('status') === 'verification-link-sent')
                    <p class="mt-2 text-xs font-medium text-rust">{{ __('A new verification link has been sent to your email address.') }}</p>
                @endif
            </div>
        @endif

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition
                   x-init="setTimeout(() => show = false, 2500)"
                   class="text-xs font-medium text-rust">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
