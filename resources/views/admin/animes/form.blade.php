<div class="grid gap-6 xl:grid-cols-[1fr_420px]">
    <div class="space-y-6">
        <section class="rounded-2xl border border-white/10 bg-white/[0.035] p-6">
            <div class="mb-5 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="text-lg font-black text-white">Temel Bilgiler</h2>
                    <p class="mt-1 text-sm font-semibold text-zinc-500">
                        AniList verisi çekilir ama görseller çekilmez. Poster ve banner manuel upload edilir.
                    </p>
                </div>

                <button type="button"
                        id="anilistFetchButton"
                        data-fetch-url="{{ route('admin.anilist.fetch') }}"
                        class="rounded-xl border border-[#ff6f50]/40 bg-[#ff6f50]/10 px-4 py-3 text-sm font-black text-[#ffb09f] transition hover:bg-[#ff6f50] hover:text-white">
                    AniList'ten Çek
                </button>
            </div>

            <div id="anilistFetchMessage" class="mb-5 hidden rounded-xl border border-white/10 bg-black/20 px-4 py-3 text-sm font-bold text-zinc-300"></div>

            <div class="grid gap-5 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label class="text-sm font-bold text-zinc-300">Başlık</label>
                    <input name="title" value="{{ old('title', $anime->title) }}" required class="mt-2 w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-white outline-none focus:border-[#ff6f50]/70">
                    @error('title') <p class="mt-2 text-sm font-bold text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="text-sm font-bold text-zinc-300">Slug</label>
                    <input name="slug" value="{{ old('slug', $anime->slug) }}" placeholder="boş kalırsa otomatik" class="mt-2 w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-white outline-none focus:border-[#ff6f50]/70">
                    @error('slug') <p class="mt-2 text-sm font-bold text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="text-sm font-bold text-zinc-300">AniList ID</label>
                    <input id="anilistIdInput" name="anilist_id" value="{{ old('anilist_id', $anime->anilist_id) }}" type="number" class="mt-2 w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-white outline-none focus:border-[#ff6f50]/70">
                    @error('anilist_id') <p class="mt-2 text-sm font-bold text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="text-sm font-bold text-zinc-300">Format</label>
                    <select name="format" required class="mt-2 w-full rounded-xl border border-white/10 bg-[#171a22] px-4 py-3 text-sm font-semibold text-white outline-none focus:border-[#ff6f50]/70">
                        @foreach (['TV', 'OVA', 'ONA', 'SPECIAL'] as $format)
                            <option value="{{ $format }}" @selected(old('format', $anime->format ?: 'TV') === $format)>{{ $format }}</option>
                        @endforeach
                    </select>
                    @error('format') <p class="mt-2 text-sm font-bold text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="text-sm font-bold text-zinc-300">Durum</label>
                    <select name="status" required class="mt-2 w-full rounded-xl border border-white/10 bg-[#171a22] px-4 py-3 text-sm font-semibold text-white outline-none focus:border-[#ff6f50]/70">
                        @foreach (['ongoing' => 'Devam Ediyor', 'completed' => 'Tamamlandı', 'upcoming' => 'Yakında'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $anime->status ?: 'ongoing') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status') <p class="mt-2 text-sm font-bold text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="text-sm font-bold text-zinc-300">Sezon</label>
                    <input name="season" value="{{ old('season', $anime->season) }}" placeholder="Summer" class="mt-2 w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-white outline-none focus:border-[#ff6f50]/70">
                    @error('season') <p class="mt-2 text-sm font-bold text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="text-sm font-bold text-zinc-300">Yıl</label>
                    <input name="year" value="{{ old('year', $anime->year) }}" type="number" class="mt-2 w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-white outline-none focus:border-[#ff6f50]/70">
                    @error('year') <p class="mt-2 text-sm font-bold text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="text-sm font-bold text-zinc-300">Toplam Bölüm</label>
                    <input name="total_episodes" value="{{ old('total_episodes', $anime->total_episodes) }}" type="number" class="mt-2 w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-white outline-none focus:border-[#ff6f50]/70">
                    @error('total_episodes') <p class="mt-2 text-sm font-bold text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="text-sm font-bold text-zinc-300">Süre / dk</label>
                    <input name="duration" value="{{ old('duration', $anime->duration) }}" type="number" class="mt-2 w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-white outline-none focus:border-[#ff6f50]/70">
                    @error('duration') <p class="mt-2 text-sm font-bold text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="text-sm font-bold text-zinc-300">Stüdyo</label>
                    <input name="studio" value="{{ old('studio', $anime->studio) }}" class="mt-2 w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-white outline-none focus:border-[#ff6f50]/70">
                    @error('studio') <p class="mt-2 text-sm font-bold text-red-400">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="text-sm font-bold text-zinc-300">Açıklama</label>
                    <textarea name="description" rows="7" class="mt-2 w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold leading-7 text-white outline-none focus:border-[#ff6f50]/70">{{ old('description', $anime->description) }}</textarea>
                    @error('description') <p class="mt-2 text-sm font-bold text-red-400">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-white/10 bg-white/[0.035] p-6">
            <h2 class="mb-5 text-lg font-black text-white">SEO</h2>

            <div class="space-y-5">
                <div>
                    <label class="text-sm font-bold text-zinc-300">SEO Title</label>
                    <input name="seo_title" value="{{ old('seo_title', $anime->seo_title) }}" class="mt-2 w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-white outline-none focus:border-[#ff6f50]/70">
                    @error('seo_title') <p class="mt-2 text-sm font-bold text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="text-sm font-bold text-zinc-300">SEO Description</label>
                    <textarea name="seo_description" rows="4" class="mt-2 w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold leading-7 text-white outline-none focus:border-[#ff6f50]/70">{{ old('seo_description', $anime->seo_description) }}</textarea>
                    @error('seo_description') <p class="mt-2 text-sm font-bold text-red-400">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>
    </div>

    <aside class="space-y-6">
        <section class="rounded-2xl border border-white/10 bg-white/[0.035] p-6">
            <h2 class="mb-5 text-lg font-black text-white">Görseller</h2>

            <div class="space-y-5">
                <div>
                    <label class="text-sm font-bold text-zinc-300">Poster</label>
                    <input name="poster" type="file" accept="image/*" class="mt-2 w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-zinc-300">
                    @error('poster') <p class="mt-2 text-sm font-bold text-red-400">{{ $message }}</p> @enderror

                    @if ($anime->poster_path)
                        <img src="{{ asset('storage/' . $anime->poster_path) }}" alt="" class="mt-4 aspect-[3/4] w-40 rounded-xl object-cover">
                    @endif
                </div>

                <div>
                    <label class="text-sm font-bold text-zinc-300">Banner</label>
                    <input name="banner" type="file" accept="image/*" class="mt-2 w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-zinc-300">
                    @error('banner') <p class="mt-2 text-sm font-bold text-red-400">{{ $message }}</p> @enderror

                    @if ($anime->banner_path)
                        <img src="{{ asset('storage/' . $anime->banner_path) }}" alt="" class="mt-4 aspect-video w-full rounded-xl object-cover">
                    @endif
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-white/10 bg-white/[0.035] p-6">
            <button type="submit" class="w-full rounded-xl bg-[#ff6f50] px-5 py-3 text-sm font-black text-white hover:bg-[#ff846b]">
                Kaydet
            </button>
        </section>
    </aside>
</div>

<script>
    const anilistFetchButton = document.getElementById('anilistFetchButton');
    const anilistIdInput = document.getElementById('anilistIdInput');
    const anilistFetchMessage = document.getElementById('anilistFetchMessage');
    const csrfTokenForAniList = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    function setAniListMessage(message, isError = false) {
        if (!anilistFetchMessage) {
            return;
        }

        anilistFetchMessage.textContent = message;
        anilistFetchMessage.classList.remove('hidden');

        if (isError) {
            anilistFetchMessage.classList.add('border-red-400/30', 'text-red-300');
            anilistFetchMessage.classList.remove('border-white/10', 'text-zinc-300');
        } else {
            anilistFetchMessage.classList.remove('border-red-400/30', 'text-red-300');
            anilistFetchMessage.classList.add('border-white/10', 'text-zinc-300');
        }
    }

    function fillAnimeField(name, value) {
        if (value === null || value === undefined) {
            return;
        }

        const field = document.querySelector(`[name="${name}"]`);

        if (!field) {
            return;
        }

        field.value = value;
        field.dispatchEvent(new Event('change'));
    }

    anilistFetchButton?.addEventListener('click', async () => {
        const anilistId = anilistIdInput?.value?.trim();

        if (!anilistId) {
            setAniListMessage('Önce AniList ID yazmalısın kanka.', true);
            return;
        }

        try {
            anilistFetchButton.disabled = true;
            anilistFetchButton.textContent = 'Çekiliyor...';

            const response = await fetch(anilistFetchButton.dataset.fetchUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfTokenForAniList,
                },
                body: JSON.stringify({
                    anilist_id: Number(anilistId),
                }),
            });

            const data = await response.json();

            if (!response.ok || data.ok === false) {
                throw new Error(data.message || 'AniList verisi çekilemedi.');
            }

            const anime = data.anime;

            fillAnimeField('anilist_id', anime.anilist_id);
            fillAnimeField('title', anime.title);
            fillAnimeField('description', anime.description);
            fillAnimeField('format', anime.format);
            fillAnimeField('status', anime.status);
            fillAnimeField('season', anime.season);
            fillAnimeField('year', anime.year);
            fillAnimeField('total_episodes', anime.total_episodes);
            fillAnimeField('duration', anime.duration);
            fillAnimeField('studio', anime.studio);
            fillAnimeField('seo_title', anime.seo_title);
            fillAnimeField('seo_description', anime.seo_description);

            setAniListMessage(data.message || 'AniList verisi çekildi. Görseller alınmadı.');
        } catch (error) {
            setAniListMessage(error.message, true);
        } finally {
            anilistFetchButton.disabled = false;
            anilistFetchButton.textContent = "AniList'ten Çek";
        }
    });
</script>