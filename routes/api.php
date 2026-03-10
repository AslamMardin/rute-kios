<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PasarApiController;
use App\Http\Controllers\Api\KiosApiController;
use App\Http\Controllers\Api\PedagangApiController;
use App\Http\Controllers\Api\BarangApiController;

/*
|--------------------------------------------------------------------------
| API Routes - Sistem Informasi Pasar Tradisional Kecamatan Mambi
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->middleware('api.response')->group(function () {

    // ── Pasar ──────────────────────────────────────────────────────────────
    Route::get('/pasars',        [PasarApiController::class, 'index']);
    Route::get('/pasars/{id}',   [PasarApiController::class, 'show']);

    // ── Kios ───────────────────────────────────────────────────────────────
    Route::get('/kios',                        [KiosApiController::class, 'index']);
    Route::get('/kios/{id}',                   [KiosApiController::class, 'show']);
    Route::get('/pasars/{pasarId}/kios',       [KiosApiController::class, 'byPasar']);

    // ── Pedagang ───────────────────────────────────────────────────────────
    Route::get('/pedagangs',       [PedagangApiController::class, 'index']);
    Route::get('/pedagangs/{id}',  [PedagangApiController::class, 'show']);

    // ── Barang ─────────────────────────────────────────────────────────────
    Route::get('/barangs/search',  [BarangApiController::class, 'search']); // MUST be before {id}
    Route::get('/barangs',         [BarangApiController::class, 'index']);
    Route::get('/barangs/{id}',    [BarangApiController::class, 'show']);
});
