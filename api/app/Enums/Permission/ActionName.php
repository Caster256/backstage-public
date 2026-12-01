<?php

namespace App\Enums\Permission;

use Illuminate\Support\Collection;

enum ActionName: string
{
    case VIEW = 'view';
    case CREATE = 'create';
    case UPDATE = 'update';
    case DELETE = 'delete';

    /**
     * 取得指定名稱
     *
     * @return string
     */
    public function name(): string
    {
        return match ($this) {
            self::VIEW => '檢視',
            self::CREATE => '新增',
            self::UPDATE => '編輯',
            self::DELETE => '刪除',
        };
    }

    /**
     * Get values.
     *
     * @return \Illuminate\Support\Collection
     */
    public static function values(): Collection
    {
        return collect(self::cases())->pluck('value');
    }

    /**
     * Get names.
     *
     * @return \Illuminate\Support\Collection
     */
    public static function names(): Collection
    {
        return collect(self::cases())->map(fn ($enum) => $enum->name());
    }
}
