<div id="playerBar" class="fixed inset-x-0 bottom-0 z-50 border-t border-paper/15 bg-ink text-paper">
    <div class="h-[2px] w-full bg-paper/15">
        <div id="progressBar" class="h-[2px] bg-rust transition-[width] duration-150" style="width: 0%"></div>
    </div>

    <div class="mx-auto grid max-w-[1280px] grid-cols-[minmax(0,1fr)_auto] items-center gap-4 px-4 py-2.5 sm:px-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,440px)_minmax(0,1fr)] lg:px-10">

        {{-- Now playing --}}
        <div class="flex min-w-0 items-center gap-3">
            <div class="relative h-10 w-10 shrink-0 border border-paper/25 bg-ink">
                <img src="{{ asset('images/ssyork-mark.png') }}" alt="" class="absolute inset-0 h-full w-full object-contain p-1 opacity-40">
                <img id="coverImage" src="" alt="" class="relative h-full w-full object-cover">
            </div>
            <div class="min-w-0">
                <p id="songTitle" class="truncate font-serif text-[14px] leading-tight text-paper">Nothing playing yet</p>
                <p id="artistName" class="mt-0.5 truncate font-mono text-[9px] uppercase tracking-[0.16em] text-paper/45">Pick a track to start your wave</p>
            </div>
            <button type="button" class="ml-2 hidden h-8 w-8 shrink-0 items-center justify-center text-paper/40 transition-colors hover:text-rust-soft sm:flex" title="Like" aria-label="Like current song">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 0 0 0-7.78Z"/>
                </svg>
            </button>
        </div>

        {{-- Transport + timeline --}}
        <div class="flex flex-col items-center gap-1.5">
            <div class="flex items-center gap-1 sm:gap-3">
                <button type="button" id="shuffleButton" onclick="toggleShuffle()" class="hidden h-7 w-7 items-center justify-center text-paper/35 transition-colors hover:text-paper sm:flex" title="Shuffle" aria-label="Shuffle">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 3h5v5M4 20 21 3M21 16v5h-5M15 15l6 6M4 4l5 5"/>
                    </svg>
                </button>

                <button type="button" onclick="previousSong()" class="flex h-8 w-8 items-center justify-center text-paper/70 transition-colors hover:text-paper" title="Previous" aria-label="Previous">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M6 5h2v14H6V5Zm3.5 7L19 5v14L9.5 12Z"/></svg>
                </button>

                <button type="button" onclick="togglePlay()" id="playButton" class="mx-1 flex h-9 w-9 items-center justify-center bg-paper text-ink transition-colors hover:bg-rust hover:text-paper" title="Play / pause" aria-label="Play or pause">
                    <svg id="playIcon" class="ml-0.5 h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7L8 5Z"/></svg>
                    <svg id="pauseIcon" class="hidden h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M7 5h4v14H7V5Zm6 0h4v14h-4V5Z"/></svg>
                </button>

                <button type="button" onclick="nextSong()" class="flex h-8 w-8 items-center justify-center text-paper/70 transition-colors hover:text-paper" title="Next" aria-label="Next">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M16 5h2v14h-2V5ZM5 5l9.5 7L5 19V5Z"/></svg>
                </button>

                <button type="button" id="repeatButton" onclick="toggleRepeat()" class="hidden h-7 w-7 items-center justify-center text-paper/35 transition-colors hover:text-paper sm:flex" title="Repeat" aria-label="Repeat">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m17 2 4 4-4 4M3 11V9a4 4 0 0 1 4-4h14M7 22l-4-4 4-4M21 13v2a4 4 0 0 1-4 4H3"/>
                    </svg>
                </button>
            </div>

            <div class="hidden w-full items-center gap-2 sm:flex">
                <span id="currentTime" class="w-8 text-right font-mono text-[9px] tabular-nums text-paper/40">0:00</span>
                <div id="progressContainer" class="group relative h-[3px] flex-1 cursor-pointer bg-paper/20">
                    <div id="progressBarCenter" class="pointer-events-none absolute inset-y-0 left-0 bg-paper" style="width: 0%"></div>
                    <div id="progressThumb" class="pointer-events-none absolute top-1/2 h-2 w-2 -translate-x-1/2 -translate-y-1/2 bg-rust opacity-0 transition-opacity group-hover:opacity-100" style="left: 0%"></div>
                </div>
                <span id="totalTime" class="w-8 font-mono text-[9px] tabular-nums text-paper/40">0:00</span>
            </div>
        </div>

        {{-- Volume --}}
        <div class="hidden items-center justify-end gap-2 lg:flex">
            <button type="button" class="flex h-8 w-8 items-center justify-center text-paper/40 transition-colors hover:text-paper" title="Queue" aria-label="Queue">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M4 6h10M4 12h10M4 18h7M20 6v9.5a2.5 2.5 0 1 1-2-2.45V8l2-2Z"/></svg>
            </button>

            <button type="button" onclick="toggleMute()" class="flex h-8 w-8 items-center justify-center text-paper/55 transition-colors hover:text-paper" title="Mute" aria-label="Mute">
                <svg id="volumeIcon" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M3 9v6h4l5 5V4L7 9H3Zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02ZM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77Z"/>
                </svg>
                <svg id="muteIcon" class="hidden h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M16.5 12c0-1.77-1.02-3.29-2.5-4.03v2.21l2.45 2.45c.03-.2.05-.41.05-.63Zm2.5 0c0 .94-.2 1.82-.54 2.64l1.51 1.51C20.63 14.91 21 13.5 21 12c0-4.28-2.99-7.86-7-8.77v2.06c2.89.86 5 3.54 5 6.71ZM4.27 3 3 4.27 7.73 9H3v6h4l5 5v-6.73l4.25 4.25c-.67.52-1.42.93-2.25 1.18v2.06c1.38-.31 2.63-.95 3.69-1.81L19.73 21 21 19.73l-9-9L4.27 3ZM12 4 9.91 6.09 12 8.18V4Z"/>
                </svg>
            </button>
            <div id="volumeContainer" class="group relative h-[3px] w-[80px] cursor-pointer bg-paper/20">
                <div id="volumeBar" class="pointer-events-none absolute inset-y-0 left-0 bg-paper/70 transition-[width] duration-150" style="width: 60%"></div>
                <div id="volumeThumb" class="pointer-events-none absolute top-1/2 h-2 w-2 -translate-x-1/2 -translate-y-1/2 bg-rust opacity-0 transition-opacity group-hover:opacity-100" style="left: 60%"></div>
            </div>
            <span class="ml-1 select-none font-mono text-[8px] uppercase tracking-[0.2em] text-paper/25">Ssyork</span>
        </div>
    </div>

    <audio id="audioPlayer" preload="metadata"></audio>
</div>

<style>
    #progressContainer:hover #progressThumb,
    #volumeContainer:hover #volumeThumb {
        opacity: 1;
    }

    #shuffleButton.is-active,
    #repeatButton.is-active {
        color: #C4552D;
    }
</style>

<script>
    (function () {
        const FALLBACK_COVER = 'data:image/svg+xml;charset=UTF-8,' + encodeURIComponent(
            '<svg xmlns="http://www.w3.org/2000/svg" width="300" height="300" viewBox="0 0 300 300">' +
            '<rect width="300" height="300" fill="#E7DCC6"/>' +
            '<circle cx="150" cy="150" r="108" fill="none" stroke="#171512" stroke-opacity=".35" stroke-width="1"/>' +
            '<circle cx="150" cy="150" r="72" fill="none" stroke="#171512" stroke-opacity=".2" stroke-width="1"/>' +
            '<circle cx="150" cy="150" r="30" fill="none" stroke="#C4552D" stroke-opacity=".5" stroke-width="1"/>' +
            '<text x="150" y="158" text-anchor="middle" font-family="monospace" font-size="15" fill="#171512" fill-opacity=".5">SSY</text>' +
            '</svg>'
        );

        class AudioPlayerManager {
            constructor() {
                this.audio = document.getElementById('audioPlayer');
                this.playIcon = document.getElementById('playIcon');
                this.pauseIcon = document.getElementById('pauseIcon');
                this.volumeIcon = document.getElementById('volumeIcon');
                this.muteIcon = document.getElementById('muteIcon');
                this.progressBar = document.getElementById('progressBarCenter');
                this.progressLine = document.getElementById('progressBar');
                this.progressContainer = document.getElementById('progressContainer');
                this.progressThumb = document.getElementById('progressThumb');
                this.volumeBar = document.getElementById('volumeBar');
                this.volumeThumb = document.getElementById('volumeThumb');
                this.volumeContainer = document.getElementById('volumeContainer');
                this.currentTimeDisplay = document.getElementById('currentTime');
                this.totalTimeDisplay = document.getElementById('totalTime');
                this.coverImage = document.getElementById('coverImage');

                this.currentPlaylist = [];
                this.currentIndex = 0;
                this.isPlaying = false;
                this.isDragging = false;
                this.shuffle = false;
                this.repeat = false;

                this.init();
            }

            init() {
                this.loadPlayerState();

                this.audio.addEventListener('loadedmetadata', () => this.updateDuration());
                this.audio.addEventListener('timeupdate', () => {
                    if (!this.isDragging) this.updateProgress();
                });
                this.audio.addEventListener('ended', () => {
                    if (!this.repeat) this.nextSong();
                });
                this.audio.addEventListener('play', () => this.handlePlayState());
                this.audio.addEventListener('pause', () => this.handlePauseState());

                this.progressContainer.addEventListener('mousedown', (e) => this.startDragging(e));
                this.progressContainer.addEventListener('mousemove', (e) => this.onDrag(e));
                this.progressContainer.addEventListener('mouseup', (e) => this.stopDragging(e));
                this.progressContainer.addEventListener('mouseleave', (e) => this.stopDragging(e));
                this.progressContainer.addEventListener('click', (e) => this.seekTo(e));

                this.volumeContainer.addEventListener('mousedown', (e) => this.setVolume(e));
                this.volumeContainer.addEventListener('drag', (e) => this.setVolume(e));

                this.coverImage.addEventListener('error', () => {
                    this.coverImage.src = FALLBACK_COVER;
                });

                setInterval(() => this.savePlayerState(), 1500);
                window.addEventListener('beforeunload', () => this.savePlayerState());
            }

            startDragging(e) {
                this.isDragging = true;
                this.updateProgressFromMouse(e);
            }

            onDrag(e) {
                if (this.isDragging) this.updateProgressFromMouse(e);
            }

            stopDragging(e) {
                if (this.isDragging) {
                    this.isDragging = false;
                    this.seekTo(e);
                }
            }

            updateProgressFromMouse(e) {
                if (!this.audio.duration) return;
                const rect = this.progressContainer.getBoundingClientRect();
                const percent = Math.max(0, Math.min(1, (e.clientX - rect.left) / rect.width));
                this.setProgressUI(percent);
                this.currentTimeDisplay.textContent = this.formatTime(percent * this.audio.duration);
            }

            setProgressUI(percent) {
                const value = (percent * 100) + '%';
                this.progressBar.style.width = value;
                this.progressLine.style.width = value;
                this.progressThumb.style.left = value;
            }

            playSong(title, artist, cover, audioPath, playlist = null) {
                if (playlist) {
                    this.currentPlaylist = playlist;
                    this.currentIndex = Math.max(0, playlist.findIndex(song => song.audioPath === audioPath));
                }

                document.getElementById('songTitle').textContent = title;
                document.getElementById('artistName').textContent = artist;
                this.coverImage.src = cover || FALLBACK_COVER;
                this.audio.src = audioPath;

                this.setProgressUI(0);
                this.currentTimeDisplay.textContent = '0:00';
                this.totalTimeDisplay.textContent = '0:00';

                const playback = this.audio.play();
                if (playback && playback.catch) playback.catch(() => {});
                document.getElementById('playerBar').classList.remove('hidden');
            }

            togglePlay() {
                if (!this.audio.src) return;
                if (this.audio.paused) {
                    this.audio.play().catch(() => {});
                } else {
                    this.audio.pause();
                }
            }

            handlePlayState() {
                this.isPlaying = true;
                this.playIcon.classList.add('hidden');
                this.pauseIcon.classList.remove('hidden');
            }

            handlePauseState() {
                this.isPlaying = false;
                this.playIcon.classList.remove('hidden');
                this.pauseIcon.classList.add('hidden');
            }

            playCurrentIndex() {
                const song = this.currentPlaylist[this.currentIndex];
                if (!song) return;
                this.playSong(song.title, song.artist, song.cover, song.audioPath);
            }

            previousSong() {
                if (!this.currentPlaylist.length) return;
                this.currentIndex = (this.currentIndex - 1 + this.currentPlaylist.length) % this.currentPlaylist.length;
                this.playCurrentIndex();
            }

            nextSong() {
                if (!this.currentPlaylist.length) return;
                if (this.shuffle && this.currentPlaylist.length > 1) {
                    let next;
                    do { next = Math.floor(Math.random() * this.currentPlaylist.length); }
                    while (next === this.currentIndex);
                    this.currentIndex = next;
                } else {
                    this.currentIndex = (this.currentIndex + 1) % this.currentPlaylist.length;
                }
                this.playCurrentIndex();
            }

            updateProgress() {
                if (this.audio.duration && !this.isDragging) {
                    this.setProgressUI(this.audio.currentTime / this.audio.duration);
                    this.currentTimeDisplay.textContent = this.formatTime(this.audio.currentTime);
                }
            }

            updateDuration() {
                if (this.audio.duration) {
                    this.totalTimeDisplay.textContent = this.formatTime(this.audio.duration);
                }
            }

            seekTo(e) {
                if (!this.audio.duration) return;
                const rect = this.progressContainer.getBoundingClientRect();
                const percent = Math.max(0, Math.min(1, (e.clientX - rect.left) / rect.width));
                const newTime = percent * this.audio.duration;
                if (Number.isNaN(newTime) || newTime < 0 || newTime > this.audio.duration) return;
                this.audio.currentTime = newTime;
                this.updateProgress();
            }

            toggleMute() {
                this.audio.muted = !this.audio.muted;
                this.volumeIcon.classList.toggle('hidden', this.audio.muted);
                this.muteIcon.classList.toggle('hidden', !this.audio.muted);
            }

            setVolume(e) {
                const rect = this.volumeContainer.getBoundingClientRect();
                const percent = Math.max(0, Math.min(1, (e.clientX - rect.left) / rect.width));
                this.audio.volume = percent;
                this.audio.muted = false;
                this.volumeBar.style.width = (percent * 100) + '%';
                this.volumeThumb.style.left = (percent * 100) + '%';
                this.volumeIcon.classList.remove('hidden');
                this.muteIcon.classList.add('hidden');
            }

            toggleShuffle() {
                this.shuffle = !this.shuffle;
                document.getElementById('shuffleButton')?.classList.toggle('is-active', this.shuffle);
            }

            toggleRepeat() {
                this.repeat = !this.repeat;
                this.audio.loop = this.repeat;
                document.getElementById('repeatButton')?.classList.toggle('is-active', this.repeat);
            }

            formatTime(seconds) {
                if (Number.isNaN(seconds) || seconds < 0) return '0:00';
                const mins = Math.floor(seconds / 60);
                const secs = Math.floor(seconds % 60);
                if (mins >= 60) {
                    const hours = Math.floor(mins / 60);
                    return `${hours}:${String(mins % 60).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
                }
                return `${mins}:${String(secs).padStart(2, '0')}`;
            }

            savePlayerState() {
                if (!this.audio.src) return;
                localStorage.setItem('audioPlayerState', JSON.stringify({
                    src: this.audio.src,
                    currentTime: this.audio.currentTime,
                    volume: this.audio.volume,
                    muted: this.audio.muted,
                    title: document.getElementById('songTitle').textContent,
                    artist: document.getElementById('artistName').textContent,
                    cover: this.coverImage.getAttribute('src'),
                    isVisible: !document.getElementById('playerBar').classList.contains('hidden')
                }));
            }

            loadPlayerState() {
                let state;
                try { state = JSON.parse(localStorage.getItem('audioPlayerState')); } catch (e) { state = null; }
                if (!state || !state.isVisible || !state.src) return;

                document.getElementById('playerBar').classList.remove('hidden');
                document.getElementById('songTitle').textContent = state.title || '';
                document.getElementById('artistName').textContent = state.artist || '';
                this.coverImage.src = state.cover || FALLBACK_COVER;
                this.audio.src = state.src;
                this.audio.volume = state.volume ?? 0.6;
                this.audio.muted = state.muted || false;
                this.volumeBar.style.width = (this.audio.volume * 100) + '%';
                this.volumeThumb.style.left = (this.audio.volume * 100) + '%';

                if (state.muted) {
                    this.volumeIcon.classList.add('hidden');
                    this.muteIcon.classList.remove('hidden');
                }

                this.audio.addEventListener('loadedmetadata', () => {
                    if (state.currentTime && state.currentTime < this.audio.duration) {
                        this.audio.currentTime = state.currentTime;
                    }
                }, { once: true });
            }
        }

        const audioPlayer = new AudioPlayerManager();

        window.togglePlay = () => audioPlayer.togglePlay();
        window.previousSong = () => audioPlayer.previousSong();
        window.nextSong = () => audioPlayer.nextSong();
        window.toggleMute = () => audioPlayer.toggleMute();
        window.toggleShuffle = () => audioPlayer.toggleShuffle();
        window.toggleRepeat = () => audioPlayer.toggleRepeat();
        window.playSong = (title, artist, cover, audioPath, playlist = null) => audioPlayer.playSong(title, artist, cover, audioPath, playlist);
    })();
</script>
