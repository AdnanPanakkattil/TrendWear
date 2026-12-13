<?php

use Illuminate\Support\Facades\Route;
use Modules\Marketing\Http\Controllers\BannerController;
use Modules\Marketing\Http\Controllers\CarouselController;
use Modules\Marketing\Http\Controllers\MarketingController;

Route::middleware('auth')->group(function () {
    // =============== carousel ============================================================================
    Route::get('/carousel', [CarouselController::class, 'index'])
        ->name('marketing.carousel');
    Route::get('/carousel/data', [CarouselController::class, 'data'])
        ->name('marketing.carousel.data');
    Route::get('/carousel/edit/{id}', [CarouselController::class, 'edit'])
        ->name('marketing.carousel.edit');
    Route::post('/carousel/store', [CarouselController::class, 'store'])
        ->name('marketing.carousel.store');
    Route::post('/carousel/update/{id}', [CarouselController::class, 'update'])
        ->name('marketing.carousel.update');
    Route::post('/carousel/delete/{id}', [CarouselController::class, 'destroy'])
        ->name('marketing.carousel.destroy');

    // =============== banner ==============================================================================
    Route::get('/banner', [BannerController::class, 'index'])
        ->name('marketing.banner');
    Route::get('/banner/data', [BannerController::class, 'data'])
        ->name('marketing.banner.data');
    Route::get('/banner/edit/{id}', [BannerController::class, 'edit'])
        ->name('marketing.banner.edit');
    Route::post('/banner/store', [BannerController::class, 'store'])
        ->name('marketing.banner.store');
    Route::post('/banner/update/{id}', [BannerController::class, 'update'])
        ->name('marketing.banner.update');
    Route::post('/banner/delete/{id}', [BannerController::class, 'destroy'])
        ->name('marketing.banner.destroy');

    // =====================================================================================================

    Route::resource('marketings', MarketingController::class)->names('marketing');
});
