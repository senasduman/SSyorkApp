<x-app-layout>
    <div class="page mx-auto max-w-[980px]">
        @php $indexNo = 'MIX-'.str_pad((string) $playlist->id, 3, '0', STR_PAD_LEFT); @endphp

        <div class="flex flex-wrap items-baseline justify-between gap-3 pb-2 pt-5">
            <a href="{{ route('playlists.show', $playlist) }}" class="link-ink">← Listeye dön</a>
            <p class="edition-line tnum">{{ $indexNo }} · düzenleme</p>
        </div>
        <div class="rule-double"></div>

        <div class="mt-6">
            <p class="eyebrow-rust">Mikstape · kart düzenlemesi</p>
            <h1 class="display mt-2 text-[clamp(30px,4.6vw,44px)] leading-none">{{ $playlist->name }}</h1>
            <p class="mt-2 max-w-[54ch] font-serif text-[15px] leading-[1.65] text-ink/70">
                Kartın adını, notunu ve görünürlüğünü değiştir; parçaları aynı sayfada ekleyip çıkarabilirsin.
            </p>
        </div>

        {{-- 01 · Card details --}}
        <form action="{{ route('playlists.update', $playlist) }}" method="POST" enctype="multipart/form-data" class="sheet mt-7">
            @csrf
            @method('PUT')

            <div class="flex flex-wrap items-baseline justify-between gap-3 border-b border-ink/30 px-5 py-2.5">
                <p class="font-mono text-[9px] uppercase tracking-[0.22em] text-ink/55">01 · Kart bilgileri</p>
                <p class="fineprint">{{ $playlist->songs->count() }} parça · {{ $playlist->updated_at->format('d.m.Y') }}</p>
            </div>

            <div class="grid gap-x-10 gap-y-7 px-5 py-6 sm:px-6 lg:grid-cols-[minmax(0,1fr)_220px]">
                <div class="space-y-5">
                    <div>
                        <label for="name" class="field-label">Liste adı <span class="text-rust">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name', $playlist->name) }}" class="field-input" required>
                        @error('name')
                            <p class="mt-1.5 font-mono text-[10px] text-clay">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="description" class="field-label">Kısa not</label>
                        <textarea name="description" id="description" rows="3" class="field-input resize-none"
                                  placeholder="Bu listede ne var?">{{ old('description', $playlist->description) }}</textarea>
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
                                       {{ (string) old('is_public', (int) $playlist->is_public) === '1' ? 'checked' : '' }}>
                                <span>
                                    <span class="block font-serif text-[15px] text-ink">Herkese açık</span>
                                    <span class="fineprint mt-0.5 block">bağlantıyı bilen dinleyebilir</span>
                                </span>
                            </label>

                            <label class="flex cursor-pointer items-start gap-3 border border-ink/25 px-3 py-3 transition-colors hover:border-ink/50 has-[:checked]:border-rust has-[:checked]:bg-rust/[0.05]">
                                <input type="radio" name="is_public" value="0"
                                       class="mt-0.5 h-3.5 w-3.5 border-ink/40 text-rust focus:ring-0 focus:ring-offset-0"
                                       {{ (string) old('is_public', (int) $playlist->is_public) === '0' ? 'checked' : '' }}>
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
                           class="relative mt-3 flex aspect-square w-full cursor-pointer items-center justify-center overflow-hidden border border-dashed border-ink/35 text-center transition-colors hover:border-ink/60">
                        <input type="file" name="cover_image" id="cover_image" class="hidden" accept="image/*" onchange="previewImage(event)">

                        @if ($playlist->cover_image)
                            <img src="{{ asset('storage/' . $playlist->cover_image) }}" alt="{{ $playlist->name }}" id="current_cover"
                                 class="absolute inset-0 h-full w-full object-cover">
                            <span class="absolute inset-x-0 bottom-0 bg-ink/70 px-2 py-1 font-mono text-[9px] uppercase tracking-[0.14em] text-paper">
                                değiştir
                            </span>
                        @else
                            <div class="px-4">
                                <span class="block font-mono text-[10px] uppercase tracking-[0.16em] text-ink/60">Kapak yükle</span>
                                <span class="mt-1 block font-mono text-[9px] uppercase tracking-[0.12em] text-ink/35">jpg · png</span>
                            </div>
                        @endif
                    </label>

                    <p class="fineprint mt-1.5">yüklemezsen ilk parçanın kapağı kullanılır</p>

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
                <p class="fineprint tnum">{{ $playlist->songs->count() }} parça</p>
            </div>

            <div class="px-5 py-5 sm:px-6">
                @if ($playlist->songs->isEmpty())
                    <p class="max-w-[52ch] font-serif text-[15px] leading-relaxed text-ink/60">
                        Liste boş. Aşağıdan bir albüm seç, parçalarını işaretle ve ekle.
                    </p>
                @else
                    <div class="border-t border-ink/30">
                        @foreach ($playlist->songs as $index => $song)
                            <div class="group grid grid-cols-[2rem_minmax(0,1fr)_auto] items-baseline gap-3 border-b border-ink/15 py-2.5 transition-colors hover:bg-ink/[0.035]">
                                <span class="font-mono text-[10px] tabular-nums text-ink/35">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="min-w-0">
                                    <span class="block truncate font-serif text-[15.5px] text-ink">{{ $song->title }}</span>
                                    <span class="mt-0.5 block truncate font-mono text-[9px] uppercase tracking-[0.14em] text-ink/45">
                                        {{ $song->album?->title ?? 'Bilinmeyen albüm' }}
                                        <span class="text-ink/20">·</span>
                                        {{ $song->album?->user->name ?? 'Bilinmeyen sanatçı' }}
                                    </span>
                                </span>

                                <form action="{{ route('playlists.removeSong', [$playlist->id, $song->id]) }}" method="POST"
                                      onsubmit="return confirm('{{ __('Remove this song from the playlist?') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="font-mono text-[9px] uppercase tracking-[0.14em] text-ink/35 transition-colors hover:text-clay"
                                            aria-label="{{ $song->title }} parçasını listeden çıkar">
                                        çıkar
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Add songs --}}
                <form action="{{ route('playlists.addAlbumSongs', $playlist) }}" method="POST" class="mt-7 border-t border-ink/30 pt-4">
                    @csrf

                    <p class="eyebrow">Parça ekle</p>
                    <p class="fineprint mt-1">bir albüm seç, eklemek istediğin parçaları işaretle</p>

                    <div class="mt-4 grid gap-x-8 gap-y-4 lg:grid-cols-[minmax(0,240px)_minmax(0,1fr)]">
                        <div>
                            <label for="album_id_selector" class="field-label">Albüm</label>
                            <select id="album_id_selector" class="field-input">
                                <option value="">Albüm seç…</option>
                                @foreach ($allAlbums as $album)
                                    <option value="{{ $album->id }}">{{ $album->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <p class="field-label">Parçalar</p>
                            <div id="songs_from_album_container" class="hidden">
                                <div id="songs_list_for_playlist"
                                     class="max-h-56 overflow-y-auto border border-ink/25 bg-paper-3/50 px-2 py-1.5"></div>
                            </div>
                            <p id="songs_placeholder" class="border-b border-ink/20 py-2 font-serif text-[14px] text-ink/45">
                                Albüm seçtiğinde parçalar burada listelenir.
                            </p>
                        </div>
                    </div>

                    <div class="mt-5 flex flex-wrap items-baseline justify-between gap-3">
                        <a href="{{ route('playlists.show', $playlist) }}" class="link-ink">listeye dön</a>
                        <button type="submit" id="add_selected_songs_button"
                                class="btn-ink hidden items-center">
                            Seçilenleri ekle
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <div class="mt-8 border-t border-ink/25 pt-3">
            <p class="edition-line">Ssyork · mikstape kartı · {{ $indexNo }}</p>
        </div>
    </div>

    <script>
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

        document.addEventListener('DOMContentLoaded', function () {
            const albumSelector = document.getElementById('album_id_selector');
            const songsContainer = document.getElementById('songs_from_album_container');
            const songsListDiv = document.getElementById('songs_list_for_playlist');
            const songsPlaceholder = document.getElementById('songs_placeholder');
            const addSongsButton = document.getElementById('add_selected_songs_button');

            const albumsData = @json($allAlbums->mapWithKeys(function ($album) {
                return [$album->id => [
                    'title' => $album->title,
                    'songs' => $album->songs->map(function ($song) {
                        return ['id' => $song->id, 'title' => $song->title];
                    })
                ]];
            }));

            albumSelector.addEventListener('change', function () {
                const selectedAlbumId = this.value;
                songsListDiv.innerHTML = '';

                if (selectedAlbumId && albumsData[selectedAlbumId]) {
                    const album = albumsData[selectedAlbumId];

                    if (album.songs.length > 0) {
                        album.songs.forEach(song => {
                            const item = document.createElement('label');
                            item.className = 'flex cursor-pointer items-baseline gap-3 border-b border-ink/10 px-1 py-1.5 transition-colors hover:bg-ink/[0.04]';

                            const checkbox = document.createElement('input');
                            checkbox.type = 'checkbox';
                            checkbox.name = 'song_ids[]';
                            checkbox.value = song.id;
                            checkbox.id = `playlist_song_add_${song.id}`;
                            checkbox.className = 'h-3.5 w-3.5 shrink-0 border-ink/40 text-rust focus:ring-0 focus:ring-offset-0';

                            const title = document.createElement('span');
                            title.textContent = song.title;
                            title.className = 'truncate font-serif text-[14.5px] text-ink';

                            item.appendChild(checkbox);
                            item.appendChild(title);
                            songsListDiv.appendChild(item);
                        });

                        songsContainer.classList.remove('hidden');
                        songsPlaceholder.classList.add('hidden');
                        addSongsButton.classList.remove('hidden');
                        addSongsButton.classList.add('inline-flex');
                    } else {
                        songsContainer.classList.add('hidden');
                        songsPlaceholder.classList.remove('hidden');
                        songsPlaceholder.textContent = 'Bu albümde parça yok.';
                        addSongsButton.classList.add('hidden');
                    }
                } else {
                    songsContainer.classList.add('hidden');
                    songsPlaceholder.classList.remove('hidden');
                    songsPlaceholder.textContent = 'Albüm seçtiğinde parçalar burada listelenir.';
                    addSongsButton.classList.add('hidden');
                }
            });
        });
    </script>
</x-app-layout>
