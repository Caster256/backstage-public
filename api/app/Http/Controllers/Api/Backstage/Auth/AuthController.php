<?php

namespace App\Http\Controllers\Api\Backstage\Auth;

use App\Enums\Http\ResponseStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backstage\Auth\LoginRequest;
use App\Http\Responses\Backstage\Auth\Login\UserResponse;
use App\Services\Backstage\Auth\AuthService;
use App\Services\Backstage\Log\AccessLogService;
use App\Services\Backstage\RateLimiter\RateLimiterService;
use App\Traits\Http\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private readonly AuthService $authService,
        private readonly AccessLogService $accessLogService,
    ) {}

    /**
     * 登入
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $validated = $request->safe()->collect();
        $account = $validated['account'];

        $loginRateLimiter = RateLimiterService::make(
            sprintf('backstage_login:%s|%s', $account, $request->ip()),
            config('rate-limiter.backstage.login.max_attempts'),
            config('rate-limiter.backstage.login.interval'),
        );

        if ($loginRateLimiter->hasTooManyAttempts()) {
            return $this->tooManyAttemptsResponse($loginRateLimiter->getHeaders());
        }

        $loginRateLimiter->incrementAttempts();

        $mfaEnabled = config('mfa.enabled');
        [$user, $loginResult, $failureStatus] = $this->authService->login($validated, $mfaEnabled);

        // 登入失敗: 帳號或密碼錯誤、使用者被停用、未到啟用日期、已過終止日期
        if (! is_null($failureStatus)) {
            $isInvalidUser = $failureStatus === ResponseStatus::INVALID_USER;
            $message = $failureStatus->message();

            $this->accessLogService->create(
                $isInvalidUser ? null : $user,
                [
                    'account' => $account,
                    'ip_address' => $request->getClientIp(),
                    'context' => [
                        'message' => $message,
                    ],
                    'success' => false,
                ]
            );

            return $this->apiResponse(
                $failureStatus,
                $message,
                null,
                $isInvalidUser ? Response::HTTP_NOT_FOUND : Response::HTTP_FORBIDDEN,
                $loginRateLimiter->getHeaders(),
            );
        }

        $loginRateLimiter->clearAttempts();

        $this->accessLogService->create(
            $user,
            [
                'account' => $account,
                'ip_address' => $request->getClientIp(),
                'success' => true,
            ]
        );

        return $this->okResponse([
            'mfa_enabled' => $mfaEnabled,
            'identity' => $loginResult,
            'user' => UserResponse::make($user),
        ]);
    }

    /**
     * 登出
     */
    public function logout(Request $request): JsonResponse
    {
        $this->authService->logout($request->user());

        return $this->okResponse();
    }
}
