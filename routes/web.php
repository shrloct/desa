<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\Admin\InfografisController;
use App\Http\Controllers\Admin\ListingController;
use App\Http\Controllers\Admin\IdmController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (Frontend - User)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [HomeController::class, 'profil'])->name('profil');
Route::get('/idm', [HomeController::class, 'idm'])->name('idm');
Route::get('/berita', [HomeController::class, 'berita'])->name('berita');
Route::get('/listing', [HomeController::class, 'listing'])->name('listing');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (Protected - Harus Login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard Admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD Resources
    Route::resource('berita', BeritaController::class);
    Route::resource('profil', ProfilController::class);
    Route::resource('infografis', InfografisController::class);
    Route::resource('listing', ListingController::class);
    Route::resource('idm', IdmController::class);
});

/*
|--------------------------------------------------------------------------
| DASHBOARD REDIRECT (Untuk Breeze Compatibility)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    if (Auth::check()) {
        // Jika user adalah admin → redirect ke admin dashboard
        if (Auth::user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        // Jika user biasa → redirect ke homepage dengan pesan
        return redirect('/')->with('info', 'Selamat datang! Anda login sebagai pengguna biasa.');
    }

    // Jika tidak login → redirect ke login
    return redirect()->route('login');
})->middleware(['auth', 'verified']);

// 404 Not Found Page
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (Login/Register - Dari Breeze)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
