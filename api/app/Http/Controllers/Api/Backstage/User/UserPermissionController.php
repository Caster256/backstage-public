<?php

namespace App\Http\Controllers\Api\Backstage\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backstage\User\Permission\ShowRequest;
use App\Http\Requests\Backstage\User\Permission\UpdateRequest;
use App\Http\Responses\Backstage\User\Permission\UserPermissionResponse;
use App\Models\User;
use App\Services\Backstage\User\UserPermissionService;
use App\Traits\Http\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class UserPermissionController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private readonly UserPermissionService $userPermissionService,
    ) {}

    /**
     * 帳號綁定的角色與權限
     */
    public function show(ShowRequest $request, User $user): JsonResponse
    {
        return $this->okResponse(UserPermissionResponse::make($this->userPermissionService->load($user)));
    }

    /**
     * 綁定角色與自選權限
     */
    public function update(UpdateRequest $request, User $user): JsonResponse
    {
        $user = $this->userPermissionService->update($user, $request->roleIds(), $request->permissionIds());

        return $this->okResponse(UserPermissionResponse::make($user));
    }
}
