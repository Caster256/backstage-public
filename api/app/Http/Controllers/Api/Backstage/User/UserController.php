<?php

namespace App\Http\Controllers\Api\Backstage\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backstage\User\IndexRequest;
use App\Http\Requests\Backstage\User\StoreRequest;
use App\Http\Requests\Backstage\User\UpdateRequest;
use App\Http\Responses\Backstage\User\Index\UserResponse as IndexUserResponse;
use App\Http\Responses\Backstage\User\UserResponse;
use App\Models\User;
use App\Services\Backstage\User\UserService;
use App\Traits\Http\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private readonly UserService $userService,
    ) {}

    /**
     * 使用者列表
     */
    public function index(IndexRequest $request): JsonResponse
    {
        $users = $this->userService->list();

        return $this->okResponse([
            'data' => IndexUserResponse::collection($users->items()),
            'meta' => [
                'current_page' => $users->currentPage(),
                'per_page' => $users->perPage(),
                'total' => $users->total(),
                'last_page' => $users->lastPage(),
            ],
        ]);
    }

    /**
     * 單筆使用者
     */
    public function show(User $user): JsonResponse
    {
        return $this->okResponse(UserResponse::make($user));
    }

    /**
     * 新增使用者
     */
    public function store(StoreRequest $request): JsonResponse
    {
        $user = $this->userService->create($request->safe()->collect());

        return $this->createdResponse(UserResponse::make($user));
    }

    /**
     * 修改使用者
     */
    public function update(UpdateRequest $request, User $user): JsonResponse
    {
        $user = $this->userService->update($user, $request->safe()->collect());

        return $this->okResponse(UserResponse::make($user));
    }
}
