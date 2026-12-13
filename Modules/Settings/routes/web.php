<?php

use Illuminate\Support\Facades\Route;
use Modules\Settings\Http\Controllers\SettingsController;

Route::middleware('auth')->group(function () {
    Route::resource('settings', SettingsController::class)->names('settings');
});
