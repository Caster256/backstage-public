<?php

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Laravel\Passport\Passport;

use function Pest\Laravel\getJson;
use function Pest\Laravel\putJson;

const USER_MENU_VIEWS = [
    'view backstage menu system',
    'view backstage menu basic data',
    'view backstage menu user',
];

/**
 * @param  array<int, string>  $names
 * @return array<int, int>
 */
function permissionIds(array $names): array
{
    return collect($names)->map(permissionId(...))->sort()->values()->all();
}

/**
 * @param  array<int, string>  $permissions
 */
function roleWithPermissions(array $permissions, array $attributes = []): Role
{
    return Role::factory()
        ->create($attributes)
        ->givePermissionTo(Permission::whereKey(permissionIds($permissions))->get());
}

function bindingUrl(User $user): string
{
    return "/api/backstage/users/{$user->id}/permissions";
}

describe('access', function () {
    it('returns 401 when no token is provided', function (string $method) {
        $this->json($method, bindingUrl(User::factory()->create()))->assertUnauthorized();
    })->with(['GET', 'PUT']);

    it('returns 403 when the user can only view users', function (string $method) {
        actingAsUserWithPermission('view backstage menu user');

        $this->json($method, bindingUrl(User::factory()->create()), ['role_ids' => [], 'permission_ids' => []])
            ->assertForbidden();
    })->with(['GET', 'PUT']);

    it('returns 403 when a regular user accesses a super admin', function (string $method) {
        actingAsUserWithPermission('update user');

        $this->json($method, bindingUrl(User::factory()->superAdmin()->create()), ['role_ids' => [], 'permission_ids' => []])
            ->assertForbidden();
    })->with(['GET', 'PUT']);

    it('returns 404 when the user does not exist', function () {
        actingAsSuperAdmin();

        getJson('/api/backstage/users/'.(User::max('id') + 1000).'/permissions')->assertNotFound();
    });
});

describe('show', function () {
    it('separates the self-selected permissions from the ones granted by enabled roles', function () {
        actingAsUserWithPermission('update user');
        $enabled = roleWithPermissions(USER_MENU_VIEWS);
        $disabled = roleWithPermissions(['delete role'], ['is_enabled' => false]);
        $user = User::factory()->create()->assignRole($enabled, $disabled)->givePermissionTo('create user');

        getJson(bindingUrl($user))
            ->assertOk()
            ->assertExactJson([
                'status' => 200,
                'message' => 'Success.',
                'result' => [
                    'role_ids' => [$enabled->id, $disabled->id],
                    'permission_ids' => permissionIds(['create user']),
                    'role_permission_ids' => permissionIds(USER_MENU_VIEWS),
                ],
            ]);
    });
});

describe('update', function () {
    it('replaces the bindings and drops permissions already granted by the roles', function () {
        actingAsSuperAdmin();
        $oldRole = roleWithPermissions(['view backstage menu system']);
        $role = roleWithPermissions(USER_MENU_VIEWS);
        $user = User::factory()->create()->assignRole($oldRole)->givePermissionTo('delete role');

        putJson(bindingUrl($user), [
            'role_ids' => [$role->id],
            'permission_ids' => permissionIds(['view backstage menu user', 'create user']),
        ])
            ->assertOk()
            ->assertJsonPath('result', [
                'role_ids' => [$role->id],
                'permission_ids' => permissionIds(['create user']),
                'role_permission_ids' => permissionIds(USER_MENU_VIEWS),
            ]);

        $user = User::find($user->id);
        expect($user->can('create user'))->toBeTrue()
            ->and($user->can('view backstage menu user'))->toBeTrue()
            ->and($user->can('delete role'))->toBeFalse();
    });

    it('clears the bindings when both lists are empty', function () {
        actingAsSuperAdmin();
        $user = User::factory()->create()
            ->assignRole(roleWithPermissions(USER_MENU_VIEWS))
            ->givePermissionTo('create user');

        putJson(bindingUrl($user), ['role_ids' => [], 'permission_ids' => []])
            ->assertOk()
            ->assertJsonPath('result', ['role_ids' => [], 'permission_ids' => [], 'role_permission_ids' => []]);
    });

    it('requires both lists', function () {
        actingAsSuperAdmin();

        $response = putJson(bindingUrl(User::factory()->create()), [])->assertUnprocessable();

        expect(array_keys($response->json('result')))->toBe(['role_ids', 'permission_ids']);
    });

    it('rejects malformed, duplicated and unknown ids', function (Closure $payload, string $field) {
        actingAsSuperAdmin();

        $response = putJson(bindingUrl(User::factory()->create()), [
            'role_ids' => [],
            'permission_ids' => [],
            ...$payload(),
        ])->assertUnprocessable();

        expect($response->json('result'))->toHaveKey($field);
    })->with([
        'roles not an array' => [fn () => ['role_ids' => 'x'], 'role_ids'],
        'role not an integer' => [fn () => ['role_ids' => ['x']], 'role_ids.0'],
        'unknown role' => [fn () => ['role_ids' => [Role::max('id') + 1000]], 'role_ids.0'],
        'duplicated permission' => [fn () => ['permission_ids' => [permissionId('create user'), permissionId('create user')]], 'permission_ids.0'],
        'permission of another guard' => [
            fn () => ['permission_ids' => [Permission::create(['name' => 'create user', 'guard_name' => 'web'])->id]],
            'permission_ids.0',
        ],
    ]);

    it('requires the view permissions across the roles and the self-selected permissions', function () {
        actingAsSuperAdmin();
        $role = roleWithPermissions(['view backstage menu system', 'view backstage menu basic data']);
        $user = User::factory()->create();

        putJson(bindingUrl($user), ['role_ids' => [$role->id], 'permission_ids' => permissionIds(['create user'])])
            ->assertUnprocessable()
            ->assertJsonPath('result', [
                'permission_ids' => ['The permission ids field must include the view permission of 帳號管理.'],
            ]);

        putJson(bindingUrl($user), [
            'role_ids' => [$role->id],
            'permission_ids' => permissionIds(['create user', 'view backstage menu user']),
        ])->assertOk();
    });

    it('does not assign a disabled role but keeps one that is already assigned', function () {
        actingAsSuperAdmin();
        $role = roleWithPermissions(USER_MENU_VIEWS, ['is_enabled' => false]);
        $payload = ['role_ids' => [$role->id], 'permission_ids' => []];

        $response = putJson(bindingUrl(User::factory()->create()), $payload)->assertUnprocessable();
        expect(array_keys($response->json('result')))->toBe(['role_ids']);

        putJson(bindingUrl(User::factory()->create()->assignRole($role)), $payload)
            ->assertOk()
            ->assertJsonPath('result.role_ids', [$role->id])
            ->assertJsonPath('result.role_permission_ids', []);
    });

    it('audits role and permission changes only when something changed', function () {
        config(['audit.console' => true]);
        actingAsSuperAdmin();
        $oldRole = roleWithPermissions(USER_MENU_VIEWS);
        $newRole = roleWithPermissions(USER_MENU_VIEWS);
        $user = User::factory()->create()->assignRole($oldRole);
        $user->audits()->delete();
        $payload = ['role_ids' => [$newRole->id], 'permission_ids' => permissionIds(['create user'])];

        putJson(bindingUrl($user), $payload)->assertOk();
        putJson(bindingUrl($user), $payload)->assertOk();

        $audits = $user->audits()->orderBy('id')->get();
        expect($audits)->toHaveCount(2)
            ->and($audits[0]->old_values['roles'][0])->toMatchArray(['id' => $oldRole->id, 'name' => $oldRole->name])
            ->and($audits[0]->new_values['roles'][0])->toMatchArray(['id' => $newRole->id, 'name' => $newRole->name])
            ->and($audits[1]->old_values['permissions'])->toBe([])
            ->and($audits[1]->new_values['permissions'][0])->toMatchArray(['name' => 'create user']);
    });
});

describe('privilege escalation', function () {
    it('lets a regular user assign roles and permissions within their own', function () {
        actingAsUserWithPermission('update user', ...USER_MENU_VIEWS);
        $role = roleWithPermissions(USER_MENU_VIEWS);

        putJson(bindingUrl(User::factory()->create()), [
            'role_ids' => [$role->id],
            'permission_ids' => permissionIds(['update user']),
        ])->assertOk();
    });

    it('does not let a regular user add or remove what they do not have', function (bool $isBound) {
        actingAsUserWithPermission('update user', ...USER_MENU_VIEWS);
        $role = roleWithPermissions([...USER_MENU_VIEWS, 'create user']);
        $bound = User::factory()->create()->assignRole($role)->givePermissionTo(...USER_MENU_VIEWS, ...['view backstage menu role', 'delete role']);
        $user = $isBound ? $bound : User::factory()->create();

        $response = putJson(bindingUrl($user), $isBound
            ? ['role_ids' => [], 'permission_ids' => []]
            : [
                'role_ids' => [$role->id],
                'permission_ids' => permissionIds(['view backstage menu role', 'delete role']),
            ])->assertUnprocessable();

        expect(array_keys($response->json('result')))->toBe(['role_ids', 'permission_ids'])
            ->and(User::find($user->id)->can('delete role'))->toBe($isBound);
    })->with(['add' => false, 'remove' => true]);

    it('keeps bindings beyond the permissions of the regular user when they are unchanged', function () {
        actingAsUserWithPermission('update user', ...USER_MENU_VIEWS);
        // 自選權限與角色重複，送出時不帶入也不視為移除
        $role = roleWithPermissions([...USER_MENU_VIEWS, 'create user']);
        $user = User::factory()->create()->assignRole($role)->givePermissionTo('create user');

        putJson(bindingUrl($user), ['role_ids' => [$role->id], 'permission_ids' => permissionIds(['update user'])])
            ->assertOk()
            ->assertJsonPath('result.permission_ids', permissionIds(['update user']));
    });

    it('does not let a regular user change their own bindings', function () {
        $actor = actingAsUserWithPermission('update user', ...USER_MENU_VIEWS);
        $role = roleWithPermissions(['view backstage menu system']);

        putJson(bindingUrl($actor), ['role_ids' => [$role->id], 'permission_ids' => permissionIds(['update user', ...USER_MENU_VIEWS])])
            ->assertUnprocessable()
            ->assertJsonPath('result', ['role_ids' => ['You cannot change your own roles.']]);

        expect(User::find($actor->id)->roles)->toBeEmpty();
    });
});

it('does not grant the permissions of a disabled role', function (bool $isEnabled, int $status) {
    $role = roleWithPermissions(['view backstage menu user'], ['is_enabled' => $isEnabled]);
    Passport::actingAs(User::factory()->create()->assignRole($role), ['all']);

    getJson('/api/backstage/users')->assertStatus($status);
})->with([
    'enabled' => [true, 200],
    'disabled' => [false, 403],
]);
