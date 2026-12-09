<?php

use Illuminate\Support\Facades\Route;
use Modules\Settings\Http\Controllers\BannerController;
use Modules\Settings\Http\Controllers\CarouselController;
use Modules\Settings\Http\Controllers\SettingsController;

Route::middleware('auth')->group(function () {
    // =============== carousel ============================================================================
    Route::get('/carousel', [CarouselController::class, 'index'])
        ->name('settings.carousel');
    Route::get('/carousel/data', [CarouselController::class, 'data'])
        ->name('settings.carousel.data');
    Route::get('/carousel/edit/{id}', [CarouselController::class, 'edit'])
        ->name('settings.carousel.edit');
    Route::post('/carousel/store', [CarouselController::class, 'store'])
        ->name('settings.carousel.store');
    Route::post('/carousel/update/{id}', [CarouselController::class, 'update'])
        ->name('settings.carousel.update');
    Route::post('/carousel/delete/{id}', [CarouselController::class, 'destroy'])
        ->name('settings.carousel.destroy');

    // =============== banner ==============================================================================
    Route::get('/banner', [BannerController::class, 'index'])
        ->name('settings.banner');
    Route::get('/banner/data', [BannerController::class, 'data'])
        ->name('settings.banner.data');
    Route::get('/banner/edit/{id}', [BannerController::class, 'edit'])
        ->name('settings.banner.edit');
    Route::post('/banner/store', [BannerController::class, 'store'])
        ->name('settings.banner.store');
    Route::post('/banner/update/{id}', [BannerController::class, 'update'])
        ->name('settings.banner.update');
    Route::post('/banner/delete/{id}', [BannerController::class, 'destroy'])
        ->name('settings.banner.destroy');

    // =====================================================================================================

    Route::resource('settings', SettingsController::class)->names('settings');
});
