@extends('layouts.app', [
    'title' => $anime['seo_title'],
    'description' => $anime['seo_description'],
    'canonical' => $anime['canonical_url'],
    'ogImage' => $anime['og_image'],
])

@section('content')
    <div class="mx-auto grid max-w-[1720px] gap-7 px-5 py-8 sm:px-8 lg:grid-cols-[1fr_500px] lg:px-12">
        <section>
            <div class="lw-video-gradient relative aspect-video overflow-hidden rounded-md border border-white/5 bg-[#171a22]">
                @if ($anime['video_url'])
                    <video id="videoPlayer"
                           class="h-full w-full bg-black object-contain"
                           controls
                           playsinline
                           preload="metadata"
                           crossorigin="anonymous"
                           data-video-url="{{ $anime['video_url'] }}"
                           data-episode-id="{{ $anime['episode_id'] }}"
                           data-start-second="{{ $anime['start_second'] }}"
                           data-progress-url="{{ route('watch-progress.store') }}"
                           data-authenticated="{{ auth()->check() ? '1' : '0' }}">
                    </video>

                    <div id="videoErrorBox" class="pointer-events-none absolute inset-x-5 bottom-5 hidden rounded-xl border border-red-400/30 bg-red-950/80 px-4 py-3 text-sm font-bold text-red-200 backdrop-blur">
                        Video oynatılamadı.
                    </div>
                @else
                    <div id="videoPlayerMock"
                         class="absolute inset-0 grid place-items-center"
                         data-episode-id="{{ $anime['episode_id'] }}"
                         data-start-second="{{ $anime['start_second'] }}"
                         data-progress-url="{{ route('watch-progress.store') }}"
                         data-authenticated="{{ auth()->check() ? '1' : '0' }}">
                        @if (! empty($anime['thumbnail_path']))
                            <img src="{{ asset('storage/' . $anime['thumbnail_path']) }}"
                                 alt="{{ $anime['title'] }}"
                                 class="absolute inset-0 h-full w-full object-cover">
                            <div class="absolute inset-0 bg-black/55"></div>
                        @elseif (! empty($anime['banner_path']))
                            <img src="{{ asset('storage/' . $anime['banner_path']) }}"
                                 alt="{{ $anime['title'] }}"
                                 class="absolute inset-0 h-full w-full object-cover">
                            <div class="absolute inset-0 bg-black/55"></div>
                        @elseif (! empty($anime['poster_path']))
                            <img src="{{ asset('storage/' . $anime['poster_path']) }}"
                                 alt="{{ $anime['title'] }}"
                                 class="absolute inset-0 h-full w-full object-cover">
                            <div class="absolute inset-0 bg-black/55"></div>
                        @endif

                        <div class="relative z-10 text-center">
                            <div class="mx-auto grid h-20 w-20 place-items-center rounded-full bg-black/45 text-2xl font-black text-white backdrop-blur">
                                ▶
                            </div>
                            <p class="mt-5 text-sm font-bold uppercase tracking-[0.35em] text-white/60">
                                Video Player
                            </p>
                            <p class="mt-3 text-sm text-zinc-400">
                                Admin panelden bu bölüme MP4 veya HLS m3u8 video URL ekleyebilirsin.
                            </p>
                        </div>
                    </div>

                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black via-black/70 to-transparent px-5 pb-5 pt-24">
                        <div class="h-[3px] rounded-full bg-white/20">
                            <div class="h-full rounded-full bg-[#ff3f4f]" style="width: {{ min(100, max(0, (int) (($anime['start_second'] / 1419) * 100))) }}%"></div>
                        </div>

                        <div class="mt-5 flex items-center justify-between gap-4 text-white">
                            <div class="flex items-center gap-5">
                                <button class="text-lg">⏮</button>
                                <button class="text-2xl">⏸</button>
                                <button class="text-lg">⏭</button>
                                <span class="text-sm font-medium text-zinc-300">
                                    {{ gmdate('i:s', $anime['start_second']) }} / 23:39
                                </span>
                            </div>

                            <div class="flex items-center gap-4 text-lg">
                                <button>▭</button>
                                <button>⚙</button>
                                <button>⛶</button>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <div id="roomStatusBox" class="mt-4 hidden rounded-xl border border-[#ff6f50]/20 bg-[#ff6f50]/10 px-4 py-3">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-black text-[#ffb09f]">
                            Watch Party aktif
                        </p>
                        <p id="roomStatusText" class="mt-1 text-sm font-semibold text-zinc-300">
                            Oda kodu hazırlanıyor.
                        </p>
                    </div>

                    <button id="leaveRoomButton"
                            type="button"
                            class="rounded-md border border-white/10 px-4 py-2 text-sm font-bold text-zinc-200 transition hover:bg-white/5">
                        Odadan Ayrıl
                    </button>
                </div>
            </div>

            @auth
                @if ($anime['start_second'] > 0)
                    <div class="mt-4 rounded-xl border border-[#ff6f50]/20 bg-[#ff6f50]/10 px-4 py-3 text-sm font-semibold text-[#ffb09f]">
                        Kanka bu bölüme {{ gmdate('i:s', $anime['start_second']) }} civarında kalmışsın.
                    </div>
                @endif
            @else
                <div class="mt-4 rounded-xl border border-white/10 bg-white/[0.035] px-4 py-3 text-sm font-semibold text-zinc-400">
                    Kaldığın yerden devam et özelliği için giriş yapman gerekiyor.
                </div>
            @endauth

            <div class="mt-5 border-b border-white/10 pb-5">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-black text-white">
                            {{ $anime['title'] }}
                        </h1>

                        <p class="mt-1 text-base font-semibold text-zinc-400">
                            Episode {{ $anime['episode'] }}
                            @if (! empty($anime['episode_title']))
                                · {{ $anime['episode_title'] }}
                            @endif
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <button id="watchPartyOpen"
                                type="button"
                                class="inline-flex items-center gap-2 rounded-md border border-[#ff6f50]/50 bg-[#ff6f50]/10 px-4 py-2 text-sm font-bold text-[#ffb09f] transition hover:bg-[#ff6f50] hover:text-white">
                            <span>👥</span>
                            Watch Party
                        </button>

                        <button type="button" class="rounded-md border border-white/10 px-4 py-2 text-sm font-semibold text-zinc-300 transition hover:bg-white/5">
                            share
                        </button>

                        <button type="button" class="rounded-md border border-white/10 px-4 py-2 text-sm font-semibold text-zinc-300 transition hover:bg-white/5">
                            report
                        </button>
                    </div>
                </div>
            </div>

            <div class="mt-6 grid gap-5 sm:grid-cols-[180px_1fr]">
                <div class="relative aspect-[3/4] overflow-hidden rounded-md bg-[#171a22] sm:aspect-video">
                    @if (! empty($anime['poster_path']))
                        <img src="{{ asset('storage/' . $anime['poster_path']) }}"
                             alt="{{ $anime['title'] }}"
                             class="absolute inset-0 h-full w-full object-cover">
                    @elseif (! empty($anime['banner_path']))
                        <img src="{{ asset('storage/' . $anime['banner_path']) }}"
                             alt="{{ $anime['title'] }}"
                             class="absolute inset-0 h-full w-full object-cover">
                    @else
                        <div class="absolute inset-0 bg-gradient-to-br from-[#ff6f50]/45 via-[#252b44] to-[#0d0f14]"></div>
                    @endif
                </div>

                <div>
                    <p class="text-sm font-semibold text-zinc-500">Studios</p>
                    <p class="mt-2 text-sm font-bold text-zinc-200">{{ $anime['studio'] }}</p>

                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="rounded-full bg-white/5 px-3 py-1 text-xs font-bold text-zinc-300">
                            {{ $anime['format'] }}
                        </span>
                        <span class="rounded-full bg-white/5 px-3 py-1 text-xs font-bold text-zinc-300">
                            {{ $anime['season'] }}
                        </span>
                    </div>

                    <p class="mt-5 max-w-3xl text-sm leading-7 text-zinc-400">
                        {{ $anime['description'] }}
                    </p>
                </div>
            </div>
        </section>

        <aside class="lg:sticky lg:top-24 lg:h-[calc(100vh-7rem)] lg:overflow-y-auto">
            <div class="mb-5 flex items-center justify-between gap-4">
                <div class="flex items-center gap-2">
                    <h2 class="text-xl font-black tracking-wide text-zinc-100">
                        Next Episode
                    </h2>
                    <span class="text-2xl text-zinc-500">›</span>
                </div>

                <select id="episodeSelect" class="rounded-md border border-white/10 bg-white/5 px-4 py-2 text-sm font-semibold text-zinc-200 outline-none">
                    @foreach ($episodes as $episode)
                        <option value="{{ route('watch.show', ['animeSlug' => $anime['slug'], 'episodeNumber' => $episode['number']]) }}" @selected($episode['number'] === $anime['episode'])>
                            Episode {{ $episode['number'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="space-y-4">
                @foreach ($episodes as $episode)
                    <a href="{{ route('watch.show', ['animeSlug' => $anime['slug'], 'episodeNumber' => $episode['number']]) }}"
                       class="grid grid-cols-[150px_1fr] gap-4 rounded-md border p-2 transition
                       {{ $episode['number'] === $anime['episode']
                            ? 'border-[#ff6f50] bg-[#ff6f50]/5'
                            : 'border-white/5 bg-white/[0.035] hover:border-white/15 hover:bg-white/[0.055]' }}">
                        <div class="relative aspect-video overflow-hidden rounded bg-[#171a22]">
                            @if (! empty($episode['thumbnail_path']))
                                <img src="{{ asset('storage/' . $episode['thumbnail_path']) }}"
                                     alt="{{ $episode['title'] }}"
                                     class="absolute inset-0 h-full w-full object-cover">
                            @elseif (! empty($anime['banner_path']))
                                <img src="{{ asset('storage/' . $anime['banner_path']) }}"
                                     alt="{{ $anime['title'] }}"
                                     class="absolute inset-0 h-full w-full object-cover">
                            @elseif (! empty($anime['poster_path']))
                                <img src="{{ asset('storage/' . $anime['poster_path']) }}"
                                     alt="{{ $anime['title'] }}"
                                     class="absolute inset-0 h-full w-full object-cover">
                            @else
                                <div class="absolute inset-0 bg-gradient-to-br from-[#ff6f50]/45 via-[#252b44] to-[#0d0f14]"></div>
                            @endif

                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>

                            <span class="absolute bottom-2 left-2 text-sm font-black text-white">
                                Episode {{ $episode['number'] }}
                            </span>
                        </div>

                        <div class="min-w-0 py-2">
                            <h3 class="truncate text-sm font-black text-zinc-100">
                                {{ $episode['title'] }}
                            </h3>
                            <p class="mt-3 line-clamp-2 text-xs italic leading-5 text-zinc-400">
                                {{ $episode['description'] }}
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        </aside>
    </div>

    <div id="watchPartyModal"
         class="fixed inset-0 z-[80] hidden bg-black/70 p-5 backdrop-blur-sm"
         data-episode-id="{{ $anime['episode_id'] }}"
         data-create-url="{{ route('watch-rooms.store') }}"
         data-join-url="{{ route('watch-rooms.join') }}"
         data-leave-url="{{ route('watch-rooms.leave') }}"
         data-sync-url="{{ route('watch-rooms.sync') }}"
         data-status-url="{{ route('watch-rooms.status') }}"
         data-authenticated="{{ auth()->check() ? '1' : '0' }}">
        <div class="mx-auto mt-24 max-w-lg rounded-2xl border border-white/10 bg-[#151821] p-6 shadow-2xl">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-black text-white">
                        Watch Party
                    </h2>
                    <p class="mt-2 text-sm leading-6 text-zinc-400">
                        Bu bölüm için oda oluştur. En fazla 4 kişi aynı kodla izleyebilir.
                    </p>
                </div>

                <button id="watchPartyClose" type="button" class="rounded-full p-2 text-zinc-400 transition hover:bg-white/5 hover:text-white">
                    ✕
                </button>
            </div>

            @auth
                <div class="mt-6 rounded-xl border border-[#ff6f50]/20 bg-[#ff6f50]/10 p-4">
                    <p class="text-xs font-bold uppercase tracking-[0.25em] text-[#ffb09f]">
                        Oda Kodu
                    </p>

                    <div class="mt-3 flex items-center justify-between gap-3">
                        <code id="roomCode" class="text-3xl font-black tracking-widest text-white">
                            LW-0000
                        </code>

                        <button id="createRoomButton" type="button" class="rounded-md bg-[#ff6f50] px-4 py-2 text-sm font-bold text-white transition hover:bg-[#ff846b]">
                            Oluştur
                        </button>
                    </div>
                </div>

                <div class="mt-5">
                    <label for="joinCode" class="text-sm font-bold text-zinc-300">
                        Koda katıl
                    </label>

                    <div class="mt-2 flex gap-3">
                        <input id="joinCode"
                               type="text"
                               placeholder="LW-8K4Q"
                               class="min-w-0 flex-1 rounded-md border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold uppercase text-white outline-none placeholder:text-zinc-600 focus:border-[#ff6f50]/70">

                        <button id="joinRoomButton" type="button" class="rounded-md border border-white/10 px-5 py-3 text-sm font-bold text-zinc-200 transition hover:bg-white/5">
                            Katıl
                        </button>
                    </div>
                </div>

                <div id="watchPartyMessage" class="mt-5 hidden rounded-xl border border-white/10 bg-white/[0.035] p-4 text-sm font-semibold text-zinc-300"></div>
            @else
                <div class="mt-6 rounded-xl border border-[#ff6f50]/20 bg-[#ff6f50]/10 p-4">
                    <p class="text-sm font-bold text-[#ffb09f]">
                        Watch party oluşturmak için giriş yapmalısın.
                    </p>

                    <a href="{{ route('login') }}" class="mt-4 inline-flex rounded-md bg-[#ff6f50] px-4 py-2 text-sm font-bold text-white">
                        Giriş Yap
                    </a>
                </div>
            @endauth

            <div class="mt-5 rounded-xl bg-white/[0.035] p-4">
                <p class="text-sm font-bold text-zinc-200">
                    Oda Kuralları
                </p>
                <p class="mt-2 text-sm leading-6 text-zinc-400">
                    Oda sahibi ayrılınca oda otomatik silinir. Oda en fazla 4 kişilik olur. MP4 ve HLS videolarda play, pause ve süre senkronlanır.
                </p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            const episodeSelect = document.getElementById('episodeSelect');
            const modal = document.getElementById('watchPartyModal');
            const openButton = document.getElementById('watchPartyOpen');
            const closeButton = document.getElementById('watchPartyClose');
            const createRoomButton = document.getElementById('createRoomButton');
            const joinRoomButton = document.getElementById('joinRoomButton');
            const leaveRoomButton = document.getElementById('leaveRoomButton');
            const roomCode = document.getElementById('roomCode');
            const joinCode = document.getElementById('joinCode');
            const messageBox = document.getElementById('watchPartyMessage');
            const roomStatusBox = document.getElementById('roomStatusBox');
            const roomStatusText = document.getElementById('roomStatusText');
            const video = document.getElementById('videoPlayer');
            const videoErrorBox = document.getElementById('videoErrorBox');

            let activeRoomCode = null;
            let activeRoomIsHost = false;
            let roomPollTimer = null;
            let hostSyncTimer = null;
            let lastHostSyncAt = 0;
            let remoteApplying = false;
            let lunaHlsInstance = null;

            episodeSelect?.addEventListener('change', function () {
                window.location.href = this.value;
            });

            function showVideoError(message) {
                if (!videoErrorBox) {
                    return;
                }

                videoErrorBox.textContent = message;
                videoErrorBox.classList.remove('hidden');
            }

            function hideVideoError() {
                if (!videoErrorBox) {
                    return;
                }

                videoErrorBox.classList.add('hidden');
            }

            function isHlsUrl(url) {
                if (!url) {
                    return false;
                }

                const lowerUrl = String(url).toLowerCase();
                const cleanUrl = lowerUrl.split('?')[0];

                return cleanUrl.endsWith('.m3u8') || lowerUrl.includes('.m3u8');
            }

            function initVideoSource() {
                if (!video) {
                    return;
                }

                const sourceUrl = video.dataset.videoUrl;

                if (!sourceUrl) {
                    showVideoError('Video URL boş.');
                    return;
                }

                hideVideoError();

                if (!isHlsUrl(sourceUrl)) {
                    video.src = sourceUrl;
                    video.load();
                    return;
                }

                if (video.canPlayType('application/vnd.apple.mpegurl')) {
                    video.src = sourceUrl;
                    video.load();
                    return;
                }

                if (window.Hls && window.Hls.isSupported()) {
                    lunaHlsInstance = new window.Hls({
                        enableWorker: true,
                        lowLatencyMode: false,
                        backBufferLength: 90,
                    });

                    lunaHlsInstance.loadSource(sourceUrl);
                    lunaHlsInstance.attachMedia(video);

                    lunaHlsInstance.on(window.Hls.Events.MANIFEST_PARSED, function () {
                        hideVideoError();
                    });

                    lunaHlsInstance.on(window.Hls.Events.ERROR, function (event, data) {
                        if (!data.fatal) {
                            return;
                        }

                        if (data.type === window.Hls.ErrorTypes.NETWORK_ERROR) {
                            showVideoError('HLS ağına ulaşılamadı. Link, CORS veya segment yollarını kontrol et.');
                            lunaHlsInstance.startLoad();
                            return;
                        }

                        if (data.type === window.Hls.ErrorTypes.MEDIA_ERROR) {
                            showVideoError('HLS medya hatası oluştu. Oynatıcı kurtarmayı deniyor.');
                            lunaHlsInstance.recoverMediaError();
                            return;
                        }

                        showVideoError('Bu HLS videosu oynatılamadı.');
                        lunaHlsInstance.destroy();
                        lunaHlsInstance = null;
                    });

                    return;
                }

                showVideoError('Bu tarayıcı HLS oynatmayı desteklemiyor.');
            }

            function initVideoSourceWhenReady() {
                if (!video) {
                    return;
                }

                if (!isHlsUrl(video.dataset.videoUrl)) {
                    initVideoSource();
                    return;
                }

                if (window.Hls || video.canPlayType('application/vnd.apple.mpegurl')) {
                    initVideoSource();
                    return;
                }

                window.addEventListener('lunawatch:hls-ready', initVideoSource, { once: true });

                setTimeout(function () {
                    if (!window.Hls && !video.canPlayType('application/vnd.apple.mpegurl')) {
                        showVideoError('HLS modülü yüklenemedi. npm install hls.js ve npm run dev komutlarını tekrar çalıştır.');
                    }
                }, 2500);
            }

            function showMessage(message, isError = false) {
                if (!messageBox) {
                    return;
                }

                messageBox.textContent = message;
                messageBox.classList.remove('hidden');

                if (isError) {
                    messageBox.classList.add('border-red-400/30', 'text-red-300');
                    messageBox.classList.remove('border-white/10', 'text-zinc-300');
                } else {
                    messageBox.classList.remove('border-red-400/30', 'text-red-300');
                    messageBox.classList.add('border-white/10', 'text-zinc-300');
                }
            }

            function updateRoomStatus(room) {
                if (!roomStatusBox || !roomStatusText) {
                    return;
                }

                roomStatusBox.classList.remove('hidden');

                const ownerText = room.is_host ? 'Oda sahibi sensin.' : 'Odaya katıldın.';
                const playText = room.is_playing ? 'Oynatılıyor' : 'Duraklatıldı';

                roomStatusText.textContent = `${ownerText} Kod: ${room.code} · ${room.users_count}/${room.max_users} kişi · ${playText} · ${formatTime(room.current_second)}`;
            }

            function setActiveRoom(room) {
                activeRoomCode = room.code;
                activeRoomIsHost = room.is_host;

                if (roomCode) {
                    roomCode.textContent = room.code;
                }

                updateRoomStatus(room);
                modal?.classList.add('hidden');

                startRoomSync();
            }

            function clearRoomTimers() {
                if (roomPollTimer) {
                    clearInterval(roomPollTimer);
                    roomPollTimer = null;
                }

                if (hostSyncTimer) {
                    clearInterval(hostSyncTimer);
                    hostSyncTimer = null;
                }
            }

            function stopActiveRoom(message = 'Oda kapandı.') {
                activeRoomCode = null;
                activeRoomIsHost = false;
                clearRoomTimers();

                if (roomStatusBox) {
                    roomStatusBox.classList.add('hidden');
                }

                if (roomStatusText) {
                    roomStatusText.textContent = '';
                }

                if (message) {
                    console.info(message);
                }
            }

            function formatTime(seconds) {
                const safeSeconds = Math.max(0, Number(seconds || 0));
                const minutes = Math.floor(safeSeconds / 60).toString().padStart(2, '0');
                const remainingSeconds = Math.floor(safeSeconds % 60).toString().padStart(2, '0');

                return `${minutes}:${remainingSeconds}`;
            }

            async function postJson(url, payload) {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify(payload),
                });

                const data = await response.json();

                if (!response.ok || data.ok === false) {
                    throw new Error(data.message || 'İşlem başarısız.');
                }

                return data;
            }

            function getVideoSecond() {
                if (!video) {
                    return 0;
                }

                return Math.max(0, Math.floor(video.currentTime || 0));
            }

            function getVideoPlaying() {
                if (!video) {
                    return false;
                }

                return !video.paused && !video.ended;
            }

            async function sendRoomSync(force = false) {
                if (!activeRoomCode || !activeRoomIsHost || !modal?.dataset.syncUrl) {
                    return;
                }

                const now = Date.now();

                if (!force && now - lastHostSyncAt < 2500) {
                    return;
                }

                lastHostSyncAt = now;

                try {
                    const data = await postJson(modal.dataset.syncUrl, {
                        code: activeRoomCode,
                        current_second: getVideoSecond(),
                        is_playing: getVideoPlaying(),
                    });

                    if (data.room) {
                        updateRoomStatus(data.room);
                    }
                } catch (error) {
                    stopActiveRoom(error.message);
                }
            }

            async function pollRoomStatus() {
                if (!activeRoomCode || !modal?.dataset.statusUrl) {
                    return;
                }

                try {
                    const data = await postJson(modal.dataset.statusUrl, {
                        code: activeRoomCode,
                    });

                    if (data.room_deleted) {
                        stopActiveRoom(data.message || 'Oda kapandı.');
                        return;
                    }

                    if (data.room) {
                        updateRoomStatus(data.room);

                        if (!activeRoomIsHost) {
                            applyRemoteRoomState(data.room);
                        }
                    }
                } catch (error) {
                    stopActiveRoom(error.message);
                }
            }

            function applyRemoteRoomState(room) {
                if (!video || activeRoomIsHost) {
                    return;
                }

                const targetSecond = Number(room.current_second || 0);
                const diff = Math.abs(video.currentTime - targetSecond);

                remoteApplying = true;

                if (diff > 2) {
                    video.currentTime = targetSecond;
                }

                if (room.is_playing && video.paused) {
                    video.play().catch(() => {});
                }

                if (!room.is_playing && !video.paused) {
                    video.pause();
                }

                setTimeout(() => {
                    remoteApplying = false;
                }, 500);
            }

            function startRoomSync() {
                clearRoomTimers();

                pollRoomStatus();

                roomPollTimer = setInterval(() => {
                    pollRoomStatus();
                }, 2000);

                if (activeRoomIsHost) {
                    sendRoomSync(true);

                    hostSyncTimer = setInterval(() => {
                        sendRoomSync(false);
                    }, 3000);
                }
            }

            openButton?.addEventListener('click', () => {
                modal.classList.remove('hidden');
            });

            closeButton?.addEventListener('click', () => {
                modal.classList.add('hidden');
            });

            modal?.addEventListener('click', (event) => {
                if (event.target === modal) {
                    modal.classList.add('hidden');
                }
            });

            createRoomButton?.addEventListener('click', async () => {
                try {
                    createRoomButton.disabled = true;
                    createRoomButton.textContent = 'Oluşturuluyor...';

                    const data = await postJson(modal.dataset.createUrl, {
                        episode_id: Number(modal.dataset.episodeId),
                    });

                    showMessage(data.message || 'Oda oluşturuldu.');
                    setActiveRoom(data.room);
                } catch (error) {
                    showMessage(error.message, true);
                } finally {
                    createRoomButton.disabled = false;
                    createRoomButton.textContent = 'Oluştur';
                }
            });

            joinRoomButton?.addEventListener('click', async () => {
                try {
                    const code = joinCode.value.trim().toUpperCase();

                    if (!code) {
                        showMessage('Önce oda kodunu yazmalısın.', true);
                        return;
                    }

                    joinRoomButton.disabled = true;
                    joinRoomButton.textContent = 'Katılıyor...';

                    const data = await postJson(modal.dataset.joinUrl, {
                        code,
                        episode_id: Number(modal.dataset.episodeId),
                    });

                    showMessage(data.message || 'Odaya katıldın.');
                    setActiveRoom(data.room);
                } catch (error) {
                    showMessage(error.message, true);
                } finally {
                    joinRoomButton.disabled = false;
                    joinRoomButton.textContent = 'Katıl';
                }
            });

            leaveRoomButton?.addEventListener('click', async () => {
                if (!activeRoomCode) {
                    return;
                }

                const confirmText = activeRoomIsHost
                    ? 'Oda sahibi sensin. Ayrılırsan oda tamamen silinir. Emin misin?'
                    : 'Odadan ayrılmak istiyor musun?';

                if (!confirm(confirmText)) {
                    return;
                }

                try {
                    await postJson(modal.dataset.leaveUrl, {
                        code: activeRoomCode,
                    });

                    stopActiveRoom(null);
                } catch (error) {
                    alert(error.message);
                }
            });

            window.addEventListener('beforeunload', () => {
                if (lunaHlsInstance) {
                    lunaHlsInstance.destroy();
                    lunaHlsInstance = null;
                }

                if (!activeRoomCode || !modal?.dataset.leaveUrl || !csrfToken) {
                    return;
                }

                const payload = JSON.stringify({
                    _token: csrfToken,
                    code: activeRoomCode,
                });

                navigator.sendBeacon?.(
                    modal.dataset.leaveUrl,
                    new Blob([payload], {
                        type: 'application/json',
                    })
                );
            });

            if (video) {
                initVideoSourceWhenReady();

                const authenticated = video.dataset.authenticated === '1';
                const progressUrl = video.dataset.progressUrl;
                const episodeId = Number(video.dataset.episodeId);
                const startSecond = Number(video.dataset.startSecond || 0);

                let lastSavedAt = 0;

                video.addEventListener('loadedmetadata', () => {
                    hideVideoError();

                    if (startSecond > 0 && startSecond < video.duration - 5) {
                        video.currentTime = startSecond;
                    }
                });

                video.addEventListener('error', () => {
                    showVideoError('Video yüklenemedi. URL direkt MP4/m3u8 olmalı; embed, izleme sayfası veya korumalı link çalışmaz.');
                });

                async function saveProgress(force = false) {
                    if (!authenticated || !progressUrl || !episodeId || !csrfToken || !video.duration) {
                        return;
                    }

                    const now = Date.now();

                    if (!force && now - lastSavedAt < 10000) {
                        return;
                    }

                    lastSavedAt = now;

                    try {
                        await fetch(progressUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                            },
                            body: JSON.stringify({
                                episode_id: episodeId,
                                watched_seconds: Math.floor(video.currentTime),
                                duration_seconds: Math.floor(video.duration),
                            }),
                        });
                    } catch (error) {
                        console.warn('Progress kayıt edilemedi.', error);
                    }
                }

                video.addEventListener('play', () => {
                    if (!remoteApplying) {
                        sendRoomSync(true);
                    }
                });

                video.addEventListener('pause', () => {
                    if (!remoteApplying) {
                        sendRoomSync(true);
                    }

                    saveProgress(true);
                });

                video.addEventListener('seeked', () => {
                    if (!remoteApplying) {
                        sendRoomSync(true);
                    }
                });

                video.addEventListener('timeupdate', () => {
                    saveProgress(false);

                    if (!remoteApplying) {
                        sendRoomSync(false);
                    }
                });

                video.addEventListener('ended', () => {
                    saveProgress(true);
                    sendRoomSync(true);
                });

                window.addEventListener('beforeunload', () => {
                    saveProgress(true);
                });
            }
        });
    </script>
@endsection