@extends('layouts.app')

@section('title', 'Novo Filme')

@section('content')
<h2 class="mb-4">Cadastrar Filme</h2>

<form method="POST" action="{{ route('admin.movies.store') }}" enctype="multipart/form-data" class="card p-4 shadow-sm">
    @csrf
    @include('admin.movies._form')

    <button type="submit" class="btn btn-primary">Salvar</button>
</form>
@endsection