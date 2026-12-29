<?php

use App\Enums\Passport\Scope;
use App\Models\Role;
use App\Models\User;
use Laravel\Passport\Passport;

use function Pest\Laravel\getJson;

it('returns 401 when no token is provided', function () {
    getJson('/api/backstage/options/role')->assertUnauthorized();
});

it('returns 403 when the token only has the mfa scope', function () {
    Passport::actingAs(User::factory()->create(), [Scope::MFA->value]);

    getJson('/api/backstage/options/role')->assertForbidden();
});

it('returns 404 when the type does not exist', function () {
    actingAsSuperAdmin();

    getJson('/api/backstage/options/unknown')
        ->assertNotFound()
        ->assertJsonPath('status', 404);
});

it('lists every role without its permissions to a user without any permission', function () {
    Passport::actingAs(User::factory()->create(), [Scope::ALL->value]);
    // 超過列表的每頁筆數，確認不分頁
    Role::factory()->count(11)->create();
    $disabled = Role::factory()->create(['is_enabled' => false]);

    $response = getJson('/api/backstage/options/role')
        ->assertOk()
        ->assertJsonCount(Role::where('guard_name', 'api')->count(), 'result');

    expect(collect($response->json('result'))->firstWhere('id', $disabled->id))->toBe([
        'id' => $disabled->id,
        'name' => $disabled->name,
        'is_enabled' => false,
    ]);
});
