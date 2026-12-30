<?php

namespace App\Http\Controllers\Api\Backstage\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backstage\Auth\Me\UpdateRequest;
use App\Http\Responses\Backstage\Auth\Me\UserResponse;
use App\Services\Backstage\Permission\PermissionService;
use App\Services\Backstage\RateLimiter\RateLimiterService;
use App\Services\Backstage\User\UserService;
use App\Traits\Http\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class MeController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private readonly PermissionService $permissionService,
        private readonly UserService $userService,
    ) {}

    /**
     * 登入者的個人資料
     */
    public function show(Request $request): JsonResponse
    {
        return $this->okResponse(UserResponse::make($request->user()));
    }

    /**
     * 修改登入者的個人資料，有填寫密碼時一併變更密碼並註銷所有 token
     */
    public function update(UpdateRequest $request): JsonResponse
    {
        $user = $request->user();
        $validated = $request->safe()->collect();

        if (filled($validated->get('password'))) {
            $rateLimiter = RateLimiterService::make(
                "backstage_update_password:{$user->id}",
                config('rate-limiter.backstage.update_password.max_attempts'),
                config('rate-limiter.backstage.update_password.interval'),
            );

            if ($rateLimiter->hasTooManyAttempts()) {
                return $this->tooManyAttemptsResponse($rateLimiter->getHeaders());
            }

            $rateLimiter->incrementAttempts();

            if (! $user->validateForPassportPasswordGrant($validated['current_password'])) {
                throw ValidationException::withMessages([
                    'current_password' => __('validation.current_password'),
                ]);
            }

            $rateLimiter->clearAttempts();
        }

        return $this->okResponse(UserResponse::make($this->userService->update($user, $validated)));
    }

    /**
     * 登入者擁有的權限
     */
    public function permissions(Request $request): JsonResponse
    {
        $user = $request->user();

        return $this->okResponse([
            'is_super_admin' => $user->is_super_admin,
            'permissions' => $this->permissionService->abilities($user),
        ]);
    }
}
