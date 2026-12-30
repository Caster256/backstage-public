<?php

use App\Enums\Http\ResponseStatus;
use App\Enums\Passport\Scope;
use App\Models\User;
use Illuminate\Testing\TestResponse;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\postJson;
use function Pest\Laravel\withToken;

beforeEach(function () {
    config(['captcha.disable' => true, 'mfa.enabled' => false]);

    $this->travelTo('2026-06-15 12:00:00');
});

function login(User $user, string $password = 'password'): TestResponse
{
    return postJson('/api/backstage/auth/login', [
        'account' => $user->account,
        'password' => $password,
    ]);
}

it('issues a token when the user is within the active period', function (?string $enableDate, ?string $disableDate) {
    $user = User::factory()->create([
        'enable_date' => $enableDate,
        'disable_date' => $disableDate,
    ]);

    $response = login($user)->assertOk();

    expect($response->json('result.identity.access_token'))->toBeString()->not->toBeEmpty();
})->with([
    'no dates' => [null, null],
    'enabled today' => ['2026-06-15', null],
    'expires today' => [null, '2026-06-15'],
    'enabled and expires today' => ['2026-06-15', '2026-06-15'],
]);

it('returns 403 and logs the failure when the user cannot log in', function (array $attributes, ResponseStatus $status) {
    $user = User::factory()->create($attributes);

    login($user)
        ->assertForbidden()
        ->assertExactJson([
            'status' => $status->value,
            'message' => $status->message(),
        ]);

    expect($user->tokens()->count())->toBe(0);
    assertDatabaseHas('access_logs', [
        'account' => $user->account,
        'model_id' => $user->id,
        'success' => false,
    ]);
})->with([
    'disabled' => [['is_enabled' => false], ResponseStatus::USER_IS_DISABLED],
    'enabled tomorrow' => [['enable_date' => '2026-06-16'], ResponseStatus::USER_IS_NOT_YET_ACTIVE],
    'expired yesterday' => [['disable_date' => '2026-06-14'], ResponseStatus::USER_IS_EXPIRED],
]);

it('returns 404 without revealing the account state when the password is wrong', function () {
    $user = User::factory()->create(['disable_date' => '2026-06-14']);

    login($user, 'wrong-password')
        ->assertNotFound()
        ->assertJsonPath('status', ResponseStatus::INVALID_USER->value);
});

describe('logout', function () {
    it('returns 401 when no token is provided', function () {
        postJson('/api/backstage/auth/logout')->assertUnauthorized();
    });

    it('revokes the token so that it can no longer be used', function (Scope $scope) {
        $user = User::factory()->create();
        $token = $user->createToken('test', [$scope->value])->accessToken;

        withToken($token)
            ->postJson('/api/backstage/auth/logout')
            ->assertOk()
            ->assertExactJson(['status' => 200, 'message' => 'Success.']);

        expect($user->tokens()->where('revoked', false)->count())->toBe(0);

        // 清除 guard 快取的使用者，讓下一個請求重新驗證 token
        app('auth')->forgetGuards();

        withToken($token)->postJson('/api/backstage/auth/logout')->assertUnauthorized();
    })->with([
        'full token' => Scope::ALL,
        'mfa token' => Scope::MFA,
    ]);
});
