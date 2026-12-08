<?php

use App\Enums\Passport\Scope;
use App\Http\Controllers\Api\Backstage\Auth;

$all = Scope::ALL->value;

/**
 * Authentication
 */
Route::prefix('/auth')->group(function () {
    $mfa = Scope::MFA->value;

    // 登入
    Route::post('/login', [Auth\AuthController::class, 'login']);

    // 二次驗證
    Route::prefix('/mfa')
        ->middleware([
            "scopes:$mfa",
            'auth:api',
        ])
        ->group(function () {
            // 發送 mail
            Route::post('/send', [Auth\MfaController::class, 'send']);
            // ->middleware(['throttle:1,1,mfa_send']);
            // 驗證 mfa
            Route::post('/verify', [Auth\MfaController::class, 'verify']);
        });

    // 忘記密碼
    Route::post('/password/forgot', [Auth\PasswordController::class, 'forgot'])
        ->middleware(['throttle:backstage_forgot_password']);
});