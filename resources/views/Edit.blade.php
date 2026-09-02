@extends('layouts.app')

@section('title', 'Editar Filme')

@section('content')
<h2 class="mb-4">Editar Filme</h2>

<form method="POST" action="{{ route('admin.movies.update', $movie) }}" enctype="multipart/form-data" class="card p-4 shadow-sm">
    @csrf
    @method('PUT')
    @include('admin.movies._form', ['movie' => $movie])

    <button type="submit" class="btn btn-primary">Atualizar</button>
</form>
@endsection