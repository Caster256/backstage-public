<?php

use App\Enums\Common\Gender;
use App\Enums\Http\ResponseStatus;
use App\Enums\Passport\Scope;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Passport\Passport;

use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\getJson;
use function Pest\Laravel\postJson;
use function Pest\Laravel\putJson;

function actingAsSuperAdmin(): User
{
    $user = User::factory()->superAdmin()->create();
    Passport::actingAs($user, [Scope::ALL->value]);

    return $user;
}

function actingAsUserWithPermission(string $permission): User
{
    $user = User::factory()->create();
    setPermissionsTeamId(1);
    $user->givePermissionTo(Permission::findOrCreate($permission, 'api'));
    Passport::actingAs($user, [Scope::ALL->value]);

    return $user;
}

/**
 * @return array<string, mixed>
 */
function userPayload(array $overrides = []): array
{
    return [
        'account' => Str::random(20).'@example.com',
        'password' => 'secret-password',
        'name' => '王小明',
        'gender' => Gender::MALE->value,
        'birth' => '1990-05-20',
        'enable_date' => '2026-01-01',
        'disable_date' => '2026-12-31',
        'is_enabled' => true,
        'remark' => '備註',
        ...$overrides,
    ];
}

describe('access', function () {
    it('returns 401 when no token is provided', function () {
        getJson('/api/backstage/users')
            ->assertUnauthorized()
            ->assertExactJson(['status' => 401, 'message' => 'Unauthenticated.']);
    });

    it('returns 403 when the user has no permission', function (string $method, string $uri) {
        Passport::actingAs(User::factory()->create(), [Scope::ALL->value]);
        $uri = str_replace('{user}', User::factory()->create()->id, $uri);

        $this->json($method, $uri)
            ->assertForbidden()
            ->assertJsonPath('status', 403);
    })->with([
        'index' => ['GET', '/api/backstage/users'],
        'show' => ['GET', '/api/backstage/users/{user}'],
        'store' => ['POST', '/api/backstage/users'],
        'update' => ['PUT', '/api/backstage/users/{user}'],
    ]);

    it('returns 403 when the token only has the mfa scope', function () {
        Passport::actingAs(User::factory()->superAdmin()->create(), [Scope::MFA->value]);

        getJson('/api/backstage/users')->assertForbidden();
    });

    it('lists users when the user has the view permission', function () {
        actingAsUserWithPermission('view backstage menu user');

        getJson('/api/backstage/users')->assertOk();
    });

    it('does not provide a delete endpoint', function () {
        actingAsSuperAdmin();

        $this->deleteJson('/api/backstage/users/'.User::factory()->create()->id)
            ->assertMethodNotAllowed();
    });
});

describe('index', function () {
    it('returns only the list fields', function () {
        actingAsSuperAdmin();
        $user = User::factory()->create([
            'name' => '王小明',
            'gender' => Gender::FEMALE,
            'birth' => '1990-05-20',
        ]);

        getJson('/api/backstage/users?'.http_build_query(['filter' => ['search' => $user->account]]))
            ->assertOk()
            ->assertExactJson([
                'status' => 200,
                'message' => 'Success.',
                'result' => [
                    'data' => [[
                        'id' => $user->id,
                        'account' => $user->account,
                        'name' => '王小明',
                        'gender' => ['key' => 1, 'name' => '女性'],
                        'birth' => '1990-05-20',
                    ]],
                    'meta' => ['current_page' => 1, 'per_page' => 10, 'total' => 1, 'last_page' => 1],
                ],
            ]);
    });

    it('returns ten users per page without repeating users across pages', function () {
        actingAsSuperAdmin();
        $prefix = Str::random(16);
        $users = User::factory()
            ->count(11)
            ->sequence(fn ($sequence) => ['account' => "{$prefix}{$sequence->index}@example.com"])
            ->create(['gender' => Gender::MALE]);
        $query = ['filter' => ['search' => $prefix], 'sort' => 'gender'];

        $first = getJson('/api/backstage/users?'.http_build_query($query))
            ->assertJsonCount(10, 'result.data')
            ->assertJsonPath('result.meta.total', 11)
            ->assertJsonPath('result.meta.last_page', 2);
        $second = getJson('/api/backstage/users?'.http_build_query([...$query, 'page' => ['number' => 2]]))
            ->assertJsonCount(1, 'result.data')
            ->assertJsonPath('result.meta.current_page', 2);

        expect([...$first->json('result.data.*.id'), ...$second->json('result.data.*.id')])
            ->toEqualCanonicalizing($users->modelKeys());
    });

    it('finds users by a partial match on each list field', function (string $keyword, bool $isFound) {
        actingAsSuperAdmin();
        // 資料庫有其他資料，以少見的生日排序讓目標固定在第一筆
        $user = User::factory()->create([
            'account' => 'fuzzy-target@example.com',
            'name' => '歐陽測試員',
            'gender' => Gender::OTHER,
            'birth' => '1800-05-20',
        ]);

        $ids = getJson('/api/backstage/users?'.http_build_query([
            'filter' => ['search' => $keyword],
            'sort' => 'birth',
        ]))->assertOk()->json('result.data.*.id');

        expect(in_array($user->id, $ids, true))->toBe($isFound);
    })->with([
        'account' => ['zzy-targ', true],
        'name' => ['陽測試', true],
        'gender' => ['其他', true],
        'birth year and month' => ['1800-05', true],
        'birth with slashes' => ['1800/05/20', true],
        'any of several keywords' => ['no-such-keyword,陽測試', true],
        'other gender' => ['男性', false],
        'wildcard is literal' => ['fuzzy%example', false],
    ]);

    it('sorts by each list field in both directions', function (string $field, array $low, array $high) {
        actingAsSuperAdmin();
        $prefix = Str::random(16);
        $highUser = User::factory()->create(['account' => "{$prefix}b@example.com", ...$high]);
        $lowUser = User::factory()->create(['account' => "{$prefix}a@example.com", ...$low]);
        $ids = fn (string $sort) => getJson('/api/backstage/users?'.http_build_query([
            'filter' => ['search' => $prefix],
            'sort' => $sort,
        ]))->json('result.data.*.id');

        expect($ids($field))->toBe([$lowUser->id, $highUser->id])
            ->and($ids("-{$field}"))->toBe([$highUser->id, $lowUser->id]);
    })->with([
        'account' => ['account', [], []],
        'name' => ['name', ['name' => 'Alice'], ['name' => 'Bob']],
        'gender' => ['gender', ['gender' => Gender::MALE], ['gender' => Gender::OTHER]],
        'birth' => ['birth', ['birth' => '1980-01-01'], ['birth' => '1990-01-01']],
    ]);

    it('rejects sorting and filtering by fields that are not allowed', function (array $query) {
        actingAsSuperAdmin();

        getJson('/api/backstage/users?'.http_build_query($query))->assertBadRequest();
    })->with([
        'sort' => [['sort' => 're486']],
        'filter' => [['filter' => ['re486' => 'a']]],
    ]);

    it('returns 422 when the query is malformed', function (array $query, string $field) {
        actingAsSuperAdmin();

        $response = getJson('/api/backstage/users?'.http_build_query($query))->assertUnprocessable();

        expect($response->json('result'))->toHaveKey($field);
    })->with([
        'page number' => [['page' => ['number' => 0]], 'page.number'],
        'nested search' => [['filter' => ['search' => ['a' => 'b']]], 'filter.search'],
    ]);
});

describe('show', function () {
    it('returns the editable fields without sensitive data', function () {
        actingAsSuperAdmin();
        $user = User::factory()->create(['name' => '王小明', 'gender' => null, 'birth' => null]);

        getJson("/api/backstage/users/{$user->id}")
            ->assertOk()
            ->assertExactJson([
                'status' => 200,
                'message' => 'Success.',
                'result' => [
                    'id' => $user->id,
                    'account' => $user->account,
                    'name' => '王小明',
                    'gender' => null,
                    'birth' => null,
                    'enable_date' => null,
                    'disable_date' => null,
                    'is_enabled' => true,
                    'is_super_admin' => false,
                    'remark' => null,
                ],
            ]);
    });

    it('returns 404 when the user does not exist', function () {
        actingAsSuperAdmin();

        getJson('/api/backstage/users/'.(User::max('id') + 1000))
            ->assertNotFound()
            ->assertJsonPath('status', 404);
    });
});

describe('store', function () {
    it('creates a user with an encrypted name and a password history', function () {
        $admin = actingAsSuperAdmin();
        $payload = userPayload();

        $id = postJson('/api/backstage/users', $payload)
            ->assertCreated()
            ->assertJsonPath('result.name', '王小明')
            ->assertJsonPath('result.disable_date', '2026-12-31')
            ->assertJsonPath('result.is_super_admin', false)
            ->json('result.id');

        $row = DB::table('users')->find($id);
        expect($row->name)->not->toContain('王小明')
            ->and($row->name_sortable)->toBe('王小明')
            ->and($row->created_by)->toBe($admin->id)
            ->and(Hash::check('secret-password', $row->re486))->toBeTrue()
            ->and($row->otp_secret)->not->toBeNull()
            ->and(User::find($id)->passwordHistories()->count())->toBe(1);
    });

    it('enables the user by default', function () {
        actingAsSuperAdmin();

        postJson('/api/backstage/users', collect(userPayload())->only(['account', 'password', 'name'])->all())
            ->assertCreated()
            ->assertJsonPath('result.is_enabled', true);
    });

    it('returns every required field when the payload is empty', function () {
        actingAsSuperAdmin();

        $response = postJson('/api/backstage/users')
            ->assertUnprocessable()
            ->assertJsonPath('status', ResponseStatus::PARAMETER_VERIFICATION_FAILED->value);

        expect(array_keys($response->json('result')))->toEqualCanonicalizing(['account', 'password', 'name']);
    });

    it('rejects invalid values', function (array $overrides, string $field) {
        actingAsSuperAdmin();
        $payload = userPayload($overrides);

        $response = postJson('/api/backstage/users', $payload)->assertUnprocessable();

        expect(array_keys($response->json('result')))->toBe([$field]);
        assertDatabaseMissing('users', ['account' => $payload['account']]);
    })->with([
        'account is not an email' => [['account' => 'not-an-email'], 'account'],
        'password too short' => [['password' => 'short'], 'password'],
        'unknown gender' => [['gender' => 9], 'gender'],
        'birth in the future' => [['birth' => '2999-01-01'], 'birth'],
        'birth in another format' => [['birth' => '1990/05/20'], 'birth'],
        'disable date before enable date' => [['disable_date' => '2025-12-31'], 'disable_date'],
        'null is_enabled' => [['is_enabled' => null], 'is_enabled'],
    ]);

    it('rejects an account that is already used', function () {
        actingAsSuperAdmin();
        $existing = User::factory()->create();

        $response = postJson('/api/backstage/users', userPayload(['account' => $existing->account]))
            ->assertUnprocessable();

        expect($response->json('result'))->toHaveKey('account');
    });

    it('ignores fields that are managed by the system', function () {
        actingAsSuperAdmin();

        $id = postJson('/api/backstage/users', userPayload([
            'current_tenant_id' => 99,
            'name_sortable' => 'forged',
            'otp_secret' => 'forged',
        ]))->assertCreated()->json('result.id');

        $user = User::find($id);
        expect($user->current_tenant_id)->toBeNull()
            ->and($user->name_sortable)->toBe('王小明')
            ->and($user->otp_secret)->not->toBe('forged');
    });

    it('only lets a super admin create a super admin', function () {
        $payload = userPayload(['is_super_admin' => true]);

        actingAsUserWithPermission('create user');
        $response = postJson('/api/backstage/users', $payload)->assertUnprocessable();
        expect($response->json('result'))->toHaveKey('is_super_admin');

        actingAsSuperAdmin();
        postJson('/api/backstage/users', $payload)
            ->assertCreated()
            ->assertJsonPath('result.is_super_admin', true);
    });

    it('audits the creation without recording the password', function () {
        config(['audit.console' => true]);
        actingAsSuperAdmin();

        $response = postJson('/api/backstage/users', userPayload())->assertCreated();

        $audit = User::find($response->json('result.id'))->audits()->sole();
        expect($audit->new_values)->toHaveKey('account')
            ->not->toHaveKeys(['re486', 'name', 'name_sortable', 'otp_secret']);
    });
});

describe('update', function () {
    it('updates the user and keeps the password and tokens when no password is given', function () {
        actingAsSuperAdmin();
        $user = User::factory()->create();
        $user->createToken('test', [Scope::ALL->value]);

        putJson("/api/backstage/users/{$user->id}", userPayload(['password' => null, 'account' => $user->account]))
            ->assertOk()
            ->assertJsonPath('result.name', '王小明')
            ->assertJsonPath('result.birth', '1990-05-20');

        $updated = User::find($user->id);
        expect($updated->name)->toBe('王小明')
            ->and($updated->name_sortable)->toBe('王小明')
            ->and(Hash::check('password', $updated->re486))->toBeTrue()
            ->and($updated->passwordHistories()->count())->toBe(0)
            ->and($updated->tokens()->where('revoked', false)->count())->toBe(1);
    });

    it('changes the password, records it and revokes the tokens', function () {
        actingAsSuperAdmin();
        $user = User::factory()->create();
        $user->createToken('test', [Scope::ALL->value]);

        putJson("/api/backstage/users/{$user->id}", userPayload())->assertOk();

        $updated = User::find($user->id);
        expect(Hash::check('secret-password', $updated->re486))->toBeTrue()
            ->and($updated->passwordHistories()->sole()->re486)->toBe($updated->re486)
            ->and($updated->tokens()->where('revoked', false)->count())->toBe(0);
    });

    it('revokes the tokens when the user is disabled', function () {
        actingAsSuperAdmin();
        $user = User::factory()->create();
        $user->createToken('test', [Scope::ALL->value]);

        putJson("/api/backstage/users/{$user->id}", userPayload(['password' => null, 'is_enabled' => false]))
            ->assertOk()
            ->assertJsonPath('result.is_enabled', false);

        expect($user->tokens()->where('revoked', false)->count())->toBe(0);
    });

    it('rejects an account that belongs to another user', function () {
        actingAsSuperAdmin();
        [$user, $other] = User::factory()->count(2)->create();

        $response = putJson("/api/backstage/users/{$user->id}", userPayload(['account' => $other->account]))
            ->assertUnprocessable();

        expect($response->json('result'))->toHaveKey('account');
    });

    it('requires both dates when only one of them is sent', function (string $sent, string $missing) {
        actingAsSuperAdmin();
        $user = User::factory()->create();

        $response = putJson("/api/backstage/users/{$user->id}", [
            'account' => $user->account,
            'name' => $user->name,
            $sent => '2026-01-01',
        ])->assertUnprocessable();

        expect($response->json('result'))->toHaveKey($missing);
    })->with([
        'enable date' => ['enable_date', 'disable_date'],
        'disable date' => ['disable_date', 'enable_date'],
    ]);

    it('lets a user with the update permission update a regular user', function () {
        actingAsUserWithPermission('update user');
        $user = User::factory()->create();

        putJson("/api/backstage/users/{$user->id}", userPayload())->assertOk();
    });

    it('returns 403 when a regular user updates a super admin', function () {
        actingAsUserWithPermission('update user');
        $superAdmin = User::factory()->superAdmin()->create();

        putJson("/api/backstage/users/{$superAdmin->id}", userPayload())
            ->assertForbidden();

        expect(User::find($superAdmin->id)->account)->toBe($superAdmin->account);
    });

    it('does not let a regular user promote anyone to super admin', function () {
        $user = actingAsUserWithPermission('update user');

        putJson("/api/backstage/users/{$user->id}", userPayload(['is_super_admin' => true]))
            ->assertUnprocessable();

        expect(User::find($user->id)->is_super_admin)->toBeFalse();
    });
});
