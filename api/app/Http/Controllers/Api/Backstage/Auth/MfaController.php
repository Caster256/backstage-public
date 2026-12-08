<?php

namespace App\Http\Controllers\Api\Backstage\Auth;

use App\Enums\Http\ResponseStatus;
use App\Enums\Passport\Scope;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Backstage\Auth\Mfa\VerifyRequest;
use App\Notifications\Verification\VerifyNotification;
use App\Services\Api\Instrument\Api\Auth\AuthService;
use App\Services\Api\Instrument\Api\Auth\MfaService;
use App\Services\Api\Instrument\Api\Auth\OtpService;
use App\Services\Api\Instrument\Api\User\UserService;
use App\Traits\Http\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MfaController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private readonly MfaService $mfaService,
        private readonly UserService $userService,
        private readonly OtpService $otpService,
        private readonly AuthService $authService,
    ) {}

    /**
     * Send OTP via email.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function send(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$this->mfaService->isEnabled()) {
            return $this->okResponse();
        }

        // 產生 otp
        $otp = $this->otpService->generate($user);

        // 驗證 email 通知
        $user->notify(new VerifyNotification(
            $otp,
            $this->otpService->getExpiresInMinutes()
        ));

        return $this->okResponse();
    }

    /**
     * Verify OTP.
     *
     * @param \App\Http\Requests\Api\Backstage\Auth\Mfa\VerifyRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function verify(VerifyRequest $request): JsonResponse
    {
        $user = $request->user();

        // 啟用 MFA
        if ($this->mfaService->isEnabled()) {
            $validated = $request->safe();

            // otp 驗證失敗
            if (!$this->otpService->verify($user, $validated['otp'])) {
                return $this->apiResponse(
                    ResponseStatus::INVALID_OTP,
                    ResponseStatus::INVALID_OTP->message(),
                    null,
                    Response::HTTP_BAD_REQUEST
                );
            }
        }

        return $this->okResponse([
            'identity' => $this->authService->createPersonalToken(Scope::ALL, $user),
        ]);
    }
}
