<?php

use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\seed;

beforeEach(function () {
    $this->account = Str::random(16).'@example.com';
    config(['auth.super_admin.account' => $this->account]);
});

it('creates the super admin with the configured password', function () {
    $password = Str::random(16);
    config(['auth.super_admin.re486' => $password]);

    seed(UserSeeder::class);

    $user = User::where('account', $this->account)->sole();
    expect($user->is_super_admin)->toBeTrue()
        ->and(Hash::check($password, $user->re486))->toBeTrue();
});

it('fails without creating the super admin when the password is not configured', function (?string $password) {
    config(['auth.super_admin.re486' => $password]);

    expect(fn () => seed(UserSeeder::class))->toThrow(RuntimeException::class, 'SUPER_ADMIN_RE486 is not set');

    assertDatabaseMissing('users', ['account' => $this->account]);
})->with([
    'missing' => [null],
    'empty' => [''],
]);

it('keeps the existing super admin when the password is not configured', function () {
    $user = User::factory()->superAdmin()->create(['account' => $this->account]);
    config(['auth.super_admin.re486' => null]);

    seed(UserSeeder::class);

    expect($user->fresh()->re486)->toBe($user->re486);
});
