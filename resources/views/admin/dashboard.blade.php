@extends('layouts.admin', [
    'title' => 'Admin Dashboard - LunaWatch',
    'pageTitle' => 'Dashboard'
])

@section('content')
    <div class="grid gap-5 md:grid-cols-3">
        <div class="rounded-2xl border border-white/10 bg-white/[0.035] p-6">
            <p class="text-sm font-bold text-zinc-400">Anime</p>
            <p class="mt-3 text-4xl font-black text-white">{{ $animeCount }}</p>
        </div>

        <div class="rounded-2xl border border-white/10 bg-white/[0.035] p-6">
            <p class="text-sm font-bold text-zinc-400">Bölüm</p>
            <p class="mt-3 text-4xl font-black text-white">{{ $episodeCount }}</p>
        </div>

        <div class="rounded-2xl border border-white/10 bg-white/[0.035] p-6">
            <p class="text-sm font-bold text-zinc-400">Aktif Oda</p>
            <p class="mt-3 text-4xl font-black text-white">{{ $activeRoomCount }}</p>
        </div>
    </div>

    <div class="mt-8 grid gap-6 xl:grid-cols-2">
        <section class="rounded-2xl border border-white/10 bg-white/[0.035] p-6">
            <div class="mb-5 flex items-center justify-between gap-4">
                <h2 class="text-lg font-black text-white">Son Animeler</h2>
                <a href="{{ route('admin.animes.create') }}" class="rounded-lg bg-[#ff6f50] px-4 py-2 text-sm font-bold text-white">
                    Anime Ekle
                </a>
            </div>

            <div class="space-y-3">
                @forelse ($latestAnimes as $anime)
                    <a href="{{ route('admin.animes.edit', $anime) }}" class="block rounded-xl border border-white/10 bg-black/20 p-4 hover:bg-white/5">
                        <p class="font-black text-white">{{ $anime->title }}</p>
                        <p class="mt-1 text-sm text-zinc-500">{{ $anime->format }} · {{ $anime->status }}</p>
                    </a>
                @empty
                    <p class="text-sm text-zinc-500">Henüz anime yok.</p>
                @endforelse
            </div>
        </section>

        <section class="rounded-2xl border border-white/10 bg-white/[0.035] p-6">
            <h2 class="mb-5 text-lg font-black text-white">Son Bölümler</h2>

            <div class="space-y-3">
                @forelse ($latestEpisodes as $episode)
                    <a href="{{ route('admin.episodes.edit', $episode) }}" class="block rounded-xl border border-white/10 bg-black/20 p-4 hover:bg-white/5">
                        <p class="font-black text-white">{{ $episode->anime->title }} - Episode {{ $episode->number }}</p>
                        <p class="mt-1 text-sm text-zinc-500">{{ $episode->title ?: 'Başlık yok' }}</p>
                    </a>
                @empty
                    <p class="text-sm text-zinc-500">Henüz bölüm yok.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection