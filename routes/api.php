<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\BuilderApiController;
use App\Http\Controllers\Api\StorageApiController;
use Illuminate\Support\Facades\Route;

// -----------------------------------------------------------------------------
// API Publik (Dipertahankan dari Versi Sebelumnya)
// -----------------------------------------------------------------------------
Route::get('/components', [BuilderApiController::class, 'components']);
Route::get('/price-estimate', [BuilderApiController::class, 'priceEstimate']);

// -----------------------------------------------------------------------------
// API Autentikasi JWT (Public Register & Login)
// -----------------------------------------------------------------------------
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthApiController::class, 'register']);
    Route::post('/login', [AuthApiController::class, 'login']);
});

// -----------------------------------------------------------------------------
// API Terproteksi JWT (`Authorization: Bearer <token>`)
// -----------------------------------------------------------------------------
Route::middleware('jwt.auth')->group(function () {
    Route::get('/auth/me', [AuthApiController::class, 'me']);
    Route::post('/auth/refresh', [AuthApiController::class, 'refresh']);

    // CRUD Komponen via API JWT (+ Upload Gambar)
    Route::post('/components', [BuilderApiController::class, 'storeComponent']);
    Route::post('/components/{id}', [BuilderApiController::class, 'updateComponent'])->whereNumber('id');
    Route::put('/components/{id}', [BuilderApiController::class, 'updateComponent'])->whereNumber('id');
    Route::delete('/components/{id}', [BuilderApiController::class, 'destroyComponent'])->whereNumber('id');

    // CRUD Rakitan PC via API JWT (+ Upload Foto)
    Route::get('/builds', [BuilderApiController::class, 'builds']);
    Route::post('/builds', [BuilderApiController::class, 'storeBuild']);
    Route::delete('/builds/{id}', [BuilderApiController::class, 'destroyBuild'])->whereNumber('id');

    // File Upload & File Storage API
    Route::get('/storage', [StorageApiController::class, 'index']);
    Route::post('/upload', [StorageApiController::class, 'upload']);
    Route::delete('/storage', [StorageApiController::class, 'destroy']);
});
