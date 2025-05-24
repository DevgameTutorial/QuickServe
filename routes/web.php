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
    
    // Route untuk halaman menu
    Route::get('/menu', [\App\Http\Controllers\UserMenuListingController::class, 'index'])->name('user.menu');
    Route::get('/menu-data', [\App\Http\Controllers\UserMenuListingController::class, 'getMenuData'])->name('user.menu.data');
    Route::get('/menu/{id}', [\App\Http\Controllers\UserMenuListingController::class, 'getMenuDetail'])->name('user.menu.detail');
    Route::post('/cart/add', [\App\Http\Controllers\UserMenuListingController::class, 'addToCart'])->name('user.cart.add');
    
    // Route untuk keranjang belanja
    Route::get('/cart', [\App\Http\Controllers\CartController::class, 'index'])->name('user.cart');
    
    // API Routes untuk keranjang
    Route::prefix('api')->group(function () {
        Route::get('/cart', [\App\Http\Controllers\CartController::class, 'getCart']);
        Route::post('/cart/add', [\App\Http\Controllers\CartController::class, 'addToCart']);
        Route::post('/cart/{id}/update', [\App\Http\Controllers\CartController::class, 'updateCartItem']);
        Route::delete('/cart/{id}/remove', [\App\Http\Controllers\CartController::class, 'removeCartItem']);
        Route::delete('/cart/clear', [\App\Http\Controllers\CartController::class, 'clearCart']);
    });
    
    // Menu routes
    Route::get('/menu-items', [\App\Http\Controllers\UserMenuListingController::class, 'index'])->name('menu-listing');
    Route::post('/search-menu', [\App\Http\Controllers\UserMenuListingController::class, 'searchMenu']);
    Route::post('/filter-by-category', [\App\Http\Controllers\UserMenuListingController::class, 'filterByCategory']);
});
