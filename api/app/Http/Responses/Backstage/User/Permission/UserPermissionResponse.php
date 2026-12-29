<?php

namespace App\Http\Responses\Backstage\User\Permission;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin User
 */
class UserPermissionResponse extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'role_ids' => $this->roles->pluck('id')->sort()->values(),
            // 自選的權限
            'permission_ids' => $this->permissions->pluck('id')->sort()->values(),
            // 啟用中的角色帶來的權限
            'role_permission_ids' => $this->getPermissionsViaRoles()->pluck('id')->sort()->values(),
        ];
    }
}
