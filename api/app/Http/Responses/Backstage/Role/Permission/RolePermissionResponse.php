<?php

namespace App\Http\Responses\Backstage\Role\Permission;

use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Role
 */
class RolePermissionResponse extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'permission_ids' => $this->permissions->pluck('id')->sort()->values(),
        ];
    }
}
