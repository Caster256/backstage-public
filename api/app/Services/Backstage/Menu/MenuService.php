<?php

namespace App\Services\Backstage\Menu;

use App\Enums\Menu\Type;
use App\Models\MenuItem;
use App\Models\User;
use Kalnoy\Nestedset\Collection;

class MenuService
{
    /**
     * 使用者可看到的後台選單，以樹狀結構回傳
     *
     * @return Collection<int, MenuItem>
     */
    public function tree(User $user): Collection
    {
        return MenuItem::scoped(['menu_id' => Type::BACKSTAGE])
            ->with('permission:id,name')
            ->where('is_enabled', true)
            ->where('is_show', true)
            ->defaultOrder()
            ->get()
            ->filter(fn (MenuItem $menuItem) => $this->isVisible($menuItem, $user))
            // 指定根節點為 null，上層被過濾時子選單一併隱藏，否則套件會把子選單移到最上層
            ->toTree(null);
    }

    /**
     * 未設定權限的選單所有登入者可見，設定的權限已不存在時則不顯示
     */
    private function isVisible(MenuItem $menuItem, User $user): bool
    {
        if (is_null($menuItem->permission_id)) {
            return true;
        }

        return ! is_null($menuItem->permission) && $user->can($menuItem->permission->name);
    }
}
