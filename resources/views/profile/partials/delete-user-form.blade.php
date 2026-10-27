<div>
    <p class="max-w-[62ch] font-serif text-[14.5px] leading-[1.7] text-ink/70">
        Hesabını kapattığında kütüphanen, listelerin, siparişlerin ve varsa lisans sertifikaların
        kalıcı olarak silinir. Saklamak istediğin bir şey varsa önce makbuzlarını indir.
    </p>

    <div class="mt-4 flex flex-wrap items-baseline justify-between gap-3">
        <x-danger-button
            x-data=""
            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        >Hesabı sil</x-danger-button>

        <span class="fineprint">bu işlem geri alınamaz</span>
    </div>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <p class="font-mono text-[9px] uppercase tracking-[0.2em] text-clay">Kapatma onayı</p>

            <h2 class="mt-2 font-display text-[24px] leading-tight text-ink">
                Dosyayı kalıcı olarak kapat?
            </h2>

            <p class="mt-2 max-w-[46ch] font-serif text-[14px] leading-[1.7] text-ink/70">
                Bu işlem geri alınamaz. Devam etmek için şifreni yaz ve onayla.
            </p>

            <div class="mt-5">
                <label for="password" class="field-label">Şifre</label>
                <input id="password" name="password" type="password" class="field-input" placeholder="mevcut şifren">
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1.5" />
            </div>

            <div class="mt-6 flex flex-wrap items-baseline justify-between gap-3 border-t border-ink/20 pt-4">
                <button type="button" x-on:click="$dispatch('close')" class="link-ink">vazgeç</button>

                <x-danger-button>Hesabı sil</x-danger-button>
            </div>
        </form>
    </x-modal>
</div>
