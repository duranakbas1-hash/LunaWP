@extends('layouts.app', [
    'title' => 'Auth - LunaWatch',
    'description' => 'LunaWatch giriş ve kayıt sayfası.'
])

@section('content')
    <section class="mx-auto grid min-h-[calc(100vh-5rem)] max-w-[720px] place-items-center px-5">
        <div class="w-full rounded-2xl border border-white/10 bg-white/[0.035] p-8 text-center">
            <h1 class="text-3xl font-black text-white">Auth Sistemi Sonraki Adımda</h1>
            <p class="mt-4 leading-7 text-zinc-400">
                Kanka bu sayfa şimdilik placeholder. Bir sonraki adımda giriş, kayıt, profil ve kaldığın yerden devam et sistemi için gerçek auth dosyalarını ekleyeceğiz.
            </p>

            <a href="{{ route('home') }}" class="mt-7 inline-flex rounded-md bg-[#ff6f50] px-5 py-3 text-sm font-bold text-white">
                Anasayfaya Dön
            </a>
        </div>
    </section>
@endsection