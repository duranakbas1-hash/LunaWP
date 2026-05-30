<div class="grid gap-6 xl:grid-cols-[1fr_420px]">
    <div class="space-y-6">
        <section class="rounded-2xl border border-white/10 bg-white/[0.035] p-6">
            <h2 class="mb-5 text-lg font-black text-white">Bölüm Bilgileri</h2>

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="text-sm font-bold text-zinc-300">Bölüm No</label>
                    <input name="number"
                           value="{{ old('number', $episode->number) }}"
                           type="number"
                           required
                           class="mt-2 w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-white outline-none focus:border-[#ff6f50]/70">
                    @error('number')
                        <p class="mt-2 text-sm font-bold text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="text-sm font-bold text-zinc-300">Süre / dk</label>
                    <input name="duration"
                           value="{{ old('duration', $episode->duration) }}"
                           type="number"
                           class="mt-2 w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-white outline-none focus:border-[#ff6f50]/70">
                    @error('duration')
                        <p class="mt-2 text-sm font-bold text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="text-sm font-bold text-zinc-300">Bölüm Başlığı</label>
                    <input name="title"
                           value="{{ old('title', $episode->title) }}"
                           class="mt-2 w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-white outline-none focus:border-[#ff6f50]/70">
                    @error('title')
                        <p class="mt-2 text-sm font-bold text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="text-sm font-bold text-zinc-300">Video URL</label>
                    <input name="video_url"
                           value="{{ old('video_url', $episode->video_url) }}"
                           placeholder="https://site.com/video/master.m3u8 veya https://site.com/video.mp4"
                           class="mt-2 w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-white outline-none focus:border-[#ff6f50]/70">
                    @error('video_url')
                        <p class="mt-2 text-sm font-bold text-red-400">{{ $message }}</p>
                    @enderror

                    <p class="mt-2 text-xs font-semibold text-zinc-500">
                        MP4 veya HLS m3u8 linki girebilirsin. Örnek: https://site.com/video/master.m3u8
                    </p>
                </div>

                <div class="md:col-span-2">
                    <label class="text-sm font-bold text-zinc-300">Yayın Tarihi</label>
                    <input name="published_at"
                           value="{{ old('published_at', optional($episode->published_at)->format('Y-m-d\TH:i')) }}"
                           type="datetime-local"
                           class="mt-2 w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-white outline-none focus:border-[#ff6f50]/70">
                    @error('published_at')
                        <p class="mt-2 text-sm font-bold text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="text-sm font-bold text-zinc-300">Açıklama</label>
                    <textarea name="description"
                              rows="7"
                              class="mt-2 w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold leading-7 text-white outline-none focus:border-[#ff6f50]/70">{{ old('description', $episode->description) }}</textarea>
                    @error('description')
                        <p class="mt-2 text-sm font-bold text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-white/10 bg-white/[0.035] p-6">
            <h2 class="mb-5 text-lg font-black text-white">SEO</h2>

            <div class="space-y-5">
                <div>
                    <label class="text-sm font-bold text-zinc-300">SEO Title</label>
                    <input name="seo_title"
                           value="{{ old('seo_title', $episode->seo_title) }}"
                           class="mt-2 w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-white outline-none focus:border-[#ff6f50]/70">
                    @error('seo_title')
                        <p class="mt-2 text-sm font-bold text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="text-sm font-bold text-zinc-300">SEO Description</label>
                    <textarea name="seo_description"
                              rows="4"
                              class="mt-2 w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold leading-7 text-white outline-none focus:border-[#ff6f50]/70">{{ old('seo_description', $episode->seo_description) }}</textarea>
                    @error('seo_description')
                        <p class="mt-2 text-sm font-bold text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>
    </div>

    <aside class="space-y-6">
        <section class="rounded-2xl border border-white/10 bg-white/[0.035] p-6">
            <h2 class="mb-5 text-lg font-black text-white">Bölüm Görseli</h2>

            <input name="thumbnail"
                   type="file"
                   accept="image/*"
                   class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-zinc-300">
            @error('thumbnail')
                <p class="mt-2 text-sm font-bold text-red-400">{{ $message }}</p>
            @enderror

            @if ($episode->thumbnail_path)
                <img src="{{ asset('storage/' . $episode->thumbnail_path) }}"
                     alt=""
                     class="mt-4 aspect-video w-full rounded-xl object-cover">
            @endif
        </section>

        <section class="rounded-2xl border border-white/10 bg-white/[0.035] p-6">
            <button type="submit"
                    class="w-full rounded-xl bg-[#ff6f50] px-5 py-3 text-sm font-black text-white hover:bg-[#ff846b]">
                Kaydet
            </button>
        </section>
    </aside>
</div>