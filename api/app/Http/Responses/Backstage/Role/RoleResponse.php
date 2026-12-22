<?php

namespace App\Http\Responses\Backstage\Role;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoleResponse extends JsonResource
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
            'name' => $this->name,
            'code' => $this->code,
            'remarks' => $this->remarks,
            'is_enabled' => $this->is_enabled,
            'permission_ids' => $this->whenLoaded(
                'permissions',
                fn () => $this->permissions->pluck('id')->sort()->values(),
            ),
        ];
    }
}
