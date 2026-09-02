@extends('layouts.app')

@section('title', 'Administração')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Administração de Filmes</h2>
    <a href="{{ route('admin.movies.create') }}" class="btn btn-primary">+ Novo filme</a>
</div>

<table class="table table-striped bg-white shadow-sm">
    <thead>
        <tr>
            <th>Capa</th>
            <th>Nome</th>
            <th>Categoria</th>
            <th>Ano</th>
            <th>Cadastrado por</th>
            <th class="text-end">Ações</th>
        </tr>
    </thead>
    <tbody>
        @forelse($movies as $movie)
            <tr>
                <td style="width: 70px;">
                    @if($movie->cover_image)
                        <img src="{{ asset('storage/' . $movie->cover_image) }}" width="50" class="rounded">
                    @else
                        &mdash;
                    @endif
                </td>
                <td>{{ $movie->name }}</td>
                <td>{{ $movie->category->name }}</td>
                <td>{{ $movie->year }}</td>
                <td>{{ $movie->user->name }}</td>
                <td class="text-end">
                    <a href="{{ route('admin.movies.edit', $movie) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                    <form action="{{ route('admin.movies.destroy', $movie) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Tem certeza que deseja excluir este filme?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Excluir</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center text-muted">Nenhum filme cadastrado.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection