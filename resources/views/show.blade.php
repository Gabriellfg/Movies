@extends('layouts.app')

@section('title', $movie->name)

@php
    // Extrai o ID do vídeo do YouTube para tentar fazer o embed
    $youtubeId = null;
    if ($movie->trailer_link) {
        preg_match('/(?:youtu\.be\/|v=)([A-Za-z0-9_-]{11})/', $movie->trailer_link, $matches);
        $youtubeId = $matches[1] ?? null;
    }
@endphp

@section('content')
<a href="{{ route('movies.index') }}" class="btn btn-link ps-0">&larr; Voltar para a galeria</a>

<div class="row g-4">
    <div class="col-md-4">
        @if($movie->cover_image)
            <img src="{{ asset('storage/' . $movie->cover_image) }}" class="img-fluid rounded shadow-sm" alt="{{ $movie->name }}">
        @else
            <div class="movie-cover rounded d-flex align-items-center justify-content-center text-muted">
                Sem imagem
            </div>
        @endif

        <form method="POST" action="{{ route('favorites.toggle', $movie) }}" class="mt-3">
            @csrf
            @if($isFavorite)
                <button class="btn btn-warning w-100">★ Remover dos favoritos</button>
            @else
                <button class="btn btn-outline-warning w-100">☆ Adicionar aos favoritos</button>
            @endif
        </form>
    </div>

    <div class="col-md-8">
        <h2>{{ $movie->name }}</h2>
        <p class="text-muted mb-1">{{ $movie->category->name }} &middot; {{ $movie->year }}</p>
        <p class="text-muted">Cadastrado por: {{ $movie->user->name }}</p>

        <h5 class="mt-4">Sinopse</h5>
        <p>{{ $movie->synopsis }}</p>

        @if($movie->trailer_link)
            <h5 class="mt-4">Trailer</h5>
            @if($youtubeId)
                <div class="ratio ratio-16x9">
                    <iframe src="https://www.youtube.com/embed/{{ $youtubeId }}" allowfullscreen></iframe>
                </div>
            @else
                <a href="{{ $movie->trailer_link }}" target="_blank" class="btn btn-danger">
                    Assistir trailer no YouTube
                </a>
            @endif
        @endif
    </div>
</div>
@endsection