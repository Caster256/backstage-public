<?php

namespace App\Http\Controllers\Api\Backstage\Auth;

use App\Enums\Http\ResponseStatus;
use App\Enums\Passport\Scope;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backstage\Auth\Mfa\VerifyRequest;
use App\Notifications\Verification\VerifyNotification;
use App\Services\Backstage\Auth\AuthService;
use App\Services\Backstage\Auth\MfaService;
use App\Services\Backstage\Auth\OtpService;
use App\Traits\Http\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MfaController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private readonly AuthService $authService,
        private readonly MfaService $mfaService,
        private readonly OtpService $otpService,

    ) {}

    /**
     * Send OTP via email.
     */
    public function send(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! $this->mfaService->isEnabled()) {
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
     */
    public function verify(VerifyRequest $request): JsonResponse
    {
        $user = $request->user();

        // 使用者被停用、未到啟用日期、已過終止日期
        $restriction = $this->authService->findLoginRestriction($user);

        if (! is_null($restriction)) {
            return $this->apiResponse(
                $restriction,
                $restriction->message(),
                null,
                Response::HTTP_FORBIDDEN
            );
        }

        // 啟用 MFA
        if ($this->mfaService->isEnabled()) {
            $validated = $request->safe();

            // otp 驗證失敗
            if (! $this->otpService->verify($user, $validated['otp'])) {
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
