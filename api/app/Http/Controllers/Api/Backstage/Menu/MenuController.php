<?php

namespace App\Http\Controllers\Api\Backstage\Menu;

use App\Http\Controllers\Controller;
use App\Http\Responses\Backstage\Menu\Index\MenuItemResponse;
use App\Services\Backstage\Menu\MenuService;
use App\Traits\Http\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private readonly MenuService $menuService,
    ) {}

    /**
     * 登入者可看到的後台選單
     */
    public function index(Request $request): JsonResponse
    {
        return $this->okResponse(MenuItemResponse::collection($this->menuService->tree($request->user())));
    }
}
