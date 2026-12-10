<?php

namespace App\Http\Controllers\Api\Backstage\Auth;

use App\Enums\Http\ResponseStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Backstage\Auth\LoginRequest;
use App\Http\Resources\Api\Backstage\Auth\Login\UserResource;
use App\Services\Backstage\Auth\AuthService;
use App\Services\Backstage\Log\AccessLogService;
use App\Services\Backstage\RateLimiter\RateLimiterService;
use App\Traits\Http\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private readonly AuthService $authService,
        private readonly AccessLogService $accessLogService,
    ) {
    }

    /**
     * 登入
     *
     * @param \App\Http\Requests\Api\Backstage\Auth\LoginRequest $request
     * @return \Illuminate\Http\JsonResponse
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
        [$user, $loginResult] = $this->authService->login($validated, $mfaEnabled);

        // 登入失敗: 帳號或密碼錯誤
        if ($loginResult->isEmpty() || $loginResult->has('error')) {
            $message = ResponseStatus::INVALID_USER->message();

            $this->accessLogService->create(
                attributes: [
                    'account' => $account,
                    'ip_address' => $request->getClientIp(),
                    'context' => [
                        'message' => $message,
                    ],
                    'success' => false,
                ]
            );

            return $this->apiResponse(
                ResponseStatus::INVALID_USER,
                $message,
                null,
                Response::HTTP_NOT_FOUND,
                $loginRateLimiter->getHeaders(),
            );
        }

        // 登入失敗: 使用者被停用
        if (!$user->is_enabled) {
            $message = ResponseStatus::USER_IS_DISABLED->message();

            $this->accessLogService->create(
                $user,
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
                ResponseStatus::USER_IS_DISABLED,
                $message,
                null,
                Response::HTTP_FORBIDDEN,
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
            'user' => UserResource::make($user),
        ]);
    }
}
