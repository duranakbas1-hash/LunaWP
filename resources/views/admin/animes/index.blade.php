@extends('layouts.admin', [
    'title' => 'Animeler - LunaWatch Admin',
    'pageTitle' => 'Anime Yönetimi'
])

@section('content')
    <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <form method="GET" action="{{ route('admin.animes.index') }}" class="flex w-full gap-3 lg:max-w-xl">
            <input name="search"
                   value="{{ $search }}"
                   placeholder="Anime ara..."
                   class="min-w-0 flex-1 rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-white outline-none focus:border-[#ff6f50]/70">

            <button type="submit" class="rounded-xl border border-white/10 px-5 py-3 text-sm font-bold text-zinc-200 hover:bg-white/5">
                Ara
            </button>
        </form>

        <a href="{{ route('admin.animes.create') }}" class="inline-flex justify-center rounded-xl bg-[#ff6f50] px-5 py-3 text-sm font-black text-white hover:bg-[#ff846b]">
            Yeni Anime
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-white/10 bg-white/[0.035]">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left">
                <thead class="border-b border-white/10 bg-white/[0.035] text-xs uppercase tracking-[0.18em] text-zinc-500">
                    <tr>
                        <th class="px-5 py-4">Başlık</th>
                        <th class="px-5 py-4">Format</th>
                        <th class="px-5 py-4">Durum</th>
                        <th class="px-5 py-4">Yıl</th>
                        <th class="px-5 py-4">Bölüm</th>
                        <th class="px-5 py-4 text-right">İşlem</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-white/10">
                    @forelse ($animes as $anime)
                        <tr class="hover:bg-white/[0.025]">
                            <td class="px-5 py-4">
                                <p class="font-black text-white">{{ $anime->title }}</p>
                                <p class="mt-1 text-xs text-zinc-500">{{ $anime->slug }}</p>
                            </td>
                            <td class="px-5 py-4 text-sm font-bold text-zinc-300">{{ $anime->format }}</td>
                            <td class="px-5 py-4 text-sm font-bold text-zinc-300">{{ $anime->status }}</td>
                            <td class="px-5 py-4 text-sm font-bold text-zinc-300">{{ $anime->year ?: '-' }}</td>
                            <td class="px-5 py-4 text-sm font-bold text-zinc-300">{{ $anime->episodes_count ?? $anime->episodes()->count() }}</td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('watch.show', ['animeSlug' => $anime->slug, 'episodeNumber' => 1]) }}"
                                       class="rounded-lg border border-white/10 px-3 py-2 text-xs font-bold text-zinc-300 hover:bg-white/5">
                                        İzle
                                    </a>

                                    <a href="{{ route('admin.animes.edit', $anime) }}"
                                       class="rounded-lg bg-[#ff6f50] px-3 py-2 text-xs font-bold text-white">
                                        Düzenle
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-sm font-bold text-zinc-500">
                                Anime bulunamadı.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $animes->links() }}
    </div>
@endsection