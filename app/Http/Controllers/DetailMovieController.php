<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DetailMovieController extends Controller
{
    public function detail($id)
    {
        $movie = DB::selectOne(
            "SELECT * FROM movie WHERE id = ?",
            [$id]
        );

        if (!$movie) {
            abort(404);
        }

        $genre = DB::select("SELECT * FROM genre");

        return view('chitiet', compact('movie', 'genre'));
    }

    public function search(Request $request)
    {
        $keyword = $request->keyword;

        $genre = DB::select("SELECT * FROM genre");

        if (!$keyword) {
            return view('timkiem', [
                'movies' => [],
                'keyword' => '',
                'genre' => $genre
            ]);
        }

        $movies = DB::select(
            "SELECT * FROM movie WHERE movie_name_vn LIKE ?",
            ["%" . $keyword . "%"]
        );

        return view('timkiem', compact('movies', 'keyword', 'genre'));
    }
}