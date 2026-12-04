<?php

use Illuminate\Support\Facades\Route;
use Modules\Settings\Http\Controllers\BannerController;
use Modules\Settings\Http\Controllers\SettingsController;

Route::middleware('auth')->group(function () {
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
