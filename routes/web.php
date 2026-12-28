<?php

use App\Http\Controllers\ApiDocsController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'portal')->name('portal');
Route::view('/display', 'display')->name('display');

Route::get('/api-docs', [ApiDocsController::class, 'index'])->name('api.docs');
Route::get('/docs/openapi.json', [ApiDocsController::class, 'openapi'])->name('api.openapi');
Route::get('/docs/postman-collection.json', [ApiDocsController::class, 'postman'])->name('api.postman');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::view('/mahasiswa', 'mahasiswa.dashboard')->name('mahasiswa.dashboard');
});

Route::middleware(['auth', 'role:petugas,admin'])->group(function () {
    Route::view('/petugas', 'petugas.dashboard')->name('petugas.dashboard');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::view('/admin', 'admin.dashboard')->name('admin.dashboard');
});
