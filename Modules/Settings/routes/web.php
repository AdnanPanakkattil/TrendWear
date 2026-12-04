<?php

use Illuminate\Support\Facades\Route;
use Modules\Settings\Http\Controllers\BannerController;
use Modules\Settings\Http\Controllers\SettingsController;

Route::middleware('auth')->group(function () {
    Route::get('/banner', [BannerController::class, 'index'])
        ->name('settings.banner');

    Route::resource('settings', SettingsController::class)->names('settings');
});
