<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdoptionController;
use App\Http\Controllers\AdoptionUpdateController;
use App\Http\Controllers\ProfileController; // <-- 1. TAMBAHKAN BARIS INI
use App\Http\Controllers\Admin\PetController;
use App\Http\Controllers\Admin\CategoryController;
use Illuminate\Support\Facades\Route;

// Route Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Halaman Publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/pets/{pet:slug}', [HomeController::class, 'show'])->name('pets.show');

// Halaman Khusus User Login
Route::middleware(['auth'])->group(function () {
    Route::get('/my-adoptions', [AdoptionController::class, 'myAdoptions'])->name('adoptions.my');
    Route::post('/pets/{pet}/adopt', [AdoptionController::class, 'store'])->name('adoptions.store');
    Route::delete('/adoptions/{adoption}', [AdoptionController::class, 'destroy'])->name('adoptions.destroy');
    Route::get('/adoptions/{adoption}/receipt', [AdoptionController::class, 'receipt'])->name('adoptions.receipt');

    // Kabar Pasca-Adopsi (Oleh User Pengadopsi)
    Route::get('/adoptions/{adoption}/updates', [AdoptionUpdateController::class, 'create'])->name('adoptions.updates.create');
    Route::post('/adoptions/{adoption}/updates', [AdoptionUpdateController::class, 'store'])->name('adoptions.updates.store');

    // <-- 2. TAMBAHKAN 3 BARIS ROUTE PENGATURAN AKUN DI SINI
    Route::get('/akun-saya', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/akun-saya', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/akun-saya/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

// Halaman Khusus Admin Shelter
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('pets', PetController::class)->except(['show']);
    Route::resource('categories', CategoryController::class)->only(['index', 'store', 'destroy']);
    Route::get('/adoptions', [AdoptionController::class, 'adminIndex'])->name('adoptions.index');
    Route::patch('/adoptions/{adoption}/status', [AdoptionController::class, 'updateStatus'])->name('adoptions.updateStatus');

    // lupa sandi 
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetToken'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});
