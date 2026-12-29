<?php

namespace App\Enums\Option;

use App\Http\Responses\Backstage\Option\Index\RoleResponse;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * 共用選項的類型，只要登入就能取得，因此只能放所有登入者都能看的資料
 */
enum Type: string
{
    case ROLE = 'role';

    /**
     * 各類型回傳的欄位
     *
     * @return class-string<JsonResource>
     */
    public function responseClass(): string
    {
        return match ($this) {
            self::ROLE => RoleResponse::class,
        };
    }
}
