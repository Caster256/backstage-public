<?php

namespace App\Http\Controllers\Api\Backstage\Permission;

use App\Enums\Permission\ActionName;
use App\Http\Controllers\Controller;
use App\Http\Responses\Backstage\Permission\Index\ActionResponse;
use App\Http\Responses\Backstage\Permission\Index\PermissionGroupResponse;
use App\Services\Backstage\Permission\PermissionService;
use App\Traits\Http\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class PermissionController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private readonly PermissionService $permissionService,
    ) {}

    /**
     * 可綁定的權限清單，依後台選單分組
     */
    public function index(): JsonResponse
    {
        return $this->okResponse([
            'actions' => ActionResponse::collection(ActionName::cases()),
            'groups' => PermissionGroupResponse::collection($this->permissionService->groups()),
        ]);
    }
}
