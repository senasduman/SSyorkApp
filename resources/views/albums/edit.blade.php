@php
    $albumTracks = [];
    $trackPositions = [];
    $formatDuration = function (?int $seconds) {
        if (! $seconds) return '—';
        $minutes = intdiv($seconds, 60);
        return sprintf('%d:%02d', $minutes, $seconds % 60);
    };
    foreach ($album->songs as $song) {
        if (! filled($song->path)) {
            continue;
        }
        $trackPositions[$song->id] = count($albumTracks);
        $albumTracks[] = [
            'title' => $song->title,
            'artist' => $album->user->name ?? 'Bilinmeyen sanatçı',
            'cover' => $album->cover_image ? asset('storage/' . $album->cover_image) : '',
            'audioPath' => asset('storage/' . $song->path),
        ];
    }
    $catalogue = 'SSY-'.str_pad((string) $album->id, 3, '0', STR_PAD_LEFT);
@endphp

<x-app-layout>
    <div class="page mx-auto max-w-[980px]">

        <div class="flex flex-wrap items-baseline justify-between gap-3 pb-2 pt-5">
            <a href="{{ route('albums.show', $album) }}" class="link-ink">← Kapağa dön</a>
            <p class="edition-line tnum">{{ $catalogue }} · düzenleme</p>
        </div>
        <div class="rule-double"></div>

        <div class="mt-6 flex flex-wrap items-end justify-between gap-x-8 gap-y-4">
            <div>
                <p class="eyebrow-rust">Katalog kartı · kayıt</p>
                <h1 class="display mt-2 text-[clamp(30px,4.6vw,44px)] leading-none">{{ $album->title }}</h1>
                <p class="mt-2 max-w-[52ch] font-serif text-[15px] leading-[1.65] text-ink/70">
                    Kapağı, notu ve parçaları buradan yönet. Fiyatlar ve lisanslar ayrı bir sayfada,
                    kapağın arkasında durur.
                </p>
            </div>

            <a href="{{ route('albums.store.edit', $album) }}" class="btn-line">Vitrin &amp; lisans</a>
        </div>

        {{-- 01 · Sleeve details --}}
        <form action="{{ route('albums.update', $album) }}" method="POST" enctype="multipart/form-data" class="sheet mt-7">
            @csrf
            @method('PUT')

            <div class="flex flex-wrap items-baseline justify-between gap-3 border-b border-ink/30 px-5 py-2.5">
                <p class="font-mono text-[9px] uppercase tracking-[0.22em] text-ink/55">01 · Kapak bilgileri</p>
                <p class="fineprint">{{ $album->songs->count() }} parça · {{ $album->created_at->format('Y') }}</p>
            </div>

            <div class="grid gap-x-10 gap-y-7 px-5 py-6 sm:px-6 lg:grid-cols-[minmax(0,1fr)_220px]">
                <div class="space-y-5">
                    <div>
                        <label for="title" class="field-label">Kayıt adı <span class="text-rust">*</span></label>
                        <input type="text" name="title" id="title" value="{{ old('title', $album->title) }}" class="field-input" required>
                        @error('title')
                            <p class="mt-1.5 font-mono text-[10px] text-clay">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="description" class="field-label">Kapak notu</label>
                        <textarea name="description" id="description" rows="4" class="field-input resize-none"
                                  placeholder="Kayıt nerede, nasıl yapıldı?">{{ old('description', $album->description) }}</textarea>
                        @error('description')
                            <p class="mt-1.5 font-mono text-[10px] text-clay">{{ $message }}</p>
                        @enderror
                    </div>

                    <dl class="grid grid-cols-2 gap-x-6 gap-y-2 border-t border-ink/20 pt-3 font-serif text-[13.5px] sm:grid-cols-3">
                        <div>
                            <dt class="font-mono text-[9px] uppercase tracking-[0.14em] text-ink/40">Katalog</dt>
                            <dd class="mt-0.5 tnum text-ink/75">{{ $catalogue }}</dd>
                        </div>
                        <div>
                            <dt class="font-mono text-[9px] uppercase tracking-[0.14em] text-ink/40">Sanatçı</dt>
                            <dd class="mt-0.5 truncate text-ink/75">{{ $album->user->name ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="font-mono text-[9px] uppercase tracking-[0.14em] text-ink/40">Görünüm</dt>
                            <dd class="mt-0.5 text-ink/75">{{ $album->is_public ? 'Herkese açık' : 'Özel' }}</dd>
                        </div>
                    </dl>
                </div>

                <div>
                    <p class="field-label">Kapak görseli</p>

                    <label for="cover_image"
                           class="relative mt-3 flex aspect-square w-full cursor-pointer items-center justify-center overflow-hidden border border-dashed border-ink/35 text-center transition-colors hover:border-ink/60">
                        <input type="file" name="cover_image" id="cover_image" class="hidden" accept="image/*" onchange="previewImage(event)">

                        @if ($album->cover_image)
                            <img src="{{ asset('storage/' . $album->cover_image) }}" alt="{{ $album->title }}" id="current_cover"
                                 class="absolute inset-0 h-full w-full object-cover">
                            <span class="absolute inset-x-0 bottom-0 bg-ink/70 px-2 py-1 font-mono text-[9px] uppercase tracking-[0.14em] text-paper">
                                değiştir
                            </span>
                        @else
                            <div class="px-4">
                                <span class="block font-mono text-[10px] uppercase tracking-[0.16em] text-ink/60">Kapak yükle</span>
                                <span class="mt-1 block font-mono text-[9px] uppercase tracking-[0.12em] text-ink/35">jpg · png · kare</span>
                            </div>
                        @endif
                    </label>

                    @error('cover_image')
                        <p class="mt-1.5 font-mono text-[10px] text-clay">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex flex-wrap items-baseline justify-between gap-3 border-t border-ink/25 px-5 py-4 sm:px-6">
                <p class="fineprint">değişiklikler kaydedildiği anda geçerli olur</p>
                <button type="submit" class="btn-ink">Değişiklikleri kaydet</button>
            </div>
        </form>

        {{-- 02 · Tracks --}}
        <section class="sheet mt-6">
            <div class="flex flex-wrap items-baseline justify-between gap-3 border-b border-ink/30 px-5 py-2.5">
                <p class="font-mono text-[9px] uppercase tracking-[0.22em] text-ink/55">02 · Parçalar</p>
                <p class="fineprint tnum">{{ $album->songs->count() }} parça</p>
            </div>

            <div class="px-5 py-5 sm:px-6">
                @if ($album->songs->isEmpty())
                    <p class="max-w-[52ch] font-serif text-[15px] leading-relaxed text-ink/60">
                        Bu kayıtta henüz parça yok. Aşağıdaki formdan ilk parçayı yükle; sıra numarası
                        yüklendiği sırayla verilir.
                    </p>
                @else
                    <div class="border-t border-ink/30">
                        @foreach ($album->songs as $index => $song)
                            <div class="group grid grid-cols-[2rem_minmax(0,1fr)_auto] items-baseline gap-3 border-b border-ink/15 py-2.5 transition-colors hover:bg-ink/[0.035]">
                                <span class="font-mono text-[10px] tabular-nums text-ink/35">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>

                                <span class="min-w-0">
                                    <span class="block truncate font-serif text-[15.5px] text-ink">{{ $song->title }}</span>
                                    <span class="mt-0.5 block truncate font-mono text-[9px] uppercase tracking-[0.14em] text-ink/45">
                                        {{ $formatDuration($song->duration) }}
                                        <span class="text-ink/20">·</span>
                                        @if ($song->path)
                                            {{ strtoupper(pathinfo($song->path, PATHINFO_EXTENSION)) }} dosyası
                                        @else
                                            ses dosyası yok
                                        @endif
                                    </span>
                                </span>

                                <div class="flex items-center justify-end gap-3">
                                    @if ($song->path)
                                        <button type="button" onclick="playEditTrack({{ $trackPositions[$song->id] }})"
                                                class="font-mono text-[9px] uppercase tracking-[0.14em] text-ink/45 transition-colors hover:text-rust"
                                                aria-label="{{ $song->title }} çal">çal</button>
                                    @endif

                                    <form action="{{ route('songs.destroy', $song) }}" method="POST"
                                          onsubmit="return confirm('{{ __('Delete this song?') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="font-mono text-[9px] uppercase tracking-[0.14em] text-ink/35 transition-colors hover:text-clay"
                                                aria-label="{{ $song->title }} sil">sil</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Add a track --}}
                <form action="{{ route('albums.addSong', $album) }}" method="POST" enctype="multipart/form-data" class="mt-7 border-t border-ink/30 pt-4">
                    @csrf

                    <p class="eyebrow">Parça ekle</p>
                    <p class="fineprint mt-1">başlık ve ses dosyası · mp3 veya wav, en fazla 10 mb</p>

                    <div class="mt-4 grid gap-x-8 gap-y-5 sm:grid-cols-2">
                        <div>
                            <label for="song_title" class="field-label">Parça adı <span class="text-rust">*</span></label>
                            <input type="text" name="title" id="song_title" class="field-input" placeholder="örn. Gece yarısı" required>
                            @error('title')
                                <p class="mt-1.5 font-mono text-[10px] text-clay">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <p class="field-label">Ses dosyası <span class="text-rust">*</span></p>
                            <label for="song_file"
                                   class="mt-1 flex cursor-pointer items-baseline justify-between gap-3 border-b border-ink/35 py-2 transition-colors hover:border-ink">
                                <span id="audio-name" class="truncate font-serif text-[14px] text-ink/55">dosya seç…</span>
                                <span class="shrink-0 font-mono text-[9px] uppercase tracking-[0.14em] text-rust">gözat</span>
                                <input type="file" name="file" id="song_file" class="hidden" accept="audio/*" onchange="previewAudio(event)" required>
                            </label>
                            @error('file')
                                <p class="mt-1.5 font-mono text-[10px] text-clay">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-5 flex justify-end">
                        <button type="submit" class="btn-line">Parçayı ekle</button>
                    </div>
                </form>
            </div>
        </section>

        <div class="mt-8 border-t border-ink/25 pt-3">
            <p class="edition-line">Ssyork · katalog kartı · {{ $catalogue }} · {{ $album->title }}</p>
        </div>
    </div>

    @push('scripts')
        <script>
            const editTracks = @json($albumTracks);

            function previewImage(event) {
                const file = event.target.files[0];
                if (!file) return;

                const reader = new FileReader();
                reader.onload = function (e) {
                    const preview = document.getElementById('current_cover');
                    if (preview) {
                        preview.src = e.target.result;
                    } else {
                        const label = document.querySelector('label[for="cover_image"]');
                        const img = document.createElement('img');
                        img.id = 'current_cover';
                        img.src = e.target.result;
                        img.alt = 'Kapak önizleme';
                        img.className = 'absolute inset-0 h-full w-full object-cover';
                        label?.prepend(img);
                    }
                };
                reader.readAsDataURL(file);
            }

            function previewAudio(event) {
                const file = event.target.files[0];
                if (file) document.getElementById('audio-name').textContent = file.name;
            }

            function playEditTrack(index) {
                const track = editTracks[index];
                if (!track) return;
                window.playSong(track.title, track.artist, track.cover, track.audioPath, editTracks);
            }
        </script>
    @endpush
</x-app-layout>
