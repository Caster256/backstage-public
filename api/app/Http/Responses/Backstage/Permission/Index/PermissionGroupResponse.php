<?php

namespace App\Http\Responses\Backstage\Permission\Index;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property array{key: string, name: string, depth: int, parent_key: string|null, permissions: array<string, int|null>} $resource
 */
class PermissionGroupResponse extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'key' => $this->resource['key'],
            'name' => $this->resource['name'],
            'depth' => $this->resource['depth'],
            'parent_key' => $this->resource['parent_key'],
            'permissions' => $this->resource['permissions'],
        ];
    }
}
