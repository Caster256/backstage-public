<?php

use App\Enums\Http\ResponseStatus;
use App\Enums\Passport\Scope;
use App\Models\User;
use Laravel\Passport\Passport;

use function Pest\Laravel\postJson;

beforeEach(function () {
    config(['mfa.enabled' => false]);
});

it('returns 403 instead of a full access token when the user has expired', function () {
    $user = User::factory()->create(['disable_date' => today()->subDay()]);
    Passport::actingAs($user, [Scope::MFA->value]);

    postJson('/api/backstage/auth/mfa/verify', ['otp' => '123456'])
        ->assertForbidden()
        ->assertJsonPath('status', ResponseStatus::USER_IS_EXPIRED->value);
});

it('issues a full access token when the user is active', function () {
    Passport::actingAs(User::factory()->create(), [Scope::MFA->value]);

    $response = postJson('/api/backstage/auth/mfa/verify', ['otp' => '123456'])->assertOk();

    expect($response->json('result.identity.access_token'))->toBeString()->not->toBeEmpty();
});
