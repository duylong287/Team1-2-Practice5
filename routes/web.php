<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OpenRouterController;

use App\Http\Controllers\MovieController;

use App\Http\Controllers\AdminMovieController;

Route::get('/', [MovieController::class, 'index']);

Route::get('/openrouter', [OpenRouterController::class, 'chat']);
Route::get('/movie_add', [App\Http\Controllers\AdminMovieController::class, 'movie_add'])->name("movie_add");
Route::post('/movie_add', [App\Http\Controllers\AdminMovieController::class, 'movie_add_func'])->name("movie_add_func");
Route::post('/movie_delete/{id}', [App\Http\Controllers\AdminMovieController::class, 'movie_delete'])->name("movie_delete");
Route::get('/movie_manager', [App\Http\Controllers\AdminMovieController::class, 'movie_manager'])->name("movie_manager");



Route::get('/admin/movies', [AdminMovieController::class, 'index']);

Route::get('/admin/movies/create', [App\Http\Controllers\AdminMovieController::class, 'create']);

// Route xử lý lưu dữ liệu (Dùng POST)
Route::post('/admin/movies/store', [App\Http\Controllers\AdminMovieController::class, 'store']);