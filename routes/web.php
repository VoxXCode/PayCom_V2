<?php

use App\Http\Controllers\AuthWebController;
use App\Http\Controllers\BuildController;
use App\Http\Controllers\BuilderController;
use App\Http\Controllers\ComponentController;
use Illuminate\Support\Facades\Route;

// Halaman Utama & Konfigurator PC Builder
Route::get('/', [BuilderController::class, 'index'])->name('builder.index');

// Autentikasi Web & Panel JWT + File Storage
Route::get('/login', [AuthWebController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthWebController::class, 'login'])->name('login.attempt');
Route::get('/register', [AuthWebController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthWebController::class, 'register'])->name('register.store');
Route::post('/logout', [AuthWebController::class, 'logout'])->name('logout');
Route::get('/profile', [AuthWebController::class, 'profile'])->name('profile');
Route::post('/profile', [AuthWebController::class, 'updateProfile'])->name('profile.update');

// CRUD Katalog Komponen Hardware (+ File Upload & Storage)
Route::get('/components', [ComponentController::class, 'index'])->name('components.index');
Route::get('/components/create', [ComponentController::class, 'create'])->name('components.create');
Route::post('/components/store', [ComponentController::class, 'store'])->name('components.store');
Route::get('/components/edit', [ComponentController::class, 'edit'])->name('components.edit');
Route::post('/components/update', [ComponentController::class, 'update'])->name('components.update');
Route::post('/components/delete', [ComponentController::class, 'destroy'])->name('components.delete');

// CRUD Rakitan PC Tersimpan (+ File Upload & Storage)
Route::get('/builds', [BuildController::class, 'index'])->name('builds.index');
Route::get('/builds/show', [BuildController::class, 'show'])->name('builds.show');
Route::get('/builds/create', [BuildController::class, 'create'])->name('builds.create');
Route::post('/builds/store', [BuildController::class, 'store'])->name('builds.store');
Route::get('/builds/edit', [BuildController::class, 'edit'])->name('builds.edit');
Route::post('/builds/update', [BuildController::class, 'update'])->name('builds.update');
Route::post('/builds/delete', [BuildController::class, 'destroy'])->name('builds.delete');
