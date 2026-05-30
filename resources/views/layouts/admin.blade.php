<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Admin - LunaWatch' }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#0d0f14] text-zinc-100 antialiased">
    <div class="min-h-screen lg:grid lg:grid-cols-[280px_1fr]">
        <aside class="border-b border-white/10 bg-[#11141b] lg:min-h-screen lg:border-b-0 lg:border-r">
            <div class="flex h-20 items-center justify-between px-6">
                <a href="{{ route('admin.dashboard') }}" class="text-2xl font-black tracking-wide text-white">
                    luna<span class="text-[#ff6f50]">admin</span>
                </a>
            </div>

            <nav class="space-y-2 px-4 pb-6">
                <a href="{{ route('admin.dashboard') }}"
                   class="block rounded-xl px-4 py-3 text-sm font-bold transition hover:bg-white/5 {{ request()->routeIs('admin.dashboard') ? 'bg-[#ff6f50] text-white' : 'text-zinc-300' }}">
                    Dashboard
                </a>

                <a href="{{ route('admin.animes.index') }}"
                   class="block rounded-xl px-4 py-3 text-sm font-bold transition hover:bg-white/5 {{ request()->routeIs('admin.animes.*') || request()->routeIs('admin.episodes.*') ? 'bg-[#ff6f50] text-white' : 'text-zinc-300' }}">
                    Anime Yönetimi
                </a>

                <a href="{{ route('home') }}"
                   class="block rounded-xl px-4 py-3 text-sm font-bold text-zinc-300 transition hover:bg-white/5">
                    Siteye Dön
                </a>
            </nav>
        </aside>

        <div>
            <header class="sticky top-0 z-40 border-b border-white/10 bg-[#0d0f14]/80 backdrop-blur-xl">
                <div class="flex h-20 items-center justify-between px-5 sm:px-8">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.25em] text-[#ffb09f]">LunaWatch</p>
                        <h1 class="mt-1 text-xl font-black text-white">{{ $pageTitle ?? 'Admin Panel' }}</h1>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-full border border-white/10 px-4 py-2 text-sm font-bold text-zinc-200 hover:bg-white/5">
                            Çıkış
                        </button>
                    </form>
                </div>
            </header>

            <main class="px-5 py-8 sm:px-8">
                @if (session('success'))
                    <div class="mb-6 rounded-xl border border-green-400/20 bg-green-400/10 px-4 py-3 text-sm font-bold text-green-300">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-red-400/20 bg-red-400/10 px-4 py-3 text-sm font-bold text-red-300">
                        Formda hatalar var. Alanları kontrol et kanka.
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>