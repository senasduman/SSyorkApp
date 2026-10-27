<x-app-layout>
    <div class="page mx-auto max-w-[980px]">

        <div class="flex flex-wrap items-baseline justify-between gap-3 pb-2 pt-5">
            <a href="{{ route('playlists.index') }}" class="link-ink">← Kütüphane</a>
            <p class="edition-line tnum">Form 03 · yeni liste</p>
        </div>
        <div class="rule-double"></div>

        <div class="mt-6">
            <p class="eyebrow-rust">Mikstape · boş kart</p>
            <h1 class="display mt-2 text-[clamp(32px,4.8vw,46px)] leading-none">Yeni liste</h1>
            <p class="mt-2 max-w-[52ch] font-serif text-[15px] leading-[1.65] text-ink/70">
                Bir listeye isim ver, kime açık olduğunu seç. Parçaları listeyi oluşturduktan sonra
                albümlerden tek tek ekleyeceksin.
            </p>
        </div>

        <form action="{{ route('playlists.store') }}" method="POST" enctype="multipart/form-data" class="sheet mt-7">
            @csrf

            <div class="flex flex-wrap items-baseline justify-between gap-3 border-b border-ink/30 px-5 py-2.5">
                <p class="font-mono text-[9px] uppercase tracking-[0.22em] text-ink/55">01 · Kart bilgileri</p>
                <p class="fineprint">zorunlu alanlar * ile işaretli</p>
            </div>

            <div class="grid gap-x-10 gap-y-7 px-5 py-6 sm:px-6 lg:grid-cols-[minmax(0,1fr)_220px]">
                <div class="space-y-5">
                    <div>
                        <label for="name" class="field-label">Liste adı <span class="text-rust">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" class="field-input"
                               placeholder="örn. Gece yolu" required autofocus>
                        @error('name')
                            <p class="mt-1.5 font-mono text-[10px] text-clay">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="description" class="field-label">Kısa not</label>
                        <textarea name="description" id="description" rows="3" class="field-input resize-none"
                                  placeholder="Bu listede ne var? Kime ait bir akşam?">{{ old('description') }}</textarea>
                        <p class="fineprint mt-1">kartın arkasına basılır · isteğe bağlı</p>
                        @error('description')
                            <p class="mt-1.5 font-mono text-[10px] text-clay">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <p class="field-label">Kimler görebilir</p>
                        <div class="mt-2 grid gap-2 sm:grid-cols-2">
                            <label class="flex cursor-pointer items-start gap-3 border border-ink/25 px-3 py-3 transition-colors hover:border-ink/50 has-[:checked]:border-rust has-[:checked]:bg-rust/[0.05]">
                                <input type="radio" name="is_public" value="1"
                                       class="mt-0.5 h-3.5 w-3.5 border-ink/40 text-rust focus:ring-0 focus:ring-offset-0"
                                       {{ old('is_public') === '1' ? 'checked' : '' }}>
                                <span>
                                    <span class="block font-serif text-[15px] text-ink">Herkese açık</span>
                                    <span class="fineprint mt-0.5 block">bağlantıyı bilen dinleyebilir</span>
                                </span>
                            </label>

                            <label class="flex cursor-pointer items-start gap-3 border border-ink/25 px-3 py-3 transition-colors hover:border-ink/50 has-[:checked]:border-rust has-[:checked]:bg-rust/[0.05]">
                                <input type="radio" name="is_public" value="0"
                                       class="mt-0.5 h-3.5 w-3.5 border-ink/40 text-rust focus:ring-0 focus:ring-offset-0"
                                       {{ old('is_public', '0') === '0' ? 'checked' : '' }}>
                                <span>
                                    <span class="block font-serif text-[15px] text-ink">Yalnızca ben</span>
                                    <span class="fineprint mt-0.5 block">özel liste · kimse göremez</span>
                                </span>
                            </label>
                        </div>
                        @error('is_public')
                            <p class="mt-1.5 font-mono text-[10px] text-clay">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <p class="field-label">Kapak</p>

                    <label for="cover_image"
                           class="relative mt-3 flex aspect-square w-full cursor-pointer items-center justify-center overflow-hidden border border-dashed border-ink/35 text-center transition-colors hover:border-ink/60 hover:bg-ink/[0.03]">
                        <input type="file" name="cover_image" id="cover_image" class="hidden" accept="image/*" onchange="previewImage(event)">

                        <div id="upload-placeholder" class="px-4">
                            <span class="block font-mono text-[10px] uppercase tracking-[0.16em] text-ink/60">Kapak yükle</span>
                            <span class="mt-1 block font-mono text-[9px] uppercase tracking-[0.12em] text-ink/35">jpg · png · isteğe bağlı</span>
                        </div>

                        <img id="image_preview" src="" alt="Kapak önizleme" class="absolute inset-0 hidden h-full w-full object-cover">
                    </label>

                    <p class="fineprint mt-1.5">yüklemezsen ilk parçanın kapağı kullanılır</p>

                    @error('cover_image')
                        <p class="mt-1.5 font-mono text-[10px] text-clay">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex flex-wrap items-baseline justify-between gap-3 border-t border-ink/25 px-5 py-4 sm:px-6">
                <p class="fineprint">kart oluşturulduktan sonra parça ekleyebilirsin</p>
                <div class="flex flex-wrap items-baseline gap-4">
                    <a href="{{ route('playlists.index') }}" class="link-ink">vazgeç</a>
                    <button type="submit" class="btn-ink">Listeyi oluştur</button>
                </div>
            </div>
        </form>

        <div class="mt-8 border-t border-ink/25 pt-3">
            <p class="edition-line">Ssyork · mikstape formu · liste numarası oluşturunca verilir</p>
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
