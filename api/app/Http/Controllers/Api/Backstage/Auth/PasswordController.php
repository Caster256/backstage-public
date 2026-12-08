<?php

namespace App\Http\Controllers\Api\Backstage\Auth;

use App\Enums\Http\ResponseStatus;
use App\Enums\Verification\Method as VerificationMethod;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Backstage\Auth\Password\ForgotRequest;
use App\Http\Requests\Api\Backstage\Auth\Password\ResetRequest;
use App\Notifications\Auth\ResetPasswordNotification;
use App\Services\Api\Instrument\Api\Auth\OtpService;
use App\Services\Api\Instrument\Api\User\UserService;
use App\Traits\Http\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class PasswordController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private readonly UserService $userService,
        private readonly OtpService  $otpService,
    ) {
    }

    /**
     * 忘記密碼
     *
     * @param \App\Http\Requests\Api\Backstage\Auth\Password\ForgotRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function forgot(ForgotRequest $request) : JsonResponse
    {
        $validated = $request->safe()->all();

        $user = $this->userService->findByAccount($validated['account']);

        // 找不到使用者
        if (is_null($user)) {
            return $this->apiResponse(
                ResponseStatus::USER_NOT_FOUND,
                ResponseStatus::USER_NOT_FOUND->message(),
                null,
                Response::HTTP_NOT_FOUND
            );
        }

        // 產生 otp
        $otp = $this->otpService->generate($user);

        // 重設密碼通知
        $user->notify(new ResetPasswordNotification(
            VerificationMethod::EMAIL,
            $otp,
            $this->otpService->getExpiresInMinutes()
        ));

        return $this->noContentResponse();
    }

    /**
     * 重設密碼
     *
     * @param \App\Http\Requests\Api\Backstage\Auth\Password\ResetRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function reset(ResetRequest $request) : JsonResponse
    {
        $validated = $request->safe();

        $user = $this->userService->findByAccount($validated['account']);

        // 找不到使用者
        if (is_null($user)) {
            return $this->apiResponse(
                ResponseStatus::USER_NOT_FOUND,
                ResponseStatus::USER_NOT_FOUND->message(),
                null,
                Response::HTTP_NOT_FOUND
            );
        }

        // otp 驗證失敗
        if (! $this->otpService->verify($user, $validated['otp'])) {
            return $this->apiResponse(
                ResponseStatus::INVALID_OTP,
                ResponseStatus::INVALID_OTP->message(),
                null,
                Response::HTTP_BAD_REQUEST
            );
        }

        // 更新密碼
        $this->userService->updatePassword($user, $validated['password']);

        return $this->noContentResponse();
    }
}
