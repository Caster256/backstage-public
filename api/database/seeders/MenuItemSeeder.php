<?php

namespace Database\Seeders;

use App\Enums\Menu\Type;
use App\Enums\Permission\ActionName;
use App\Enums\Permission\FunctionName;
use App\Models\MenuItem;
use App\Models\Permission;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class MenuItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $functionNames = collect([
            FunctionName::menuValues(),
        ])->flatten();

        $menuItem = MenuItem::scoped([
            'menu_id' => Type::BACKSTAGE,
        ]);

        // delete menu items
        $menuItem->delete();

        // reset auto increment
        // $menuItemTableName = (new MenuItem)->getTable();
        // DB::statement("DBCC CHECKIDENT ('$menuItemTableName', RESEED, 0)");

        $viewActionName = ActionName::VIEW->value;
        $payrollMenuName = Type::BACKSTAGE->name();
        $viewPermissionNamePrefix = "{$viewActionName} {$payrollMenuName} menu ";

        $currentPermissions = collect();
        foreach ($functionNames as $functionName) {
            $currentPermissions->push([
                'name' => "{$viewActionName} {$functionName}",
                'guard_name' => 'api',
            ]);
        }

        // get existing menu permissions
        $existingPermissions = Permission::where('name', 'LIKE', "{$viewPermissionNamePrefix}%")
            ->where('guard_name', 'api')
            ->get();

        $existingPermissionNames = $existingPermissions->pluck('name');
        $currentPermissionNames = $currentPermissions->pluck('name');
        $unusedPermissionNames = $existingPermissionNames->diff($currentPermissionNames);
        $unusedPermissionIds = $existingPermissions->whereIn('name', $unusedPermissionNames)->pluck('id');

        // delete unused permissions
        Permission::destroy($unusedPermissionIds);

        // create or update permission
        $currentPermissions->each(function ($permission) {
            Permission::firstOrCreate($permission);
        });

        // get existing menu permissions
        $existingPermissions = Permission::where('name', 'LIKE', "{$viewPermissionNamePrefix}%")
            ->where('guard_name', 'api')
            ->get();

        $permissionIds = [];
        foreach ($functionNames as $functionName) {
            $permissionIds[$functionName] = $existingPermissions->firstWhere('name', "{$viewActionName} {$functionName}")->id;
        }

        // rebuild menu item tree
        $menuItem->rebuildTree([
            [
                'menu_id' => Type::BACKSTAGE,
                'permission_id' => $permissionIds[FunctionName::BACKSTAGE_MENU_SYSTEM->value],
                'name' => FunctionName::BACKSTAGE_MENU_SYSTEM->menuName(),
                'icon' => null,
                'key' => null,
                'url' => null,
                'is_external' => false,
                'is_new_page' => false,
                'is_show' => true,
                'is_enabled' => true,
                'children' => [
                    [
                        'menu_id' => Type::BACKSTAGE,
                        'permission_id' => $permissionIds[FunctionName::BACKSTAGE_MENU_ACCESS_LOG->value],
                        'name' => FunctionName::BACKSTAGE_MENU_ACCESS_LOG->menuName(),
                        'icon' => 'ScrollText',
                        'key' => 'ACCESS-LOG',
                        'url' => null,
                        'is_external' => false,
                        'is_new_page' => false,
                        'is_show' => true,
                        'is_enabled' => true,
                        'children' => [],
                    ],
                    [
                        'menu_id' => Type::BACKSTAGE,
                        'permission_id' => $permissionIds[FunctionName::BACKSTAGE_MENU_BASIC_DATA->value],
                        'name' => FunctionName::BACKSTAGE_MENU_BASIC_DATA->menuName(),
                        'icon' => 'Briefcase',
                        'key' => null,
                        'url' => null,
                        'is_external' => false,
                        'is_new_page' => false,
                        'is_show' => true,
                        'is_enabled' => true,
                        'children' => [
                            [
                                'menu_id' => Type::BACKSTAGE,
                                'permission_id' => $permissionIds[FunctionName::BACKSTAGE_MENU_USER->value],
                                'name' => FunctionName::BACKSTAGE_MENU_USER->menuName(),
                                'icon' => 'Users',
                                'key' => 'USER',
                                'url' => null,
                                'is_external' => false,
                                'is_new_page' => false,
                                'is_show' => true,
                                'is_enabled' => true,
                                'children' => [],
                            ],
                            [
                                'menu_id' => Type::BACKSTAGE,
                                'permission_id' => $permissionIds[FunctionName::BACKSTAGE_MENU_ROLE->value],
                                'name' => FunctionName::BACKSTAGE_MENU_ROLE->menuName(),
                                'icon' => 'UserCheck',
                                'key' => 'ROLE',
                                'url' => null,
                                'is_external' => false,
                                'is_new_page' => false,
                                'is_show' => true,
                                'is_enabled' => true,
                                'children' => [],
                            ],
                        ],
                    ],
                ],
            ],
        ]);
    }
}
