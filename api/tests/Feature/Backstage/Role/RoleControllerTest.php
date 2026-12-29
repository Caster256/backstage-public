<?php

use App\Enums\Http\ResponseStatus;
use App\Enums\Passport\Scope;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Str;
use Laravel\Passport\Passport;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\deleteJson;
use function Pest\Laravel\getJson;
use function Pest\Laravel\postJson;
use function Pest\Laravel\putJson;

/**
 * 可通過檢視權限檢查的權限組合：角色管理與所有上層頁籤的檢視，加上新增角色
 *
 * @return array<int, int>
 */
function rolePermissionIds(): array
{
    return [
        permissionId('view backstage menu system'),
        permissionId('view backstage menu basic data'),
        permissionId('view backstage menu role'),
        permissionId('create role'),
    ];
}

/**
 * @return array<string, mixed>
 */
function rolePayload(array $overrides = []): array
{
    return [
        'name' => 'role-'.Str::random(16),
        'code' => 'code-'.Str::random(16),
        'remarks' => '備註',
        'is_enabled' => true,
        'permission_ids' => rolePermissionIds(),
        ...$overrides,
    ];
}

/**
 * 啟用多租戶時 roles 才有 tenant_id，新增的角色固定為 null
 *
 * @return array<string, null>
 */
function withoutTenant(): array
{
    return config('permission.teams') ? ['tenant_id' => null] : [];
}

describe('access', function () {
    it('returns 401 when no token is provided', function () {
        getJson('/api/backstage/roles')
            ->assertUnauthorized()
            ->assertExactJson(['status' => 401, 'message' => 'Unauthenticated.']);
    });

    it('returns 403 when the user has no permission', function (string $method, string $uri) {
        Passport::actingAs(User::factory()->create(), [Scope::ALL->value]);
        $role = Role::factory()->create();

        $this->json($method, str_replace('{role}', $role->id, $uri))
            ->assertForbidden()
            ->assertJsonPath('status', 403);

        assertDatabaseHas('roles', ['id' => $role->id]);
    })->with([
        'index' => ['GET', '/api/backstage/roles'],
        'show' => ['GET', '/api/backstage/roles/{role}'],
        'store' => ['POST', '/api/backstage/roles'],
        'update' => ['PUT', '/api/backstage/roles/{role}'],
        'destroy' => ['DELETE', '/api/backstage/roles/{role}'],
    ]);

    it('allows each endpoint with its own permission', function (string $permission, string $method, string $uri, int $status) {
        actingAsUserWithPermission($permission);
        $role = Role::factory()->create();

        $this->json($method, str_replace('{role}', $role->id, $uri), rolePayload())
            ->assertStatus($status);
    })->with([
        'index' => ['view backstage menu role', 'GET', '/api/backstage/roles', 200],
        'show' => ['view backstage menu role', 'GET', '/api/backstage/roles/{role}', 200],
        'store' => ['create role', 'POST', '/api/backstage/roles', 201],
        'update' => ['update role', 'PUT', '/api/backstage/roles/{role}', 200],
        'destroy' => ['delete role', 'DELETE', '/api/backstage/roles/{role}', 204],
    ]);
});

describe('index', function () {
    it('returns only the list fields', function () {
        actingAsSuperAdmin();
        $role = Role::factory()->create(['remarks' => '備註']);

        getJson('/api/backstage/roles?'.http_build_query(['filter' => ['search' => $role->code]]))
            ->assertOk()
            ->assertExactJson([
                'status' => 200,
                'message' => 'Success.',
                'result' => [
                    'data' => [[
                        'id' => $role->id,
                        'name' => $role->name,
                        'code' => $role->code,
                        'is_enabled' => true,
                    ]],
                    'meta' => ['current_page' => 1, 'per_page' => 10, 'total' => 1, 'last_page' => 1],
                ],
            ]);
    });

    it('finds roles by a partial match on name or code', function (string $field) {
        actingAsSuperAdmin();
        $prefix = Str::random(16);
        $role = Role::factory()->create([$field => "{$prefix}-target"]);
        Role::factory()->create();

        getJson('/api/backstage/roles?'.http_build_query(['filter' => ['search' => $prefix]]))
            ->assertOk()
            ->assertJsonCount(1, 'result.data')
            ->assertJsonPath('result.data.0.id', $role->id);
    })->with(['name', 'code']);

    it('returns ten roles per page', function () {
        actingAsSuperAdmin();
        $prefix = Str::random(16);
        Role::factory()
            ->count(11)
            ->sequence(fn ($sequence) => ['code' => "{$prefix}{$sequence->index}"])
            ->create();
        $query = ['filter' => ['search' => $prefix]];

        getJson('/api/backstage/roles?'.http_build_query($query))
            ->assertJsonCount(10, 'result.data')
            ->assertJsonPath('result.meta.total', 11)
            ->assertJsonPath('result.meta.last_page', 2);
        getJson('/api/backstage/roles?'.http_build_query([...$query, 'page' => ['number' => 2]]))
            ->assertJsonCount(1, 'result.data');
    });

    it('sorts by each list field in both directions', function (string $field, array $low, array $high) {
        actingAsSuperAdmin();
        $prefix = Str::random(16);
        // code 同時用於搜尋與 code 的排序
        $lowRole = Role::factory()->create(['code' => "{$prefix}-a", ...$low]);
        $highRole = Role::factory()->create(['code' => "{$prefix}-b", ...$high]);
        $query = ['filter' => ['search' => $prefix]];

        getJson('/api/backstage/roles?'.http_build_query([...$query, 'sort' => $field]))
            ->assertJsonPath('result.data.*.id', [$lowRole->id, $highRole->id]);
        getJson('/api/backstage/roles?'.http_build_query([...$query, 'sort' => "-{$field}"]))
            ->assertJsonPath('result.data.*.id', [$highRole->id, $lowRole->id]);
    })->with([
        'name' => ['name', ['name' => 'a-'.Str::random(8)], ['name' => 'b-'.Str::random(8)]],
        'code' => ['code', [], []],
        'is_enabled' => ['is_enabled', ['is_enabled' => false], ['is_enabled' => true]],
    ]);

    it('rejects sorting and filtering by fields that are not allowed', function (array $query) {
        actingAsSuperAdmin();

        getJson('/api/backstage/roles?'.http_build_query($query))
            ->assertBadRequest()
            ->assertJsonPath('status', 400);
    })->with([
        'sort by remarks' => [['sort' => 'remarks']],
        'filter by name' => [['filter' => ['name' => 'admin']]],
    ]);
});

describe('show', function () {
    it('returns the editable fields with the bound permission ids', function () {
        actingAsSuperAdmin();
        $role = Role::factory()->create(['remarks' => '備註']);
        $role->syncPermissions(rolePermissionIds());

        getJson("/api/backstage/roles/{$role->id}")
            ->assertOk()
            ->assertExactJson([
                'status' => 200,
                'message' => 'Success.',
                'result' => [
                    'id' => $role->id,
                    'name' => $role->name,
                    'code' => $role->code,
                    'remarks' => '備註',
                    'is_enabled' => true,
                    'permission_ids' => collect(rolePermissionIds())->sort()->values()->all(),
                ],
            ]);
    });

    it('returns 404 when the role does not exist', function () {
        actingAsSuperAdmin();

        getJson('/api/backstage/roles/'.(Role::max('id') + 1000))
            ->assertNotFound()
            ->assertJsonPath('status', 404);
    });
});

describe('store', function () {
    it('creates a role without a tenant and binds the permissions', function () {
        actingAsSuperAdmin();
        $payload = rolePayload();

        $id = postJson('/api/backstage/roles', $payload)
            ->assertCreated()
            ->assertJsonPath('status', 201)
            ->assertJsonPath('result.name', $payload['name'])
            ->assertJsonPath('result.code', $payload['code'])
            ->assertJsonPath('result.remarks', '備註')
            ->assertJsonPath('result.permission_ids', collect(rolePermissionIds())->sort()->values()->all())
            ->json('result.id');

        assertDatabaseHas('roles', [
            'id' => $id,
            ...withoutTenant(),
            'guard_name' => 'api',
            'is_enabled' => true,
        ]);
        expect(Role::find($id)->hasPermissionTo('create role'))->toBeTrue();
    });

    it('enables the role by default and accepts no permissions', function () {
        actingAsSuperAdmin();
        $payload = rolePayload(['permission_ids' => []]);
        unset($payload['is_enabled']);

        postJson('/api/backstage/roles', $payload)
            ->assertCreated()
            ->assertJsonPath('result.is_enabled', true)
            ->assertJsonPath('result.permission_ids', []);
    });

    it('ignores fields that are managed by the system', function () {
        actingAsSuperAdmin();

        $id = postJson('/api/backstage/roles', rolePayload(['tenant_id' => 1, 'guard_name' => 'web']))
            ->assertCreated()
            ->json('result.id');

        assertDatabaseHas('roles', ['id' => $id, ...withoutTenant(), 'guard_name' => 'api']);
    });

    it('returns every required field when the payload is empty', function () {
        actingAsSuperAdmin();

        $response = postJson('/api/backstage/roles')
            ->assertUnprocessable()
            ->assertJsonPath('status', ResponseStatus::PARAMETER_VERIFICATION_FAILED->value);

        expect(array_keys($response->json('result')))->toEqualCanonicalizing(['name', 'code', 'permission_ids']);
    });

    it('rejects invalid values', function (array $overrides, string|array $field) {
        actingAsSuperAdmin();
        $payload = rolePayload($overrides);

        $response = postJson('/api/backstage/roles', $payload)->assertUnprocessable();

        expect(array_keys($response->json('result')))->toBe((array) $field);
        assertDatabaseMissing('roles', ['code' => $payload['code']]);
    })->with([
        'name too long' => [['name' => str_repeat('a', 126)], 'name'],
        'code too long' => [['code' => str_repeat('a', 51)], 'code'],
        'null is_enabled' => [['is_enabled' => null], 'is_enabled'],
        'permission_ids is not an array' => [['permission_ids' => 'all'], 'permission_ids'],
        'unknown permission' => [['permission_ids' => [PHP_INT_MAX]], 'permission_ids.0'],
        'duplicate permission' => [fn () => ['permission_ids' => [...rolePermissionIds(), permissionId('create role')]], ['permission_ids.3', 'permission_ids.4']],
    ]);

    it('rejects a name or code that is already used', function (string $field) {
        actingAsSuperAdmin();
        $existing = Role::factory()->create();

        $response = postJson('/api/backstage/roles', rolePayload([$field => $existing->{$field}]))
            ->assertUnprocessable();

        expect(array_keys($response->json('result')))->toBe([$field]);
    })->with(['name', 'code']);

    it('rejects a permission of another guard', function () {
        actingAsSuperAdmin();
        $webPermission = Permission::create(['name' => 'create role', 'guard_name' => 'web']);

        $response = postJson('/api/backstage/roles', rolePayload(['permission_ids' => [...rolePermissionIds(), $webPermission->id]]))
            ->assertUnprocessable();

        expect(array_keys($response->json('result')))->toBe(['permission_ids.4']);
    });

    it('requires the view permission of the group and all of its parents', function (array $permissionNames, array $missing) {
        actingAsSuperAdmin();
        $payload = rolePayload(['permission_ids' => array_map(permissionId(...), $permissionNames)]);

        postJson('/api/backstage/roles', $payload)
            ->assertUnprocessable()
            ->assertJsonPath('result.permission_ids', array_map(
                fn (string $name) => "The permission ids field must include the view permission of {$name}.",
                $missing,
            ));

        assertDatabaseMissing('roles', ['code' => $payload['code']]);
    })->with([
        'action without the view of its group' => [
            ['view backstage menu system', 'view backstage menu basic data', 'create role'],
            ['角色管理'],
        ],
        'child menu without its parents' => [
            ['view backstage menu role'],
            ['系統管理', '基本資料管理'],
        ],
        'action without any view' => [
            ['update user'],
            ['系統管理', '基本資料管理', '帳號管理'],
        ],
    ]);
});

describe('update', function () {
    it('updates the role and replaces its permissions', function () {
        actingAsSuperAdmin();
        $role = Role::factory()->create();
        $role->syncPermissions([...rolePermissionIds(), permissionId('delete role')]);
        $payload = rolePayload(['is_enabled' => false, 'remarks' => null]);

        putJson("/api/backstage/roles/{$role->id}", $payload)
            ->assertOk()
            ->assertJsonPath('result.name', $payload['name'])
            ->assertJsonPath('result.is_enabled', false)
            ->assertJsonPath('result.remarks', null)
            ->assertJsonPath('result.permission_ids', collect(rolePermissionIds())->sort()->values()->all());

        expect($role->fresh()->hasPermissionTo('delete role'))->toBeFalse();
    });

    it('keeps its own name and code', function () {
        actingAsSuperAdmin();
        $role = Role::factory()->create();

        putJson("/api/backstage/roles/{$role->id}", rolePayload(['name' => $role->name, 'code' => $role->code]))
            ->assertOk();
    });

    it('rejects a name or code that belongs to another role', function (string $field) {
        actingAsSuperAdmin();
        $role = Role::factory()->create();
        $other = Role::factory()->create();

        $response = putJson("/api/backstage/roles/{$role->id}", rolePayload([$field => $other->{$field}]))
            ->assertUnprocessable();

        expect(array_keys($response->json('result')))->toBe([$field]);
        expect($role->fresh()->{$field})->not->toBe($other->{$field});
    })->with(['name', 'code']);

    it('keeps the permissions when the view permissions are incomplete', function () {
        actingAsSuperAdmin();
        $role = Role::factory()->create();
        $role->syncPermissions(rolePermissionIds());

        putJson("/api/backstage/roles/{$role->id}", rolePayload(['permission_ids' => [permissionId('create role')]]))
            ->assertUnprocessable();

        expect($role->fresh()->permissions->pluck('id')->sort()->values()->all())
            ->toBe(collect(rolePermissionIds())->sort()->values()->all());
    });
});

describe('destroy', function () {
    it('deletes the role and its permission bindings', function () {
        actingAsSuperAdmin();
        $role = Role::factory()->create();
        $role->syncPermissions(rolePermissionIds());

        deleteJson("/api/backstage/roles/{$role->id}")
            ->assertNoContent();

        assertDatabaseMissing('roles', ['id' => $role->id]);
        assertDatabaseMissing('role_has_permissions', ['role_id' => $role->id]);
    });

    it('does not delete a role assigned to a user', function () {
        actingAsSuperAdmin();
        $role = Role::factory()->create();
        setPermissionsTeamId(1);
        User::factory()->create()->assignRole($role);

        deleteJson("/api/backstage/roles/{$role->id}")
            ->assertConflict()
            ->assertExactJson([
                'status' => ResponseStatus::ROLE_IS_IN_USE->value,
                'message' => 'Role is assigned to users.',
            ]);

        assertDatabaseHas('roles', ['id' => $role->id]);
    });

    it('returns 404 when the role does not exist', function () {
        actingAsSuperAdmin();

        deleteJson('/api/backstage/roles/'.(Role::max('id') + 1000))
            ->assertNotFound();
    });
});

describe('permissions', function () {
    it('returns 403 when the user cannot update users', function () {
        actingAsUserWithPermission('view backstage menu role');

        getJson('/api/backstage/roles/permissions')->assertForbidden();
    });

    it('lists the permission ids of every role', function () {
        actingAsUserWithPermission('update user');
        $role = Role::factory()->create()->givePermissionTo('create user', 'create role');
        $emptyRole = Role::factory()->create();

        $response = getJson('/api/backstage/roles/permissions')->assertOk();

        $permissionIds = [permissionId('create user'), permissionId('create role')];
        sort($permissionIds);
        expect(collect($response->json('result'))->whereIn('id', [$role->id, $emptyRole->id])->values()->all())->toBe([
            ['id' => $role->id, 'permission_ids' => $permissionIds],
            ['id' => $emptyRole->id, 'permission_ids' => []],
        ]);
    });
});
