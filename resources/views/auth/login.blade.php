@extends('layouts.app', [
    'title' => 'Giriş Yap - LunaWatch',
    'description' => 'LunaWatch hesabına giriş yap.'
])

@section('content')
    <section class="mx-auto grid min-h-[calc(100vh-5rem)] max-w-[520px] place-items-center px-5 py-14">
        <div class="w-full rounded-2xl border border-white/10 bg-white/[0.035] p-8 shadow-2xl">
            <h1 class="text-3xl font-black text-white">Giriş Yap</h1>
            <p class="mt-3 text-sm leading-6 text-zinc-400">
                Kaldığın yerden devam etmek ve watch party oluşturmak için giriş yap.
            </p>

            <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5">
                @csrf

                <div>
                    <label for="email" class="text-sm font-bold text-zinc-300">E-posta</label>
                    <input id="email"
                           name="email"
                           type="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           class="mt-2 w-full rounded-lg border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-white outline-none transition placeholder:text-zinc-600 focus:border-[#ff6f50]/70">
                    @error('email')
                        <p class="mt-2 text-sm font-semibold text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="text-sm font-bold text-zinc-300">Şifre</label>
                    <input id="password"
                           name="password"
                           type="password"
                           required
                           class="mt-2 w-full rounded-lg border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-white outline-none transition placeholder:text-zinc-600 focus:border-[#ff6f50]/70">
                    @error('password')
                        <p class="mt-2 text-sm font-semibold text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex items-center gap-3 text-sm font-semibold text-zinc-400">
                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-white/10 bg-white/5">
                    Beni hatırla
                </label>

                <button type="submit" class="w-full rounded-lg bg-[#ff6f50] px-5 py-3 text-sm font-black text-white transition hover:bg-[#ff846b]">
                    Giriş Yap
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-zinc-400">
                Hesabın yok mu?
                <a href="{{ route('register') }}" class="font-bold text-[#ffb09f] hover:text-white">Kayıt ol</a>
            </p>

            <div class="mt-6 rounded-xl border border-white/10 bg-black/20 p-4 text-sm leading-6 text-zinc-400">
                Demo hesap: <strong class="text-white">demo@lunawatch.local</strong><br>
                Şifre: <strong class="text-white">password</strong>
            </div>
        </div>
    </section>
@endsection