<?php

use App\Enums\Common\Gender;
use App\Enums\Passport\Scope;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Laravel\Passport\Passport;

use function Pest\Laravel\getJson;
use function Pest\Laravel\putJson;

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

describe('update', function () {
    it('returns 401 when no token is provided', function () {
        putJson('/api/backstage/auth/me', ['name' => '王小明'])->assertUnauthorized();
    });

    it('returns 403 when the token only has the mfa scope', function () {
        Passport::actingAs(User::factory()->create(), [Scope::MFA->value]);

        putJson('/api/backstage/auth/me', ['name' => '王小明'])->assertForbidden();
    });

    it('updates the profile and keeps the password and tokens when no password is given', function (array $password) {
        $user = User::factory()->create();
        $user->createToken('test', [Scope::ALL->value]);
        Passport::actingAs($user, [Scope::ALL->value]);

        putJson('/api/backstage/auth/me', [
            'name' => '王小明',
            'gender' => Gender::FEMALE->value,
            'birth' => '1990-01-31',
            ...$password,
        ])
            ->assertOk()
            ->assertExactJson([
                'status' => 200,
                'message' => 'Success.',
                'result' => [
                    'id' => $user->id,
                    'account' => $user->account,
                    'name' => '王小明',
                    'gender' => ['key' => Gender::FEMALE->value, 'name' => Gender::FEMALE->name()],
                    'birth' => '1990-01-31',
                ],
            ]);

        $updated = User::find($user->id);

        expect($updated->name)->toBe('王小明')
            ->and($updated->name_sortable)->toBe('王小明')
            ->and($updated->gender)->toBe(Gender::FEMALE)
            ->and($updated->birth->toDateString())->toBe('1990-01-31')
            ->and(Hash::check('password', $updated->re486))->toBeTrue()
            ->and($updated->passwordHistories()->count())->toBe(0)
            ->and($updated->tokens()->where('revoked', false)->count())->toBe(1);
    })->with([
        'missing' => [[]],
        'null' => [['current_password' => null, 'password' => null]],
        'empty string' => [['current_password' => '', 'password' => '']],
    ]);

    it('ignores the account and the fields managed by an administrator', function () {
        $user = User::factory()->create(['remark' => null]);
        Passport::actingAs($user, [Scope::ALL->value]);

        putJson('/api/backstage/auth/me', [
            'name' => '王小明',
            'account' => 'other@example.com',
            'is_super_admin' => true,
            'is_enabled' => false,
            'enable_date' => '2020-01-01',
            'disable_date' => '2020-01-02',
            'remark' => 'changed',
        ])->assertOk();

        $updated = User::find($user->id);

        expect($updated->account)->toBe($user->account)
            ->and($updated->is_super_admin)->toBeFalse()
            ->and($updated->is_enabled)->toBeTrue()
            ->and($updated->enable_date)->toBeNull()
            ->and($updated->disable_date)->toBeNull()
            ->and($updated->remark)->toBeNull();
    });

    it('changes the password, records it and revokes the tokens', function () {
        $user = User::factory()->create();
        $user->createToken('test', [Scope::ALL->value]);
        Passport::actingAs($user, [Scope::ALL->value]);

        putJson('/api/backstage/auth/me', [
            'name' => '王小明',
            'current_password' => 'password',
            'password' => 'new-password',
        ])->assertOk();

        $updated = User::find($user->id);

        expect(Hash::check('new-password', $updated->re486))->toBeTrue()
            ->and($updated->name)->toBe('王小明')
            ->and($updated->passwordHistories()->count())->toBe(1)
            ->and($updated->tokens()->where('revoked', false)->count())->toBe(0);
    });

    it('returns 422 and saves nothing when the input is invalid', function (array $input, string $field) {
        $user = User::factory()->create(['name' => '原本的名字']);
        Passport::actingAs($user, [Scope::ALL->value]);

        putJson('/api/backstage/auth/me', ['name' => '王小明', ...$input])
            ->assertUnprocessable()
            ->assertJsonPath('status', 1000)
            ->assertJsonStructure(['result' => [$field]])
            ->assertJsonCount(1, 'result');

        $updated = User::find($user->id);

        expect($updated->name)->toBe('原本的名字')
            ->and(Hash::check('password', $updated->re486))->toBeTrue();
    })->with([
        'no name' => [['name' => ''], 'name'],
        'unknown gender' => [['gender' => 99], 'gender'],
        'future birth' => [['birth' => '2999-01-01'], 'birth'],
        'no current password' => [['password' => 'new-password'], 'current_password'],
        'wrong current password' => [['current_password' => 'wrong-password', 'password' => 'new-password'], 'current_password'],
        'short password' => [['current_password' => 'password', 'password' => 'short'], 'password'],
        'same password' => [['current_password' => 'password', 'password' => 'password'], 'password'],
    ]);

    it('returns 429 after too many wrong current passwords but still updates the profile', function () {
        config(['rate-limiter.backstage.update_password.max_attempts' => 2]);
        $user = User::factory()->create();
        Passport::actingAs($user, [Scope::ALL->value]);
        $wrong = ['name' => '王小明', 'current_password' => 'wrong-password', 'password' => 'new-password'];

        putJson('/api/backstage/auth/me', $wrong)->assertUnprocessable();
        putJson('/api/backstage/auth/me', $wrong)->assertUnprocessable();
        putJson('/api/backstage/auth/me', [...$wrong, 'current_password' => 'password'])
            ->assertTooManyRequests()
            ->assertHeader('Retry-After');

        expect(Hash::check('password', User::find($user->id)->re486))->toBeTrue();

        putJson('/api/backstage/auth/me', ['name' => '王小明'])->assertOk();
    });
});
