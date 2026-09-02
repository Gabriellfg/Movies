@php $movie ??= null; @endphp

<div class="mb-3">
    <label class="form-label">Nome</label>
    <input type="text" name="name" value="{{ old('name', $movie->name ?? '') }}" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">Sinopse</label>
    <textarea name="synopsis" class="form-control" rows="4" required>{{ old('synopsis', $movie->synopsis ?? '') }}</textarea>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Ano</label>
        <input type="number" name="year" value="{{ old('year', $movie->year ?? '') }}" class="form-control" required>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Categoria</label>
        <select name="category_id" class="form-select" required>
            <option value="">Selecione...</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $movie->category_id ?? null) == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Link do trailer (YouTube)</label>
    <input type="url" name="trailer_link" value="{{ old('trailer_link', $movie->trailer_link ?? '') }}" class="form-control" placeholder="https://www.youtube.com/watch?v=...">
</div>

<div class="mb-4">
    <label class="form-label">Imagem da capa</label>
    <input type="file" name="cover_image" class="form-control" accept="image/*">
    @if($movie?->cover_image)
        <img src="{{ asset('storage/' . $movie->cover_image) }}" width="100" class="mt-2 rounded">
    @endif
</div>