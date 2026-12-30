<?php

use App\Enums\Passport\Scope;
use App\Enums\Permission\ActionName;
use App\Enums\Permission\FunctionName;
use App\Http\Controllers\Api\Backstage\Auth;
use App\Http\Controllers\Api\Backstage\Menu\MenuController;
use App\Http\Controllers\Api\Backstage\Option\OptionController;
use App\Http\Controllers\Api\Backstage\Permission\PermissionController;
use App\Http\Controllers\Api\Backstage\Role\RoleController;
use App\Http\Controllers\Api\Backstage\User\UserController;
use App\Http\Controllers\Api\Backstage\User\UserPermissionController;

$all = Scope::ALL->value;

/**
 * Authentication
 */
Route::prefix('/auth')->group(function () {
    $mfa = Scope::MFA->value;

    // 登入
    Route::post('/login', [Auth\AuthController::class, 'login']);

    // 登出，不限制 scope，二次驗證前也可以登出
    Route::post('/logout', [Auth\AuthController::class, 'logout'])
        ->middleware('auth:api');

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
         * 登入者，只需登入，不判斷權限
         */
        Route::prefix('/auth')->group(function () {
            // 個人資料
            Route::get('/me', [Auth\MeController::class, 'show']);

            // 修改個人資料與密碼
            Route::put('/me', [Auth\MeController::class, 'update']);

            // 擁有的權限
            Route::get('/permissions', [Auth\MeController::class, 'permissions']);
        });

        /**
         * Menu
         */
        // 後台選單，只需登入，內容依登入者的權限過濾
        Route::get('/menus', [MenuController::class, 'index']);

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

            // 綁定的角色與權限
            Route::get('/{user}/permissions', [UserPermissionController::class, 'show'])
                ->whereNumber('user')
                ->middleware("permission:$update");

            // 綁定角色與自選權限
            Route::put('/{user}/permissions', [UserPermissionController::class, 'update'])
                ->whereNumber('user')
                ->middleware("permission:$update");
        });

        /**
         * Role
         */
        Route::prefix('/roles')->group(function () {
            $view = ActionName::VIEW->value.' '.FunctionName::BACKSTAGE_MENU_ROLE->value;
            $create = ActionName::CREATE->value.' '.FunctionName::ROLE->value;
            $update = ActionName::UPDATE->value.' '.FunctionName::ROLE->value;
            $delete = ActionName::DELETE->value.' '.FunctionName::ROLE->value;
            $updateUser = ActionName::UPDATE->value.' '.FunctionName::USER->value;

            // 列表
            Route::get('/', [RoleController::class, 'index'])
                ->middleware("permission:$view");

            // 各角色的權限對照，帳號綁定角色時使用
            Route::get('/permissions', [RoleController::class, 'permissions'])
                ->middleware("permission:$updateUser");

            // 單筆
            Route::get('/{role}', [RoleController::class, 'show'])
                ->whereNumber('role')
                ->middleware("permission:$view");

            // 新增
            Route::post('/', [RoleController::class, 'store'])
                ->middleware("permission:$create");

            // 修改
            Route::put('/{role}', [RoleController::class, 'update'])
                ->whereNumber('role')
                ->middleware("permission:$update");

            // 刪除
            Route::delete('/{role}', [RoleController::class, 'destroy'])
                ->whereNumber('role')
                ->middleware("permission:$delete");
        });

        /**
         * Permission
         */
        Route::prefix('/permissions')->group(function () {
            $create = ActionName::CREATE->value.' '.FunctionName::ROLE->value;
            $update = ActionName::UPDATE->value.' '.FunctionName::ROLE->value;
            $updateUser = ActionName::UPDATE->value.' '.FunctionName::USER->value;

            // 可綁定的權限清單，新增或修改角色、帳號綁定權限時使用
            Route::get('/', [PermissionController::class, 'index'])
                ->middleware("permission:$create|$update|$updateUser");
        });

        /**
         * Option
         */
        // 共用選項，只需登入，不判斷權限
        Route::get('/options/{type}', [OptionController::class, 'index']);
    });
