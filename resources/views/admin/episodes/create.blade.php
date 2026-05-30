@extends('layouts.admin', [
    'title' => 'Bölüm Ekle - LunaWatch Admin',
    'pageTitle' => 'Bölüm Ekle'
])

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.animes.edit', $anime) }}" class="text-sm font-bold text-[#ffb09f] hover:text-white">
            ← {{ $anime->title }} anime sayfasına dön
        </a>
    </div>

    <form method="POST" action="{{ route('admin.animes.episodes.store', $anime) }}" enctype="multipart/form-data">
        @csrf

        @include('admin.episodes.form')
    </form>
@endsection