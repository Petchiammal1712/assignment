<?php

use App\Http\Controllers\UrlController;
use Illuminate\Support\Facades\Route;

// UI
Route::get('/', [UrlController::class, 'index'])->name('home');

// Create short link
Route::post('/shorten', [UrlController::class, 'store'])->name('shorten');

// Preview a short link (info page)
Route::get('/preview/{code}', [UrlController::class, 'preview'])->name('preview');

// Catch short codes at root and redirect
Route::get('/{code}', [UrlController::class, 'go'])->where('code', '[A-Za-z0-9_-]{4,16}');

