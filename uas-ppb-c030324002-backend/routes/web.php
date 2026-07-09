<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\EnsureIsAdmin;
use Illuminate\Support\Facades\Route;

// Redirect halaman utama ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// ===== Route Login =====
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ===== Route yang butuh login (pakai middleware auth) =====
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $totalMahasiswa = \App\Models\Mahasiswa::count();
        $totalUsers     = \App\Models\User::count();
        $mahasiswaBaru  = \App\Models\Mahasiswa::orderByDesc('created_at')->take(5)->get();
        return view('dashboard', compact('totalMahasiswa', 'totalUsers', 'mahasiswaBaru'));
    })->name('dashboard');

    // CRUD data mahasiswa
    Route::resource('mahasiswa', MahasiswaController::class);

    // ===== Manajemen Pengguna (hanya admin) =====
    Route::middleware(EnsureIsAdmin::class)->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });
});

