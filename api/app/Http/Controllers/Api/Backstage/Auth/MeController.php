<?php

namespace App\Http\Controllers\Api\Backstage\Auth;

use App\Http\Controllers\Controller;
use App\Http\Responses\Backstage\Auth\Me\UserResponse;
use App\Services\Backstage\Permission\PermissionService;
use App\Traits\Http\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MeController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private readonly PermissionService $permissionService,
    ) {}

    /**
     * 登入者的個人資料
     */
    public function show(Request $request): JsonResponse
    {
        return $this->okResponse(UserResponse::make($request->user()));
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
