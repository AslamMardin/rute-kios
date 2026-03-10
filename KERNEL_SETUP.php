<?php
/**
 * ============================================================
 * FILE: app/Http/Kernel.php
 * ============================================================
 * Tambahkan dua baris berikut ke dalam array $middlewareAliases
 * (atau $routeMiddleware pada Laravel < 10):
 *
 *   'admin.auth'   => \App\Http\Middleware\AdminAuth::class,
 *   'api.response' => \App\Http\Middleware\ApiResponse::class,
 *
 * Contoh lengkap:
 */

// protected $middlewareAliases = [
//     'auth'         => \App\Http\Middleware\Authenticate::class,
//     'auth.basic'   => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
//     'cache.headers'=> \Illuminate\Http\Middleware\SetCacheHeaders::class,
//     'can'          => \Illuminate\Auth\Middleware\Authorize::class,
//     'guest'        => \App\Http\Middleware\RedirectIfAuthenticated::class,
//     'throttle'     => \Illuminate\Routing\Middleware\ThrottleRequests::class,
//     'verified'     => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
//
//     // ← Tambahkan dua baris ini:
//     'admin.auth'   => \App\Http\Middleware\AdminAuth::class,
//     'api.response' => \App\Http\Middleware\ApiResponse::class,
// ];

/**
 * ============================================================
 * SETUP COMMANDS (jalankan setelah file-file di atas disalin)
 * ============================================================
 *
 * 1. php artisan migrate
 * 2. php artisan db:seed
 * 3. php artisan storage:link
 *
 * Login Admin:
 *   URL      : http://localhost/admin/login
 *   Email    : admin@pasar.com
 *   Password : password123
 *
 * Contoh API Endpoint:
 *   GET /api/v1/pasars
 *   GET /api/v1/pasars/{id}
 *   GET /api/v1/pasars/{id}/kios
 *   GET /api/v1/kios
 *   GET /api/v1/kios/{id}
 *   GET /api/v1/pedagangs
 *   GET /api/v1/pedagangs/{id}
 *   GET /api/v1/barangs
 *   GET /api/v1/barangs/{id}
 *   GET /api/v1/barangs/search?q=tomat
 *   GET /api/v1/barangs?kategori=Sayuran
 * ============================================================
 */
