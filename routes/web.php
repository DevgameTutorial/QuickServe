<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('layouts.landing-page');
});

// Route otentikasi
Route::get('/login', [AuthController::class, 'showLoginRegisterForm'])->name('login');
Route::get('/register', function () {
    return redirect()->route('login', ['activeTab' => 'register']);
})->name('register');

Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route untuk dashboard user
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\UserDashboardController::class, 'index'])->name('user.dashboard');
    Route::get('/orders', [\App\Http\Controllers\UserDashboardController::class, 'orders'])->name('user.orders');
    Route::get('/reservations', [\App\Http\Controllers\UserDashboardController::class, 'reservations'])->name('user.reservations');
    
    // Route sementara untuk profil user
    Route::get('/profile', function() {
        return redirect()->route('user.dashboard')->with('info', 'Halaman profil sedang dalam pengembangan');
    })->name('user.profile');
    
    // Route sementara untuk notifikasi
    Route::get('/notifications', function() {
        return redirect()->route('user.dashboard')->with('info', 'Halaman notifikasi sedang dalam pengembangan');
    })->name('user.notifications');
});
