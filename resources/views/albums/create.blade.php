<x-app-layout>
    <div class="page mx-auto max-w-[980px]">

        <div class="flex flex-wrap items-baseline justify-between gap-3 pb-2 pt-5">
            <a href="{{ route('albums.index') }}" class="link-ink">← Katalog</a>
            <p class="edition-line tnum">Form 01 · yeni kayıt</p>
        </div>
        <div class="rule-double"></div>

        <div class="mt-6">
            <p class="eyebrow-rust">Uzun çalar · boş kapak</p>
            <h1 class="display mt-2 text-[clamp(32px,4.8vw,46px)] leading-none">Yeni kayıt</h1>
            <p class="mt-2 max-w-[52ch] font-serif text-[15px] leading-[1.65] text-ink/70">
                Kayda bir ad, bir kapak ve kısa bir not ver. Parçaları kayıt oluşturulduktan sonra
                yükleyeceksin; katalog numarası otomatik atanır.
            </p>
        </div>

        <form action="{{ route('albums.store') }}" method="POST" enctype="multipart/form-data" class="sheet mt-7">
            @csrf

            <div class="flex flex-wrap items-baseline justify-between gap-3 border-b border-ink/30 px-5 py-2.5">
                <p class="font-mono text-[9px] uppercase tracking-[0.22em] text-ink/55">01 · Kapak bilgileri</p>
                <p class="fineprint">zorunlu alanlar * ile işaretli</p>
            </div>

            <div class="grid gap-x-10 gap-y-7 px-5 py-6 sm:px-6 lg:grid-cols-[minmax(0,1fr)_220px]">
                <div class="space-y-5">
                    <div>
                        <label for="title" class="field-label">Kayıt adı <span class="text-rust">*</span></label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}" class="field-input"
                               placeholder="örn. Sunday Slow" required autofocus>
                        @error('title')
                            <p class="mt-1.5 font-mono text-[10px] text-clay">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="description" class="field-label">Kapak notu</label>
                        <textarea name="description" id="description" rows="4" class="field-input resize-none"
                                  placeholder="Kayıt nerede, nasıl yapıldı? Kapağın arkasında yazan not.">{{ old('description') }}</textarea>
                        <p class="fineprint mt-1">kapak notasında görünür · isteğe bağlı</p>
                        @error('description')
                            <p class="mt-1.5 font-mono text-[10px] text-clay">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="border-t border-ink/20 pt-4">
                        <p class="eyebrow">Kayıt sonrası</p>
                        <ul class="mt-2 space-y-1.5 font-serif text-[14px] leading-snug text-ink/70">
                            <li class="flex gap-3"><span class="text-rust">§</span> Katalog numarası (SSY-0xx) ve parça listesi açılır.</li>
                            <li class="flex gap-3"><span class="text-rust">§</span> Vitrinde dijital, plak ve lisans ilanı verebilirsin.</li>
                        </ul>
                    </div>
                </div>

                <div>
                    <p class="field-label">Kapak görseli</p>

                    <label for="cover_image"
                           class="relative mt-3 flex aspect-square w-full cursor-pointer items-center justify-center overflow-hidden border border-dashed border-ink/35 text-center transition-colors hover:border-ink/60 hover:bg-ink/[0.03]">
                        <input type="file" name="cover_image" id="cover_image" class="hidden" accept="image/*" onchange="previewImage(event)">

                        <div id="upload-placeholder" class="px-4">
                            <span class="block font-mono text-[10px] uppercase tracking-[0.16em] text-ink/60">Kapak yükle</span>
                            <span class="mt-1 block font-mono text-[9px] uppercase tracking-[0.12em] text-ink/35">jpg · png · kare</span>
                        </div>

                        <img id="image_preview" src="" alt="Kapak önizleme"
                             class="absolute inset-0 hidden h-full w-full object-cover">
                    </label>

                    <p class="fineprint mt-1.5">yüklemezsen düz karton kapak basılır</p>

                    @error('cover_image')
                        <p class="mt-1.5 font-mono text-[10px] text-clay">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex flex-wrap items-baseline justify-between gap-3 border-t border-ink/25 px-5 py-4 sm:px-6">
                <p class="fineprint">kayıt oluşturulunca parça ekleme sayfasına geçersin</p>
                <div class="flex flex-wrap items-baseline gap-4">
                    <a href="{{ route('albums.index') }}" class="link-ink">vazgeç</a>
                    <button type="submit" class="btn-ink">Kaydı oluştur</button>
                </div>
            </div>
        </form>

        <div class="mt-8 border-t border-ink/25 pt-3">
            <p class="edition-line">Ssyork · katalog formu · {{ now()->format('Y') }}</p>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const file = event.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (e) {
                const preview = document.getElementById('image_preview');
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                document.getElementById('upload-placeholder')?.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    </script>
</x-app-layout>
