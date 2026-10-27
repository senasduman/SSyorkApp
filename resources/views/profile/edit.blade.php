<x-app-layout>
    <div class="page mx-auto max-w-[980px]">

        <div class="flex flex-wrap items-baseline justify-between gap-3 pb-2 pt-5">
            <a href="{{ route('profile.show') }}" class="link-ink">← Profil dosyası</a>
            <p class="edition-line tnum">Form 02 · güncelleme</p>
        </div>
        <div class="rule-double"></div>

        <div class="mt-6 flex flex-wrap items-end justify-between gap-x-8 gap-y-3">
            <div>
                <p class="eyebrow-rust">Hesap · üyelik dosyası</p>
                <h1 class="display mt-2 text-[clamp(32px,4.8vw,46px)] leading-none">Ayarlar</h1>
                <p class="mt-2 max-w-[52ch] font-serif text-[15px] leading-[1.65] text-ink/70">
                    Buradaki bilgiler profilinde ve makbuzlarında görünür. Adını ve notunu değiştirmek
                    dinleyicilerin seni bulma biçimini değiştirir.
                </p>
            </div>

            @if (session('status') === 'profile-updated')
                <span class="stamp stamp-red">Güncellendi</span>
            @endif
        </div>

        {{-- 01 · Identity --}}
        <section class="sheet mt-7">
            <div class="flex flex-wrap items-baseline justify-between gap-3 border-b border-ink/30 px-5 py-2.5">
                <p class="font-mono text-[9px] uppercase tracking-[0.22em] text-ink/55">01 · Kimlik</p>
                <p class="fineprint">zorunlu alanlar * ile işaretli</p>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="px-5 py-6 sm:px-6">
                @csrf
                @method('PATCH')

                <div class="grid gap-x-10 gap-y-7 lg:grid-cols-[minmax(0,1fr)_210px]">

                    <div class="space-y-5">
                        <div>
                            <label for="name" class="field-label">Ad soyad <span class="text-rust">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                                   class="field-input" placeholder="Adın ve soyadın" required>
                            @error('name')
                                <p class="mt-1.5 font-mono text-[10px] text-clay">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="field-label">E-posta <span class="text-rust">*</span></label>
                            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                                   class="field-input" placeholder="ad@ornek.com" required>
                            <p class="fineprint mt-1">makbuzlar ve lisans sertifikaları bu adrese gider</p>
                            @error('email')
                                <p class="mt-1.5 font-mono text-[10px] text-clay">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="bio" class="field-label">Kısa not</label>
                            <textarea name="bio" id="bio" rows="4" class="field-input resize-none"
                                      placeholder="Kendini birkaç cümleyle anlat.">{{ old('bio', $user->bio) }}</textarea>
                            <p class="fineprint mt-1">profilinde adının altında görünür · en fazla 1000 karakter</p>
                            @error('bio')
                                <p class="mt-1.5 font-mono text-[10px] text-clay">{{ $message }}</p>
                            @enderror
                        </div>

                        <label class="flex cursor-pointer items-start gap-3 border-t border-ink/20 pt-4">
                            <input type="checkbox" name="is_artist" id="is_artist" value="1"
                                   class="mt-1 h-3.5 w-3.5 border-ink/40 text-rust focus:ring-0 focus:ring-offset-0"
                                   {{ old('is_artist', $user->is_artist) ? 'checked' : '' }}>
                            <span>
                                <span class="block font-serif text-[15px] text-ink">Sanatçı hesabı</span>
                                <span class="fineprint mt-0.5 block">
                                    kayıt yükleme, vitrin ve lisans ilanları açılır · dinleyici olarak devam edebilirsin
                                </span>
                            </span>
                        </label>
                        @error('is_artist')
                            <p class="font-mono text-[10px] text-clay">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- ID photo --}}
                    <div>
                        <p class="field-label">Fotoğraf</p>

                        <div class="mt-3 w-[210px]">
                            @if ($user->profile_photo)
                                <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="{{ $user->name }}" id="current_photo"
                                     class="aspect-[4/5] w-full border border-ink/30 object-cover grayscale-[12%]">
                            @else
                                <span id="photo-placeholder"
                                      class="flex aspect-[4/5] w-full items-center justify-center border border-ink/30 bg-paper-2 font-mono text-[52px] uppercase text-ink/40">
                                    {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                                </span>
                            @endif

                            <label for="profile_photo"
                                   class="mt-2 flex cursor-pointer items-baseline justify-between gap-2 border border-dashed border-ink/30 px-2.5 py-2 transition-colors hover:border-ink/60 hover:bg-ink/[0.03]">
                                <span class="font-mono text-[9px] uppercase tracking-[0.16em] text-ink/60">Fotoğraf yükle</span>
                                <span class="font-mono text-[9px] text-ink/35">jpg · png</span>
                                <input type="file" name="profile_photo" id="profile_photo" class="hidden" accept="image/*" onchange="previewProfilePhoto(event)">
                            </label>
                            <p class="fineprint mt-1">kare değilse kırpılır · en fazla 2 mb</p>
                        </div>

                        @error('profile_photo')
                            <p class="mt-1.5 font-mono text-[10px] text-clay">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-7 flex flex-wrap items-center justify-between gap-3 border-t border-ink/25 pt-4">
                    <p class="fineprint">değişiklikler kaydedildiği anda geçerli olur</p>
                    <button type="submit" class="btn-ink">Değişiklikleri kaydet</button>
                </div>
            </form>
        </section>

        {{-- 02 · Security --}}
        <section class="sheet mt-6">
            <div class="flex flex-wrap items-baseline justify-between gap-3 border-b border-ink/30 px-5 py-2.5">
                <p class="font-mono text-[9px] uppercase tracking-[0.22em] text-ink/55">02 · Güvenlik</p>
                <p class="fineprint">yalnızca şifreni değiştirmek için</p>
            </div>

            <div class="px-5 py-5 sm:px-6">
                @include('profile.partials.update-password-form')
            </div>
        </section>

        {{-- 03 · Close the file --}}
        <section class="mt-6 border border-clay/40 bg-clay/[0.035]">
            <div class="flex flex-wrap items-baseline justify-between gap-3 border-b border-clay/30 px-5 py-2.5">
                <p class="font-mono text-[9px] uppercase tracking-[0.22em] text-clay">03 · Dosyayı kapat</p>
                <p class="fineprint">geri alınamaz</p>
            </div>

            <div class="px-5 py-5 sm:px-6">
                @include('profile.partials.delete-user-form')
            </div>
        </section>

        <div class="mt-8 border-t border-ink/25 pt-3">
            <p class="edition-line">Ssyork · üyelik formu · demo kurulum · veriler yerel PostgreSQL'de tutulur</p>
        </div>
    </div>

    <script>
        function previewProfilePhoto(event) {
            const file = event.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (e) {
                let photo = document.getElementById('current_photo');
                if (!photo) {
                    photo = document.createElement('img');
                    photo.id = 'current_photo';
                    photo.className = 'aspect-[4/5] w-full border border-ink/30 object-cover grayscale-[12%]';
                    photo.alt = 'Fotoğraf önizleme';
                    document.getElementById('photo-placeholder')?.replaceWith(photo);
                }
                photo.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    </script>
</x-app-layout>
