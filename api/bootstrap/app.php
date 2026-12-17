<?php

use App\Exceptions\ApiHttpException;
use App\Exceptions\Handler;
use App\Http\Middleware\Authenticate;
use App\Http\Middleware\FacilityDatabaseSwitcher;
use App\Http\Middleware\SetLocale;
use App\Http\Middleware\TeamsPermission;
use Illuminate\Auth\Middleware\Authorize;
use Illuminate\Contracts\Auth\Middleware\AuthenticatesRequests;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Routing\Middleware\ThrottleRequestsWithRedis;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Laravel\Passport\Http\Middleware\CheckTokenForAnyScope;
use Laravel\Passport\Http\Middleware\CheckToken;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        using: function () {
            Route::middleware('web')
                ->group(base_path('routes/web.php'));

            Route::middleware('api')
                ->prefix('api')
                ->group(function () {
                    Route::prefix('backstage')
                        ->group(base_path('routes/api/backstage/backstage.php'));

                    Route::prefix('common')
                        ->group(base_path('routes/api/common/common.php'));
                });
        },
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware
            ->alias([
                'auth' => Authenticate::class,
                'locale' => SetLocale::class,
                'permission' => PermissionMiddleware::class,
                'role' => RoleMiddleware::class,
                'role_or_permission' => RoleOrPermissionMiddleware::class,
                'scope' => CheckTokenForAnyScope::class,
                'scopes' => CheckToken::class,
                'teams.permission' => TeamsPermission::class,
            ])
            ->priority([
                HandlePrecognitiveRequests::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                AuthenticatesRequests::class,
                ThrottleRequests::class,
                ThrottleRequestsWithRedis::class,
                PreventRequestForgery::class,
                FacilityDatabaseSwitcher::class,
                SubstituteBindings::class,
                Authorize::class,
            ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (ApiHttpException $e, $request) {
            return response()->json([
                'status'  => $e->getStatus(),
                'message' => $e->getMessage(),
                'result'  => $e->hasResult() ? $e->getResult() : null,
            ], $e->getStatusCode());
        });
    })->create();

// 使用專案的例外處理器，統一 API 錯誤回應格式
$app->singleton(ExceptionHandler::class, Handler::class);

return $app;
