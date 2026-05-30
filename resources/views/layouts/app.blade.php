<!doctype html>
<html lang="tr">
<head>
    @php
        $pageTitle = $title ?? 'LunaWatch';
        $pageDescription = $description ?? 'LunaWatch anime izleme platformu.';
        $pageCanonical = $canonical ?? url()->current();
        $pageOgImage = $ogImage ?? null;
        $pageRobots = $robots ?? 'index, follow';
    @endphp

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>

    <meta name="description" content="{{ $pageDescription }}">
    <meta name="robots" content="{{ $pageRobots }}">
    <link rel="canonical" href="{{ $pageCanonical }}">

    <meta property="og:site_name" content="LunaWatch">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $pageCanonical }}">

    @if ($pageOgImage)
        <meta property="og:image" content="{{ $pageOgImage }}">
        <meta name="twitter:image" content="{{ $pageOgImage }}">
    @endif

    <meta name="twitter:card" content="{{ $pageOgImage ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen antialiased">
    <header class="sticky top-0 z-50 border-b border-white/5 bg-[#0d0f14]/80 backdrop-blur-xl">
        <div class="mx-auto flex h-20 max-w-[1720px] items-center justify-between px-5 sm:px-8 lg:px-12">
            <a href="{{ route('home') }}" class="text-2xl font-black tracking-wide text-white">
                luna<span class="text-[#ff6f50]">watch</span>
            </a>

            <nav class="hidden items-center gap-9 text-sm font-semibold text-zinc-300 md:flex">
                <a href="#" class="transition hover:text-white">This Season</a>
                <a href="#" class="transition hover:text-white">Manga</a>
                <a href="#" class="transition hover:text-white">Anime</a>
                <a href="#" class="transition hover:text-white">Schedule</a>
                <a href="#" class="transition hover:text-white">My List</a>

                @auth
                    @if (auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="text-[#ffb09f] transition hover:text-white">Admin</a>
                    @endif
                @endauth
            </nav>

            <div class="flex items-center gap-4">
                <button type="button" class="grid h-10 w-10 place-items-center rounded-full text-zinc-300 transition hover:bg-white/5 hover:text-white" aria-label="Search">
                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none">
                        <path d="M10.875 18.75a7.875 7.875 0 1 1 0-15.75 7.875 7.875 0 0 1 0 15.75Z" stroke="currentColor" stroke-width="1.8"/>
                        <path d="m16.8 16.8 4.2 4.2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                </button>

                @auth
                    <div class="hidden items-center gap-3 sm:flex">
                        <div class="grid h-10 w-10 place-items-center rounded-full border border-white/10 bg-gradient-to-br from-[#ff6f50] to-[#4153ff] text-sm font-black text-white">
                            {{ mb_substr(auth()->user()->name, 0, 1) }}
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-full border border-white/10 px-4 py-2 text-sm font-semibold text-zinc-200 transition hover:border-[#ff6f50]/70 hover:text-white">
                                Çıkış
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="hidden rounded-full border border-white/10 px-4 py-2 text-sm font-semibold text-zinc-200 transition hover:border-[#ff6f50]/70 hover:text-white sm:inline-flex">
                        Giriş
                    </a>

                    <a href="{{ route('register') }}" class="hidden rounded-full bg-[#ff6f50] px-4 py-2 text-sm font-bold text-white transition hover:bg-[#ff846b] sm:inline-flex">
                        Kayıt
                    </a>

                    <div class="h-10 w-10 rounded-full border border-white/10 bg-gradient-to-br from-[#ff6f50] to-[#4153ff]"></div>
                @endauth
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>
</body>
</html>