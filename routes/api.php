<?php

use App\Http\Controllers\Api\AdminDashboardController;
use App\Http\Controllers\Api\AdminGelangController;
use App\Http\Controllers\Api\AdminKunjunganController;
use App\Http\Controllers\Api\AdminPengunjungController;
use App\Http\Controllers\Api\AdminUserController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\GateController;
use App\Http\Controllers\Api\PublicController;
use Illuminate\Support\Facades\Route;

// Public Endpoints
Route::prefix('public')->group(function () {
    Route::get('/stats', [PublicController::class, 'stats']);
    Route::post('/pendaftaran', [PublicController::class, 'pendaftaran']);
});

// Auth Endpoints
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Admin Endpoints
    Route::prefix('admin')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'dashboard']);
        Route::get('/riwayat', [AdminDashboardController::class, 'riwayat']);

        Route::get('/pengunjung', [AdminPengunjungController::class, 'index']);
        Route::post('/pengunjung', [AdminPengunjungController::class, 'store']);
        Route::get('/pengunjung/{id}', [AdminPengunjungController::class, 'show']);
        Route::put('/pengunjung/{id}', [AdminPengunjungController::class, 'update']);
        Route::delete('/pengunjung/{id}', [AdminPengunjungController::class, 'destroy']);

        Route::get('/gelang', [AdminGelangController::class, 'index']);
        Route::post('/gelang', [AdminGelangController::class, 'store']);
        Route::put('/gelang/{id}', [AdminGelangController::class, 'update']);
        Route::delete('/gelang/{id}', [AdminGelangController::class, 'destroy']);

        Route::post('/kunjungan/tautkan', [AdminKunjunganController::class, 'tautkan']);

        Route::get('/users', [AdminUserController::class, 'index']);
        Route::post('/users', [AdminUserController::class, 'store']);
        Route::put('/users/{id}', [AdminUserController::class, 'update']);
        Route::delete('/users/{id}', [AdminUserController::class, 'destroy']);
    });

    // Gate Check-in Endpoints
    Route::prefix('gate')->middleware('role:checkin,admin')->group(function () {
        Route::post('/checkin', [GateController::class, 'checkin']);
        Route::get('/checkin/search', [GateController::class, 'checkinSearch']);
        Route::get('/checkin/recent', [GateController::class, 'checkinRecent']);
    });

    // Gate Check-out Endpoints
    Route::prefix('gate')->middleware('role:checkout,admin')->group(function () {
        Route::post('/checkout', [GateController::class, 'checkout']);
        Route::get('/checkout/search', [GateController::class, 'checkoutSearch']);
        Route::get('/checkout/recent', [GateController::class, 'checkoutRecent']);
    });
});
