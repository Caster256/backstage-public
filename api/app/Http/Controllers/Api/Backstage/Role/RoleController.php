<?php

namespace App\Http\Controllers\Api\Backstage\Role;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backstage\Role\IndexRequest;
use App\Http\Requests\Backstage\Role\StoreRequest;
use App\Http\Requests\Backstage\Role\UpdateRequest;
use App\Http\Responses\Backstage\Role\Index\RoleResponse as IndexRoleResponse;
use App\Http\Responses\Backstage\Role\Permission\RolePermissionResponse;
use App\Http\Responses\Backstage\Role\RoleResponse;
use App\Models\Role;
use App\Services\Backstage\Role\RoleService;
use App\Traits\Http\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class RoleController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private readonly RoleService $roleService,
    ) {}

    /**
     * 角色列表
     */
    public function index(IndexRequest $request): JsonResponse
    {
        $roles = $this->roleService->list();

        return $this->okResponse([
            'data' => IndexRoleResponse::collection($roles->items()),
            'meta' => [
                'current_page' => $roles->currentPage(),
                'per_page' => $roles->perPage(),
                'total' => $roles->total(),
                'last_page' => $roles->lastPage(),
            ],
        ]);
    }

    /**
     * 單筆角色
     */
    public function show(Role $role): JsonResponse
    {
        return $this->okResponse(RoleResponse::make($role->load('permissions')));
    }

    /**
     * 各角色的權限對照
     */
    public function permissions(): JsonResponse
    {
        return $this->okResponse(RolePermissionResponse::collection($this->roleService->listWithPermissions()));
    }

    /**
     * 新增角色
     */
    public function store(StoreRequest $request): JsonResponse
    {
        $role = $this->roleService->create($request->safe()->collect());

        return $this->createdResponse(RoleResponse::make($role));
    }

    /**
     * 修改角色
     */
    public function update(UpdateRequest $request, Role $role): JsonResponse
    {
        $role = $this->roleService->update($role, $request->safe()->collect());

        return $this->okResponse(RoleResponse::make($role));
    }

    /**
     * 刪除角色，已指派給使用者時回傳 ROLE_IS_IN_USE
     */
    public function destroy(Role $role): JsonResponse
    {
        $failureStatus = $this->roleService->delete($role);

        if (! is_null($failureStatus)) {
            return $this->apiResponse(
                $failureStatus,
                $failureStatus->message(),
                null,
                Response::HTTP_CONFLICT,
            );
        }

        return $this->noContentResponse();
    }
}
