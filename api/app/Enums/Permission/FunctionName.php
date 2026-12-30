<?php

namespace App\Enums\Permission;

use Illuminate\Support\Collection;

enum FunctionName: string
{
    /**
     * 後台頁籤第一層
     */
    case BACKSTAGE_MENU_SYSTEM = 'backstage menu system';
    case BACKSTAGE_MENU_BASIC_DATA = 'backstage menu basic data';
    case BACKSTAGE_MENU_ACCESS_LOG = 'backstage menu access log';
    case BACKSTAGE_MENU_USER = 'backstage menu user';
    case BACKSTAGE_MENU_ROLE = 'backstage menu role';

    /**
     * 頁籤其他層
     */
    case USER = 'user';
    case ROLE = 'role';

    /**
     * menu 的名稱
     */
    public function menuName(): string
    {
        return match ($this) {
            self::BACKSTAGE_MENU_SYSTEM => '系統管理',
            self::BACKSTAGE_MENU_BASIC_DATA => '基本資料管理',
            self::BACKSTAGE_MENU_ACCESS_LOG => '訪問紀錄',
            self::BACKSTAGE_MENU_USER => '帳號管理',
            self::BACKSTAGE_MENU_ROLE => '角色管理',
            default => ''
        };
    }

    /**
     * 取得所屬的後台頁籤 case，作為權限分組的依據，頁籤本身回傳自己
     */
    public function toMenu(): self
    {
        return match ($this) {
            self::USER => self::BACKSTAGE_MENU_USER,
            self::ROLE => self::BACKSTAGE_MENU_ROLE,
            default => $this,
        };
    }

    /**
     * 所屬頁籤的代碼，供前端判斷權限，例如 view backstage menu user 與 create user 都是 user
     */
    public function key(): string
    {
        return str($this->toMenu()->value)
            ->after('backstage menu ')
            ->replace(' ', '_')
            ->toString();
    }

    /**
     * Get menu values.
     */
    public static function menuValues(): Collection
    {
        return collect(self::cases())
            ->filter(fn ($case) => str($case->name)->startsWith('BACKSTAGE_MENU'))
            ->pluck('value');
    }

    /**
     * Get item values.
     */
    public static function itemValues(): Collection
    {
        return collect(self::cases())
            ->filter(fn ($case) => ! str($case->name)->startsWith('BACKSTAGE_MENU'))
            ->pluck('value');
    }
}
