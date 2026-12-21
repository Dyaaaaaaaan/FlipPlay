<?php

use App\Http\Controllers\MediaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// parameters() dipakai karena Laravel mengubah "media" menjadi "medium" secara default,
// sehingga route model binding ke variabel $media tidak akan cocok tanpa baris ini.
Route::apiResource('media', MediaController::class)->parameters(['media' => 'media']);

// Pengguna & koleksi media (many-to-many)
Route::get('users', [UserController::class, 'index']);
Route::get('users/{user}', [UserController::class, 'show']);
Route::get('users/{user}/collection', [UserController::class, 'collection']);
Route::post('users/{user}/collection', [UserController::class, 'addToCollection']);
Route::delete('users/{user}/collection/{media}', [UserController::class, 'removeFromCollection']);
