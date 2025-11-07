<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\GalleryController;

// Halaman utama (public)
Route::get('/', function () {
    return view('welcome');
});

// Dashboard (hanya user login & verified)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Semua route di bawah ini hanya bisa diakses setelah login
Route::middleware(['auth'])->group(function () {

    // Profil user
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CRUD Divisi
    Route::resource('divisions', DivisionController::class);

    // CRUD Program Kerja
    Route::resource('programs', ProgramController::class);

    // Galleries
    Route::resource('galleries', GalleryController::class);
    
    // Division-specific routes
    Route::post('/divisions/{division}/programs', [ProgramController::class, 'storeInDivision'])
        ->name('divisions.programs.store');
    Route::post('/divisions/{division}/galleries', [GalleryController::class, 'store'])
        ->name('divisions.galleries.store');
});

// Routing auth (login, register, logout, dll)
require __DIR__.'/auth.php';
