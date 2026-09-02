<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{

    public function index()
    {
        $movies = auth()->user()->favoriteMovies()->with('category')->get();

        return view('favorites.index', compact('movies'));
    }

    public function toggle(Movie $movie)
    {
        $user = auth()->user();

        if ($user->favoriteMovies()->where('movies.id', $movie->id)->exists()) {
            $user->favoriteMovies()->detach($movie->id);
        } else {
            $user->favoriteMovies()->attach($movie->id);
        }

        return back();
    }
}