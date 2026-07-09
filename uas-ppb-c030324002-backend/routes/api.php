<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\MahasiswaApiController;
use App\Http\Controllers\Api\ProfileApiController;
use Illuminate\Support\Facades\Route;

// ===== Login (tidak butuh token) =====
Route::post('/login', [AuthApiController::class, 'login']);

// ===== Butuh token (Sanctum) =====
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthApiController::class, 'logout']);

    Route::get('/profil',           [ProfileApiController::class, 'show']);
    Route::put('/profil',           [ProfileApiController::class, 'update']);
    Route::put('/profil/password',  [ProfileApiController::class, 'updatePassword']);

    // Baca data - boleh admin maupun user biasa
    Route::get('/mahasiswa', [MahasiswaApiController::class, 'index']);
    Route::get('/mahasiswa/{mahasiswa}', [MahasiswaApiController::class, 'show']);

    // Tambah/ubah/hapus data - khusus admin
    Route::middleware('admin')->group(function () {
        Route::post('/mahasiswa', [MahasiswaApiController::class, 'store']);
        Route::put('/mahasiswa/{mahasiswa}', [MahasiswaApiController::class, 'update']);
        Route::delete('/mahasiswa/{mahasiswa}', [MahasiswaApiController::class, 'destroy']);
    });
});