@extends('layouts.app', [
    'title' => 'Kayıt Ol - LunaWatch',
    'description' => 'LunaWatch hesabı oluştur.'
])

@section('content')
    <section class="mx-auto grid min-h-[calc(100vh-5rem)] max-w-[560px] place-items-center px-5 py-14">
        <div class="w-full rounded-2xl border border-white/10 bg-white/[0.035] p-8 shadow-2xl">
            <h1 class="text-3xl font-black text-white">Kayıt Ol</h1>
            <p class="mt-3 text-sm leading-6 text-zinc-400">
                Anime takibini, kaldığın yerden devam etmeyi ve watch party odalarını kullanmaya başla.
            </p>

            <form method="POST" action="{{ route('register.store') }}" class="mt-8 space-y-5">
                @csrf

                <div>
                    <label for="name" class="text-sm font-bold text-zinc-300">Kullanıcı adı</label>
                    <input id="name"
                           name="name"
                           type="text"
                           value="{{ old('name') }}"
                           required
                           autofocus
                           class="mt-2 w-full rounded-lg border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-white outline-none transition placeholder:text-zinc-600 focus:border-[#ff6f50]/70">
                    @error('name')
                        <p class="mt-2 text-sm font-semibold text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="text-sm font-bold text-zinc-300">E-posta</label>
                    <input id="email"
                           name="email"
                           type="email"
                           value="{{ old('email') }}"
                           required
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

                <div>
                    <label for="password_confirmation" class="text-sm font-bold text-zinc-300">Şifre tekrar</label>
                    <input id="password_confirmation"
                           name="password_confirmation"
                           type="password"
                           required
                           class="mt-2 w-full rounded-lg border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-white outline-none transition placeholder:text-zinc-600 focus:border-[#ff6f50]/70">
                </div>

                <button type="submit" class="w-full rounded-lg bg-[#ff6f50] px-5 py-3 text-sm font-black text-white transition hover:bg-[#ff846b]">
                    Hesap Oluştur
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-zinc-400">
                Zaten hesabın var mı?
                <a href="{{ route('login') }}" class="font-bold text-[#ffb09f] hover:text-white">Giriş yap</a>
            </p>
        </div>
    </section>
@endsection