
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminCatalogController;
use App\Http\Controllers\CreatorMediaController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\UserController;

// Endpoint autentikasi JWT yang bisa diakses tanpa token.
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

// Katalog tetap publik; perubahan konten dilakukan melalui Creator Studio.
Route::get('media', [MediaController::class, 'index']);
Route::get('media/{medium}', [MediaController::class, 'show']);

// Endpoint User
Route::get('/users', [UserController::class, 'index']);
Route::get('/users/{user}', [UserController::class, 'show']);

// Endpoint koleksi User
Route::get('/users/{user}/collection', [UserController::class, 'collection']);
Route::middleware('auth:api')->group(function () {
    Route::post('/users/{user}/collection', [UserController::class, 'addToCollection']);
    Route::delete('/users/{user}/collection/{media}', [UserController::class, 'removeFromCollection']);
    Route::patch('/users/{user}/collection/{media}', [UserController::class, 'updateCollectionStatus']);
    Route::get('auth/me', [AuthController::class, 'me']);
    Route::get('me', [AuthController::class, 'me']);
    Route::post('auth/logout', [AuthController::class, 'logout']);
});

// Hanya creator yang dapat mengelola konten miliknya sendiri.
Route::prefix('creator')->middleware(['auth:api', 'role:creator'])->group(function () {
    Route::apiResource('media', CreatorMediaController::class)
        ->parameters(['media' => 'media']);
});

// Aksi katalog global hanya tersedia untuk admin.
Route::prefix('admin')->middleware(['auth:api', 'role:admin'])->group(function () {
    Route::get('catalog', [AdminCatalogController::class, 'show']);
    Route::delete('catalog', [AdminCatalogController::class, 'destroy']);
});
