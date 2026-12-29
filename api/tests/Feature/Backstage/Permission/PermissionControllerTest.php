<?php

use App\Enums\Passport\Scope;
use App\Models\Permission;
use App\Models\User;
use Laravel\Passport\Passport;

use function Pest\Laravel\getJson;

describe('access', function () {
    it('returns 401 when no token is provided', function () {
        getJson('/api/backstage/permissions')
            ->assertUnauthorized()
            ->assertExactJson(['status' => 401, 'message' => 'Unauthenticated.']);
    });

    it('returns 403 when the user cannot create or update roles or update users', function (array $permissions) {
        $permissions === []
            ? Passport::actingAs(User::factory()->create(), [Scope::ALL->value])
            : actingAsUserWithPermission(...$permissions);

        getJson('/api/backstage/permissions')
            ->assertForbidden()
            ->assertJsonPath('status', 403);
    })->with([
        'no permission' => [[]],
        'only the role view permission' => [['view backstage menu role']],
    ]);

    it('lists the permissions when the user can create or update roles or update users', function (string $permission) {
        actingAsUserWithPermission($permission);

        getJson('/api/backstage/permissions')->assertOk();
    })->with([
        'create role',
        'update role',
        'update user',
    ]);
});

describe('index', function () {
    it('lists the actions once and groups the permissions by menu in menu order', function () {
        actingAsSuperAdmin();

        getJson('/api/backstage/permissions')
            ->assertOk()
            ->assertExactJson([
                'status' => 200,
                'message' => 'Success.',
                'result' => [
                    'actions' => [
                        ['key' => 'view', 'name' => '檢視'],
                        ['key' => 'create', 'name' => '新增'],
                        ['key' => 'update', 'name' => '編輯'],
                        ['key' => 'delete', 'name' => '刪除'],
                    ],
                    'groups' => [
                        [
                            'key' => 'backstage menu system',
                            'name' => '系統管理',
                            'depth' => 0,
                            'parent_key' => null,
                            'permissions' => [
                                'view' => permissionId('view backstage menu system'),
                                'create' => null,
                                'update' => null,
                                'delete' => null,
                            ],
                        ],
                        [
                            'key' => 'backstage menu access log',
                            'name' => '訪問紀錄',
                            'depth' => 1,
                            'parent_key' => 'backstage menu system',
                            'permissions' => [
                                'view' => permissionId('view backstage menu access log'),
                                'create' => null,
                                'update' => null,
                                'delete' => null,
                            ],
                        ],
                        [
                            'key' => 'backstage menu basic data',
                            'name' => '基本資料管理',
                            'depth' => 1,
                            'parent_key' => 'backstage menu system',
                            'permissions' => [
                                'view' => permissionId('view backstage menu basic data'),
                                'create' => null,
                                'update' => null,
                                'delete' => null,
                            ],
                        ],
                        [
                            'key' => 'backstage menu user',
                            'name' => '帳號管理',
                            'depth' => 2,
                            'parent_key' => 'backstage menu basic data',
                            'permissions' => [
                                'view' => permissionId('view backstage menu user'),
                                'create' => permissionId('create user'),
                                'update' => permissionId('update user'),
                                'delete' => null,
                            ],
                        ],
                        [
                            'key' => 'backstage menu role',
                            'name' => '角色管理',
                            'depth' => 2,
                            'parent_key' => 'backstage menu basic data',
                            'permissions' => [
                                'view' => permissionId('view backstage menu role'),
                                'create' => permissionId('create role'),
                                'update' => permissionId('update role'),
                                'delete' => permissionId('delete role'),
                            ],
                        ],
                    ],
                ],
            ]);
    });

    it('includes a newly added permission without code changes', function () {
        actingAsSuperAdmin();
        $permission = Permission::create(['name' => 'delete user', 'guard_name' => 'api']);

        getJson('/api/backstage/permissions')
            ->assertOk()
            ->assertJsonPath('result.groups.3.key', 'backstage menu user')
            ->assertJsonPath('result.groups.3.permissions.delete', $permission->id);
    });

    it('ignores permissions of another guard and names that cannot be parsed', function () {
        actingAsSuperAdmin();
        Permission::create(['name' => 'delete user', 'guard_name' => 'web']);
        Permission::create(['name' => 'export role', 'guard_name' => 'api']);

        getJson('/api/backstage/permissions')
            ->assertOk()
            ->assertJsonPath('result.groups.3.permissions.delete', null)
            ->assertJsonCount(4, 'result.actions')
            ->assertJsonCount(5, 'result.groups');
    });
});
