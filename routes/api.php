<?php

use App\Http\Controllers\Api\LicenseCheckController;
use Illuminate\Support\Facades\Route;

Route::get('/license/check', LicenseCheckController::class)->name('api.license.check');
