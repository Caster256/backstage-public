<?php

namespace App\Http\Responses\Backstage\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResponse extends JsonResource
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
            'account' => $this->account,
            'name' => $this->name,
            'gender' => is_null($this->gender) ? null : [
                'key' => $this->gender->value,
                'name' => $this->gender->name(),
            ],
            'birth' => $this->birth?->toDateString(),
            'enable_date' => $this->enable_date?->toDateString(),
            'disable_date' => $this->disable_date?->toDateString(),
            'is_enabled' => $this->is_enabled,
            'is_super_admin' => $this->is_super_admin,
            'remark' => $this->remark,
        ];
    }
}
