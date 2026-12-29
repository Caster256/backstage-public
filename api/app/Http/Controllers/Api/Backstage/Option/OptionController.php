<?php

namespace App\Http\Controllers\Api\Backstage\Option;

use App\Enums\Option\Type;
use App\Http\Controllers\Controller;
use App\Services\Backstage\Option\OptionService;
use App\Traits\Http\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class OptionController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private readonly OptionService $optionService,
    ) {}

    /**
     * 依類型取得選項
     */
    public function index(Type $type): JsonResponse
    {
        return $this->okResponse($type->responseClass()::collection($this->optionService->list($type)));
    }
}
