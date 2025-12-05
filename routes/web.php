<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UrlController;

Route::get('/', function () {
    return view('home');
})->name('home');
Route::post('/', [UrlController::class, 'ShortenURL'])->name('url.Shorten');

Route::get('/{slug}', [UrlController::class, 'AccessUrl'])->name('url.Access');


