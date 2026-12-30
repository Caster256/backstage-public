<?php

namespace App\Services\Backstage\Permission;

use App\Enums\Menu\Type;
use App\Enums\Permission\ActionName;
use App\Enums\Permission\FunctionName;
use App\Models\MenuItem;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class PermissionService
{
    /**
     * 權限的授權位置
     */
    public const GUARD_NAME = 'api';

    /**
     * 依後台選單分組的權限，順序與選單相同
     *
     * 權限名稱的格式為 "<action> <function>"，function 透過 FunctionName::toMenu() 歸到所屬的頁籤。
     *
     * @return Collection<int, array{key: string, name: string, depth: int, parent_key: string|null, permissions: array<string, int|null>}>
     */
    public function groups(): Collection
    {
        $permissionIds = $this->permissionIdsByMenu();

        $menuItems = MenuItem::scoped(['menu_id' => Type::BACKSTAGE])
            ->withDepth()
            ->with('permission:id,name')
            ->defaultOrder()
            ->get(['id', 'permission_id', 'parent_id', 'lft', 'rgt', 'menu_id']);

        $menuKeys = $menuItems->mapWithKeys(fn (MenuItem $menuItem) => [
            $menuItem->id => $this->parse($menuItem->permission?->name)?->function->toMenu(),
        ]);

        return $menuItems
            ->filter(fn (MenuItem $menuItem) => ! is_null($menuKeys[$menuItem->id]))
            ->map(function (MenuItem $menuItem) use ($menuKeys, $permissionIds) {
                $menu = $menuKeys[$menuItem->id];

                return [
                    'key' => $menu->value,
                    'name' => $menu->menuName(),
                    'depth' => $menuItem->depth,
                    'parent_key' => $menuKeys->get($menuItem->parent_id)?->value,
                    'permissions' => ActionName::values()
                        ->mapWithKeys(fn (string $action) => [
                            $action => $permissionIds->get($menu->value)?->get($action),
                        ])
                        ->all(),
                ];
            })
            ->values();
    }

    /**
     * 使用者在各功能擁有的動作，固定列出所有功能與動作，超級管理員不受權限限制因此回傳 null
     *
     * @return array<string, array<string, bool>>|null
     */
    public function abilities(User $user): ?array
    {
        if ($user->is_super_admin) {
            return null;
        }

        $granted = $user->getAllPermissions()
            ->map(fn (Permission $permission) => $this->parse($permission->name))
            ->filter()
            ->map(fn (object $parsed) => "{$parsed->function->key()}.{$parsed->action->value}");

        return collect(FunctionName::cases())
            ->map(fn (FunctionName $function) => $function->key())
            ->unique()
            ->mapWithKeys(fn (string $key) => [
                $key => ActionName::values()
                    ->mapWithKeys(fn (string $action) => [$action => $granted->contains("{$key}.{$action}")])
                    ->all(),
            ])
            ->all();
    }

    /**
     * 找出缺少檢視權限的分組
     *
     * 分組內有任何一個權限被選取時，該分組與所有上層分組的檢視權限都必須被選取。
     *
     * @param  Collection<int, int>  $selectedIds
     * @return Collection<int, array{key: string, name: string, depth: int, parent_key: string|null, permissions: array<string, int|null>}>
     */
    public function groupsMissingView(Collection $selectedIds): Collection
    {
        $groups = $this->groups()->keyBy('key');
        $view = ActionName::VIEW->value;

        $required = collect();

        foreach ($groups as $group) {
            $isSelected = collect($group['permissions'])
                ->filter()
                ->intersect($selectedIds)
                ->isNotEmpty();

            if (! $isSelected) {
                continue;
            }

            // 該分組與所有上層分組都需要檢視權限
            $current = $group;

            while (! is_null($current)) {
                $required->put($current['key'], $current);
                $current = $groups->get($current['parent_key']);
            }
        }

        return $required
            ->filter(fn (array $group) => ! is_null($group['permissions'][$view])
                && ! $selectedIds->contains($group['permissions'][$view]))
            ->sortBy(fn (array $group) => $groups->keys()->search($group['key']))
            ->values();
    }

    /**
     * 取得權限 id，以「頁籤 → 動作」分組
     *
     * @return Collection<string, Collection<string, int>>
     */
    private function permissionIdsByMenu(): Collection
    {
        return Permission::query()
            ->where('guard_name', self::GUARD_NAME)
            ->get(['id', 'name'])
            ->map(fn (Permission $permission) => [
                'id' => $permission->id,
                'parsed' => $this->parse($permission->name),
            ])
            ->filter(fn (array $permission) => ! is_null($permission['parsed']))
            ->groupBy(fn (array $permission) => $permission['parsed']->function->toMenu()->value)
            ->map(fn (Collection $permissions) => $permissions->mapWithKeys(fn (array $permission) => [
                $permission['parsed']->action->value => $permission['id'],
            ]));
    }

    /**
     * 將權限名稱拆成動作與功能，格式不符時回傳 null
     *
     * @return object{action: ActionName, function: FunctionName}|null
     */
    private function parse(?string $permissionName): ?object
    {
        if (is_null($permissionName)) {
            return null;
        }

        $action = ActionName::tryFrom(Str::before($permissionName, ' '));
        $function = FunctionName::tryFrom(Str::after($permissionName, ' '));

        if (is_null($action) || is_null($function)) {
            return null;
        }

        return (object) [
            'action' => $action,
            'function' => $function,
        ];
    }
}
