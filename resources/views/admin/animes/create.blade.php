@extends('layouts.admin', [
    'title' => 'Anime Ekle - LunaWatch Admin',
    'pageTitle' => 'Anime Ekle'
])

@section('content')
    <form method="POST" action="{{ route('admin.animes.store') }}" enctype="multipart/form-data">
        @csrf

        @include('admin.animes.form')
    </form>
@endsection