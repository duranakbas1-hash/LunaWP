@extends('layouts.admin', [
    'title' => 'Anime Düzenle - LunaWatch Admin',
    'pageTitle' => 'Anime Düzenle'
])

@section('content')
    <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <h2 class="text-2xl font-black text-white">{{ $anime->title }}</h2>
            <p class="mt-1 text-sm font-semibold text-zinc-500">{{ $anime->slug }}</p>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('watch.show', ['animeSlug' => $anime->slug, 'episodeNumber' => $anime->episodes->first()?->number ?? 1]) }}"
               class="rounded-xl border border-white/10 px-5 py-3 text-sm font-bold text-zinc-200 hover:bg-white/5">
                İzleme Sayfası
            </a>

            <a href="{{ route('admin.animes.episodes.create', $anime) }}"
               class="rounded-xl bg-[#ff6f50] px-5 py-3 text-sm font-black text-white hover:bg-[#ff846b]">
                Bölüm Ekle
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.animes.update', $anime) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('admin.animes.form')
    </form>

    <section class="mt-8 rounded-2xl border border-white/10 bg-white/[0.035] p-6">
        <h2 class="mb-5 text-lg font-black text-white">Bölümler</h2>

        <div class="space-y-3">
            @forelse ($anime->episodes as $episode)
                <div class="flex flex-col gap-4 rounded-xl border border-white/10 bg-black/20 p-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <p class="font-black text-white">Episode {{ $episode->number }} - {{ $episode->title ?: 'Başlık yok' }}</p>
                        <p class="mt-1 text-sm text-zinc-500">{{ $episode->video_url ? 'Video URL var' : 'Video URL yok' }}</p>
                    </div>

                    <div class="flex gap-2">
                        <a href="{{ route('watch.show', ['animeSlug' => $anime->slug, 'episodeNumber' => $episode->number]) }}"
                           class="rounded-lg border border-white/10 px-3 py-2 text-xs font-bold text-zinc-300 hover:bg-white/5">
                            İzle
                        </a>

                        <a href="{{ route('admin.episodes.edit', $episode) }}"
                           class="rounded-lg bg-[#ff6f50] px-3 py-2 text-xs font-bold text-white">
                            Düzenle
                        </a>

                        <form method="POST" action="{{ route('admin.episodes.destroy', $episode) }}" onsubmit="return confirm('Bölüm silinsin mi?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg border border-red-400/30 px-3 py-2 text-xs font-bold text-red-300 hover:bg-red-400/10">
                                Sil
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-sm font-bold text-zinc-500">Henüz bölüm yok.</p>
            @endforelse
        </div>
    </section>

    <form method="POST" action="{{ route('admin.animes.destroy', $anime) }}" class="mt-8" onsubmit="return confirm('Anime tamamen silinsin mi?')">
        @csrf
        @method('DELETE')

        <button type="submit" class="rounded-xl border border-red-400/30 px-5 py-3 text-sm font-black text-red-300 hover:bg-red-400/10">
            Animeyi Sil
        </button>
    </form>
@endsection