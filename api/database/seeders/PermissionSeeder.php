<?php

namespace Database\Seeders;

use App\Enums\Permission\ActionName;
use App\Enums\Permission\FunctionName;
use App\Models\Permission;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissionNames = [
            ActionName::CREATE->value => [
                FunctionName::USER->value,
                FunctionName::ROLE->value,
            ],
            ActionName::UPDATE->value => [
                FunctionName::USER->value,
                FunctionName::ROLE->value,
            ],
            ActionName::DELETE->value => [
                FunctionName::ROLE->value,
            ],
        ];

        $currentPermissions = collect();
        foreach ($permissionNames as $actionName => $functionNames) {
            foreach ($functionNames as $functionName) {
                $currentPermissions->push([
                    'name' => "$actionName $functionName",
                    'guard_name' => 'api',
                ]);
            }
        }

        // get existing permissions (exclude view permissions)
        $existingPermissions = Permission::ignoreMenu()
            ->where('guard_name', 'api')
            ->get();
       $existingPermissionNames = $existingPermissions->pluck('name');
        $currentPermissionNames = $currentPermissions->pluck('name');
        $unusedPermissionNames = $existingPermissionNames->diff($currentPermissionNames);
        $unusedPermissionIds = $existingPermissions->whereIn('name', $unusedPermissionNames)->pluck('id');

        // delete unused permissions
        Permission::destroy($unusedPermissionIds);

        // reset auto increment
        // $permissionTableName = (new Permission)->getTable();
        // DB::statement("DBCC CHECKIDENT ('$permissionTableName', RESEED, 0)");

        // create or update permission
        $currentPermissions->each(function ($permission) {
            Permission::firstOrCreate($permission);
        });
    }
}
