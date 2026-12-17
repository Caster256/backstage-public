<?php

use App\Enums\Passport\Scope;
use App\Enums\Permission\ActionName;
use App\Enums\Permission\FunctionName;
use App\Http\Controllers\Api\Backstage\Auth;
use App\Http\Controllers\Api\Backstage\User\UserController;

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
});

Route::middleware([
    "scopes:$all",
    'auth:api',
])
    ->group(function () {
        /**
         * User
         */
        Route::prefix('/users')->group(function () {
            $view = ActionName::VIEW->value.' '.FunctionName::BACKSTAGE_MENU_USER->value;
            $create = ActionName::CREATE->value.' '.FunctionName::USER->value;
            $update = ActionName::UPDATE->value.' '.FunctionName::USER->value;

            // 列表
            Route::get('/', [UserController::class, 'index'])
                ->middleware("permission:$view");

            // 單筆
            Route::get('/{user}', [UserController::class, 'show'])
                ->whereNumber('user')
                ->middleware("permission:$view");

            // 新增
            Route::post('/', [UserController::class, 'store'])
                ->middleware("permission:$create");

            // 修改
            Route::put('/{user}', [UserController::class, 'update'])
                ->whereNumber('user')
                ->middleware("permission:$update");
        });
    });