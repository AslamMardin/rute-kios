<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PasarController;
use App\Http\Controllers\Admin\KiosController;
use App\Http\Controllers\Admin\PedagangController;
use App\Http\Controllers\Admin\BarangController;

/*
|--------------------------------------------------------------------------
| Web Routes - Admin Panel
|--------------------------------------------------------------------------
*/

Route::get('/', fn() => redirect()->route('admin.login'));

// ── Auth ───────────────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login',  [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    // ── Protected Admin Routes ─────────────────────────────────────────────
    Route::middleware('admin.auth')->group(function () {

        Route::post('/logout',    [AuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard',  [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('pasar',    PasarController::class);
        Route::resource('kios',     KiosController::class);
        Route::resource('pedagang', PedagangController::class);
        Route::resource('barang',   BarangController::class);
    });
});
