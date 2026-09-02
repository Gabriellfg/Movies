<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MovieController extends Controller
{
   
    public function index()
    {
        $movies = Movie::with('category', 'user')->latest()->get();

        return view('admin.movies.index', compact('movies'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.movies.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validateMovie($request);

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

       
        $data['user_id'] = auth()->id();

        Movie::create($data);

        return redirect()->route('admin.movies.index')->with('success', 'Filme cadastrado com sucesso!');
    }

    public function edit(Movie $movie)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.movies.edit', compact('movie', 'categories'));
    }

    public function update(Request $request, Movie $movie)
    {
        $data = $this->validateMovie($request);

        if ($request->hasFile('cover_image')) {
   
            if ($movie->cover_image) {
                Storage::disk('public')->delete($movie->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $movie->update($data);

        return redirect()->route('admin.movies.index')->with('success', 'Filme atualizado com sucesso!');
    }

    public function destroy(Movie $movie)
    {
        if ($movie->cover_image) {
            Storage::disk('public')->delete($movie->cover_image);
        }

        $movie->delete();

        return back()->with('success', 'Filme excluído com sucesso!');
    }

    private function validateMovie(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'synopsis' => ['required', 'string'],
            'year' => ['required', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'category_id' => ['required', 'exists:categories,id'],
            'trailer_link' => ['nullable', 'url'],
            'cover_image' => ['nullable', 'image', 'max:2048'],
        ]);
    }
}