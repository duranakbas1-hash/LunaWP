@extends('layouts.app', [
    'title' => 'LunaWatch - Anime İzleme Platformu',
    'description' => 'LunaWatch ile animeleri takip et, kaldığın yerden devam et ve arkadaşlarınla watch party yap.',
    'canonical' => route('home'),
])

@section('content')
    <section class="mx-auto max-w-[1720px] px-6 pt-16 sm:px-8 lg:px-12 lg:pt-20">
        <div class="grid items-center gap-16 lg:grid-cols-[minmax(0,1fr)_320px] xl:grid-cols-[minmax(0,1fr)_360px]">
            <div class="max-w-[880px] pt-2 lg:pl-10 xl:pl-16">
                <h1 class="text-[42px] font-black uppercase tracking-tight text-white sm:text-[52px] lg:text-[58px]">
                    {{ $hero['title'] }}
                </h1>

                <p class="mt-8 max-w-[760px] text-[18px] leading-[1.8] text-zinc-300">
                    {{ $hero['description'] }}
                </p>

                <a href="{{ route('watch.show', ['animeSlug' => $hero['slug'], 'episodeNumber' => $hero['episode']]) }}"
                   class="mt-10 inline-flex items-center justify-center border border-[#ff7a59] px-6 py-3 text-sm font-semibold uppercase tracking-wide text-white transition hover:bg-[#ff7a59]">
                    {{ $hero['button_text'] }}
                </a>
            </div>

            <div class="mx-auto hidden w-full max-w-[280px] lg:block xl:max-w-[310px]">
                <a href="{{ route('watch.show', ['animeSlug' => $hero['slug'], 'episodeNumber' => $hero['episode']]) }}"
                   class="group relative block overflow-hidden rounded-2xl bg-[#141821] shadow-[0_25px_80px_rgba(0,0,0,0.45)]">
                    <div class="relative aspect-[3/4.2] overflow-hidden">
                        @if (! empty($hero['poster_path']))
                            <img src="{{ asset('storage/' . $hero['poster_path']) }}"
                                 alt="{{ $hero['title'] }}"
                                 class="absolute inset-0 h-full w-full object-cover">
                        @elseif (! empty($hero['banner_path']))
                            <img src="{{ asset('storage/' . $hero['banner_path']) }}"
                                 alt="{{ $hero['title'] }}"
                                 class="absolute inset-0 h-full w-full object-cover">
                        @else
                            <div class="absolute inset-0 bg-gradient-to-br from-[#ff7a59]/50 via-[#25304d] to-[#0d1018]"></div>
                        @endif

                        <div class="absolute inset-0 bg-gradient-to-t from-[#0d1018] via-[#0d1018]/15 to-transparent"></div>
                        <div class="absolute inset-0 bg-black/0 transition group-hover:bg-black/5"></div>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-[1720px] px-6 pb-10 pt-14 sm:px-8 lg:px-12 lg:pt-16">
        <h2 class="text-[42px] font-black tracking-tight text-zinc-100 sm:text-[48px]">
            Good afternoon, {{ $userName }}
        </h2>
    </section>

    <section class="mx-auto max-w-[1720px] px-6 pb-12 sm:px-8 lg:px-12">
        <div class="mb-8 flex items-center gap-3">
            <h3 class="text-[22px] font-black tracking-tight text-zinc-100">
                Recently Watched
            </h3>
            <span class="text-3xl leading-none text-zinc-500">›</span>
        </div>

        <div class="lw-scroll flex gap-7 overflow-x-auto pb-4">
            @forelse ($recentlyWatched as $item)
                <a href="{{ route('watch.show', ['animeSlug' => $item['slug'], 'episodeNumber' => $item['episode']]) }}"
                   class="group min-w-[250px] sm:min-w-[310px]">
                    <div class="relative aspect-video overflow-hidden rounded-md bg-[#171a22]">
                        @if (! empty($item['thumbnail_path']))
                            <img src="{{ asset('storage/' . $item['thumbnail_path']) }}"
                                 alt="{{ $item['title'] }}"
                                 class="absolute inset-0 h-full w-full object-cover">
                        @elseif (! empty($item['banner_path']))
                            <img src="{{ asset('storage/' . $item['banner_path']) }}"
                                 alt="{{ $item['anime'] }}"
                                 class="absolute inset-0 h-full w-full object-cover">
                        @elseif (! empty($item['poster_path']))
                            <img src="{{ asset('storage/' . $item['poster_path']) }}"
                                 alt="{{ $item['anime'] }}"
                                 class="absolute inset-0 h-full w-full object-cover">
                        @else
                            <div class="absolute inset-0 bg-gradient-to-br from-[#ff7a59]/40 via-[#28314a] to-[#10141c]"></div>
                        @endif

                        <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/10 to-transparent"></div>

                        <div class="absolute bottom-4 left-4 right-4 flex items-center gap-2">
                            <span class="grid h-7 w-7 place-items-center rounded-full bg-white text-xs text-black">▶</span>
                            <p class="truncate text-[15px] font-black text-white">
                                {{ $item['title'] }}
                            </p>
                        </div>

                        <div class="absolute bottom-0 left-0 h-[3px] bg-[#ff3f4f]" style="width: {{ $item['progress'] }}%"></div>
                    </div>

                    <p class="mt-3 truncate text-[15px] font-semibold text-white">
                        {{ $item['anime'] }}
                        <span class="font-medium text-zinc-500">| Episode {{ $item['episode'] }}</span>
                    </p>
                </a>
            @empty
                <div class="rounded-xl border border-white/10 bg-white/[0.03] px-5 py-4 text-sm font-semibold text-zinc-400">
                    Henüz izleme geçmişin yok.
                </div>
            @endforelse
        </div>
    </section>

    <section class="mx-auto max-w-[1720px] px-6 pb-12 sm:px-8 lg:px-12">
        <div class="mb-8 flex items-center gap-3">
            <h3 class="text-[22px] font-black tracking-tight text-zinc-100">
                Son Eklenen Bölümler
            </h3>
            <span class="text-3xl leading-none text-zinc-500">›</span>
        </div>

        <div class="lw-scroll flex gap-7 overflow-x-auto pb-4">
            @forelse ($latestEpisodes as $item)
                <a href="{{ route('watch.show', ['animeSlug' => $item['slug'], 'episodeNumber' => $item['episode']]) }}"
                   class="group min-w-[250px] sm:min-w-[310px]">
                    <div class="relative aspect-video overflow-hidden rounded-md bg-[#171a22]">
                        @if (! empty($item['thumbnail_path']))
                            <img src="{{ asset('storage/' . $item['thumbnail_path']) }}"
                                 alt="{{ $item['title'] }}"
                                 class="absolute inset-0 h-full w-full object-cover">
                        @elseif (! empty($item['banner_path']))
                            <img src="{{ asset('storage/' . $item['banner_path']) }}"
                                 alt="{{ $item['anime'] }}"
                                 class="absolute inset-0 h-full w-full object-cover">
                        @elseif (! empty($item['poster_path']))
                            <img src="{{ asset('storage/' . $item['poster_path']) }}"
                                 alt="{{ $item['anime'] }}"
                                 class="absolute inset-0 h-full w-full object-cover">
                        @else
                            <div class="absolute inset-0 bg-gradient-to-br from-[#3b4dff]/45 via-[#252a3c] to-[#0d0f14]"></div>
                        @endif

                        <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/10 to-transparent"></div>

                        <div class="absolute bottom-4 left-4 right-4">
                            <p class="text-xs font-semibold text-[#ffb09f]">
                                Episode {{ $item['episode'] }}
                            </p>
                            <p class="mt-1 truncate text-[15px] font-black text-white">
                                {{ $item['title'] }}
                            </p>
                        </div>
                    </div>

                    <p class="mt-3 truncate text-[15px] font-semibold text-white">
                        {{ $item['anime'] }}
                    </p>
                </a>
            @empty
                <div class="rounded-xl border border-white/10 bg-white/[0.03] px-5 py-4 text-sm font-semibold text-zinc-400">
                    Henüz bölüm yok.
                </div>
            @endforelse
        </div>
    </section>

    <section class="mx-auto max-w-[1720px] px-6 pb-12 sm:px-8 lg:px-12">
        <div class="mb-8 flex items-center gap-3">
            <h3 class="text-[22px] font-black tracking-tight text-zinc-100">
                On-Going Anime
            </h3>
            <span class="text-3xl leading-none text-zinc-500">›</span>
        </div>

        <div class="lw-scroll flex gap-7 overflow-x-auto pb-4">
            @forelse ($ongoing as $item)
                <a href="{{ route('watch.show', ['animeSlug' => $item['slug'], 'episodeNumber' => $item['episode']]) }}"
                   class="group min-w-[170px] sm:min-w-[185px]">
                    <div class="relative aspect-[3/4] overflow-hidden rounded-md bg-[#171a22]">
                        @if (! empty($item['poster_path']))
                            <img src="{{ asset('storage/' . $item['poster_path']) }}"
                                 alt="{{ $item['title'] }}"
                                 class="absolute inset-0 h-full w-full object-cover">
                        @elseif (! empty($item['banner_path']))
                            <img src="{{ asset('storage/' . $item['banner_path']) }}"
                                 alt="{{ $item['title'] }}"
                                 class="absolute inset-0 h-full w-full object-cover">
                        @else
                            <div class="absolute inset-0 bg-gradient-to-br from-[#ff7a59]/40 via-[#272c46] to-[#11131a]"></div>
                        @endif

                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent"></div>

                        <div class="absolute bottom-4 left-4 right-4">
                            <p class="truncate text-[11px] font-semibold text-white/80">
                                {{ $item['title'] }}
                            </p>
                            <p class="mt-2 text-[15px] font-black text-white">
                                Episode {{ $item['episode'] }} <span class="text-[#ffb09f]">in {{ $item['airing_in'] }}</span>
                            </p>
                        </div>
                    </div>
                </a>
            @empty
                <div class="rounded-xl border border-white/10 bg-white/[0.03] px-5 py-4 text-sm font-semibold text-zinc-400">
                    Devam eden anime yok.
                </div>
            @endforelse
        </div>
    </section>

    <section class="mx-auto max-w-[1720px] px-6 pb-12 sm:px-8 lg:px-12">
        <div class="mb-8 flex items-center gap-3">
            <h3 class="text-[22px] font-black tracking-tight text-zinc-100">
                Your Watch List
            </h3>
            <span class="text-3xl leading-none text-zinc-500">›</span>
        </div>

        <div class="lw-scroll flex gap-7 overflow-x-auto pb-4">
            @forelse ($watchList as $item)
                <a href="{{ route('watch.show', ['animeSlug' => $item['slug'], 'episodeNumber' => $item['episode']]) }}"
                   class="min-w-[170px] sm:min-w-[185px]">
                    <div class="relative aspect-[3/4] overflow-hidden rounded-md bg-[#171a22]">
                        @if (! empty($item['poster_path']))
                            <img src="{{ asset('storage/' . $item['poster_path']) }}"
                                 alt="{{ $item['title'] }}"
                                 class="absolute inset-0 h-full w-full object-cover">
                        @elseif (! empty($item['banner_path']))
                            <img src="{{ asset('storage/' . $item['banner_path']) }}"
                                 alt="{{ $item['title'] }}"
                                 class="absolute inset-0 h-full w-full object-cover">
                        @else
                            <div class="absolute inset-0 bg-gradient-to-br from-[#3b4dff]/40 via-[#252a3c] to-[#0d0f14]"></div>
                        @endif

                        <div class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-black/85 to-transparent"></div>
                    </div>

                    <h4 class="mt-3 line-clamp-2 text-[15px] font-semibold text-zinc-100">
                        {{ $item['title'] }}
                    </h4>
                </a>
            @empty
                <div class="rounded-xl border border-white/10 bg-white/[0.03] px-5 py-4 text-sm font-semibold text-zinc-400">
                    Liste boş.
                </div>
            @endforelse
        </div>
    </section>

    @foreach ($formatSections as $sectionTitle => $items)
        <section class="mx-auto max-w-[1720px] px-6 pb-12 sm:px-8 lg:px-12">
            <div class="mb-8 flex items-center gap-3">
                <h3 class="text-[22px] font-black tracking-tight text-zinc-100">
                    {{ $sectionTitle }}
                </h3>
                <span class="text-3xl leading-none text-zinc-500">›</span>
            </div>

            <div class="lw-scroll flex gap-7 overflow-x-auto pb-4">
                @forelse ($items as $item)
                    <a href="{{ route('watch.show', ['animeSlug' => $item['slug'], 'episodeNumber' => $item['episode']]) }}"
                       class="group min-w-[170px] sm:min-w-[185px]">
                        <div class="relative aspect-[3/4] overflow-hidden rounded-md border border-white/5 bg-[#171a22] transition group-hover:border-[#ff7a59]/40">
                            @if (! empty($item['poster_path']))
                                <img src="{{ asset('storage/' . $item['poster_path']) }}"
                                     alt="{{ $item['title'] }}"
                                     class="absolute inset-0 h-full w-full object-cover">
                            @elseif (! empty($item['banner_path']))
                                <img src="{{ asset('storage/' . $item['banner_path']) }}"
                                     alt="{{ $item['title'] }}"
                                     class="absolute inset-0 h-full w-full object-cover">
                            @else
                                <div class="absolute inset-0 bg-gradient-to-br from-[#ff7a59]/35 via-[#252b44] to-[#0d0f14]"></div>
                            @endif

                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/15 to-transparent"></div>
                        </div>

                        <h4 class="mt-3 line-clamp-2 text-[15px] font-semibold text-zinc-100">
                            {{ $item['title'] }}
                        </h4>
                    </a>
                @empty
                    <div class="rounded-xl border border-white/10 bg-white/[0.03] px-5 py-4 text-sm font-semibold text-zinc-400">
                        Bu formatta anime yok.
                    </div>
                @endforelse
            </div>
        </section>
    @endforeach
@endsection