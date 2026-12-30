<?php

use App\Enums\Common\Gender;
use App\Enums\Passport\Scope;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Laravel\Passport\Passport;

use function Pest\Laravel\getJson;

describe('access', function () {
    it('returns 401 when no token is provided', function (string $uri) {
        getJson($uri)
            ->assertUnauthorized()
            ->assertExactJson(['status' => 401, 'message' => 'Unauthenticated.']);
    })->with(['/api/backstage/auth/me', '/api/backstage/auth/permissions']);

    it('returns 403 when the token only has the mfa scope', function (string $uri) {
        Passport::actingAs(User::factory()->create(), [Scope::MFA->value]);

        getJson($uri)->assertForbidden();
    })->with(['/api/backstage/auth/me', '/api/backstage/auth/permissions']);
});

describe('me', function () {
    it('returns only the profile of the logged-in user', function () {
        $gender = Gender::cases()[0];
        $user = User::factory()->create(['gender' => $gender, 'birth' => '1990-01-31']);
        Passport::actingAs($user, [Scope::ALL->value]);

        getJson('/api/backstage/auth/me')
            ->assertOk()
            ->assertExactJson([
                'status' => 200,
                'message' => 'Success.',
                'result' => [
                    'id' => $user->id,
                    'account' => $user->account,
                    'name' => $user->name,
                    'gender' => ['key' => $gender->value, 'name' => $gender->name()],
                    'birth' => '1990-01-31',
                ],
            ]);
    });

    it('returns null for a gender and birth that are not set', function () {
        Passport::actingAs(User::factory()->create(['gender' => null, 'birth' => null]), [Scope::ALL->value]);

        getJson('/api/backstage/auth/me')
            ->assertOk()
            ->assertJsonPath('result.gender', null)
            ->assertJsonPath('result.birth', null);
    });
});

describe('permissions', function () {
    it('lists every function and action with whether the user has it', function () {
        actingAsUserWithPermission(
            'view backstage menu system',
            'view backstage menu basic data',
            'view backstage menu user',
            'create user',
        );

        $none = ['view' => false, 'create' => false, 'update' => false, 'delete' => false];

        getJson('/api/backstage/auth/permissions')
            ->assertOk()
            ->assertExactJson([
                'status' => 200,
                'message' => 'Success.',
                'result' => [
                    'is_super_admin' => false,
                    'permissions' => [
                        'system' => [...$none, 'view' => true],
                        'basic_data' => [...$none, 'view' => true],
                        'access_log' => $none,
                        'user' => [...$none, 'view' => true, 'create' => true],
                        'role' => $none,
                    ],
                ],
            ]);
    });

    it('includes the permissions of enabled roles only', function (bool $isEnabled) {
        $user = actingAsUserWithPermission();
        $role = Role::factory()->create(['is_enabled' => $isEnabled]);
        $role->givePermissionTo(Permission::findByName('update role', 'api'));
        $user->assignRole($role);

        getJson('/api/backstage/auth/permissions')
            ->assertOk()
            ->assertJsonPath('result.permissions.role.update', $isEnabled);
    })->with(['enabled role' => true, 'disabled role' => false]);

    it('returns null permissions to a super admin', function () {
        actingAsSuperAdmin();

        getJson('/api/backstage/auth/permissions')
            ->assertOk()
            ->assertExactJson([
                'status' => 200,
                'message' => 'Success.',
                'result' => ['is_super_admin' => true, 'permissions' => null],
            ]);
    });
});
