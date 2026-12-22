<?php

namespace App\Http\Responses\Backstage\Permission\Index;

use App\Enums\Permission\ActionName;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin ActionName
 */
class ActionResponse extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'key' => $this->value,
            'name' => $this->name(),
        ];
    }
}
