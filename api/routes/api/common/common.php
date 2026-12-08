<?php

use App\Http\Controllers\Api\Common\Captcha\CaptchaController;
use App\Http\Controllers\Api\Common\System\TemporaryFileController;

/**
 * Captcha
 */
Route::get('/captcha', [CaptchaController::class, 'getCaptcha']);

Route::prefix('system')->group(function () {
    /**
     * Temporary
     */
    Route::post('/temporary/files/upload', [TemporaryFileController::class, 'upload']);
});
