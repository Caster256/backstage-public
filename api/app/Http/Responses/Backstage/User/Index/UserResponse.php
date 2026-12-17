<?php

namespace App\Http\Responses\Backstage\User\Index;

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
        ];
    }
}
