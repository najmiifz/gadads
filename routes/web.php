<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AssetController;

// Redirect dashboard → daftar aset
Route::get('/dashboard', [AssetController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

// Semua user (admin & user biasa) bisa lihat daftar aset
Route::get('/assets', [AssetController::class, 'index'])
    ->middleware(['auth'])
    ->name('assets.index');

// Hanya admin yang bisa CRUD aset
Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/assets/create', [AssetController::class, 'create'])->name('assets.create');
    Route::post('/assets', [AssetController::class, 'store'])->name('assets.store');
    Route::get('/assets/{asset}/edit', [AssetController::class, 'edit'])->name('assets.edit');
    Route::put('/assets/{asset}', [AssetController::class, 'update'])->name('assets.update');
    Route::delete('/assets/{asset}', [AssetController::class, 'destroy'])->name('assets.destroy');
});
