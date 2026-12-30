<?php

namespace App\Http\Responses\Backstage\Menu\Index;

use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin MenuItem
 */
class MenuItemResponse extends JsonResource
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
            'icon' => $this->icon,
            'key' => $this->key,
            'url' => $this->url,
            'is_external' => $this->is_external,
            'is_new_page' => $this->is_new_page,
            'children' => self::collection($this->children),
        ];
    }
}
