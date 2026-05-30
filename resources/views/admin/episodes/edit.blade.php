@extends('layouts.admin', [
    'title' => 'Bölüm Düzenle - LunaWatch Admin',
    'pageTitle' => 'Bölüm Düzenle'
])

@section('content')
    <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <a href="{{ route('admin.animes.edit', $anime) }}" class="text-sm font-bold text-[#ffb09f] hover:text-white">
                ← {{ $anime->title }} anime sayfasına dön
            </a>

            <h2 class="mt-3 text-2xl font-black text-white">
                Episode {{ $episode->number }} - {{ $episode->title ?: 'Başlık yok' }}
            </h2>
        </div>

        <a href="{{ route('watch.show', ['animeSlug' => $anime->slug, 'episodeNumber' => $episode->number]) }}"
           class="rounded-xl border border-white/10 px-5 py-3 text-sm font-bold text-zinc-200 hover:bg-white/5">
            İzleme Sayfası
        </a>
    </div>

    <form method="POST" action="{{ route('admin.episodes.update', $episode) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('admin.episodes.form')
    </form>
@endsection