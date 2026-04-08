<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OpenRouterController;
use App\Http\Controllers\DetailMovieController;

Route::get('/', [App\Http\Controllers\MovieController::class, 'index']);
Route::get('/openrouter', [OpenRouterController::class, 'chat']);

Route::get('/chitiet/{id}', [DetailMovieController::class, 'detail']);
Route::get('/timkiem', [DetailMovieController::class, 'search']);