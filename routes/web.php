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

// Route untuk OTP WhatsApp
Route::post('/send-otp', [AuthController::class, 'sendOTP'])->name('send.otp');

// Route untuk dashboard admin
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard', function() {
        return view('admin-layouts.admin-dashboard');
    })->name('admin.dashboard');
    
    // Route untuk kelola menu
    Route::get('/menu', [\App\Http\Controllers\MenuManagementController::class, 'index'])->name('menu.index');
    Route::delete('/menu/{menu}', [\App\Http\Controllers\MenuManagementController::class, 'destroy'])->name('menu.destroy');
    Route::patch('/menu/{menu}/toggle-status', [\App\Http\Controllers\MenuManagementController::class, 'toggleStatus'])->name('menu.toggle');
    
    // Route untuk form menu (terpisah)
    Route::get('/menu/create', [\App\Http\Controllers\MenuFormController::class, 'create'])->name('menu.create');
    Route::post('/menu', [\App\Http\Controllers\MenuFormController::class, 'store'])->name('menu.store');
    Route::get('/menu/{menu}/edit', [\App\Http\Controllers\MenuFormController::class, 'edit'])->name('menu.edit');
    Route::put('/menu/{menu}', [\App\Http\Controllers\MenuFormController::class, 'update'])->name('menu.update');
    
    // Route untuk kategori
    Route::post('/category', [\App\Http\Controllers\CategoryController::class, 'store'])->name('category.store');
});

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
