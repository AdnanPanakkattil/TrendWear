<?php

use App\Http\Controllers\BackendController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ThemeSettingsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('index');
Route::get('/trending-products', [HomeController::class, 'trendingProducts'])->name('trending.products');
Route::get('/top-selling-products', [HomeController::class, 'topSellingProducts'])->name('top.selling.products');
Route::get('/category/{slug}', [HomeController::class, 'categoryProducts'])->name('category.products');
Route::get('/product/{identifier}', [HomeController::class, 'productDetails'])->name('product.details');

// Guest authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
});

// Alias for backwards compatibility
Route::get('/backend/login', fn () => redirect()->route('login'))->name('backend.login');

// Protected backend routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [BackendController::class, 'index'])->name('backend.dashboard');
    Route::get('/profile', [BackendController::class, 'profile'])->name('backend.profile');
    Route::post('/dashboard/theme-color', [ThemeSettingsController::class, 'update'])->name('backend.theme-color.update');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});
