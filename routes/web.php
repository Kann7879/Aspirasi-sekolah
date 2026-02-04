<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth','role:siswa'])->group(function () {
    Route::get('/siswa/dashboard', [SiswaController::class, 'dashboard'])->name('siswa.dashboard');
    Route::get('/siswa/aspirasi/create', [SiswaController::class, 'create']);
    Route::post('/siswa/aspirasi', [SiswaController::class, 'store']);
    Route::get('/siswa/aspirasi', [SiswaController::class, 'history']);
});

Route::middleware(['auth','role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/admin/aspirasi', [AdminController::class, 'index']);
    Route::put('/admin/aspirasi/{id}', [AdminController::class, 'update']); 
    Route::get('/admin/aspirasi/{id}/edit', [AdminController::class, 'edit']);
});