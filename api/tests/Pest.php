<?php

use App\Enums\Passport\Scope;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Laravel\Passport\Passport;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind different classes or traits.
|
*/

pest()->extend(TestCase::class)
    // 測試與開發共用 .env 的資料庫，只能使用 DatabaseTransactions。
    // 不可使用 RefreshDatabase、DatabaseMigrations 或 DatabaseTruncation，會清空現有資料。
    ->use(DatabaseTransactions::class)
    ->in('Feature');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

function something()
{
    // ..
}

/**
 * 以超級管理員的身分登入
 */
function actingAsSuperAdmin(): User
{
    $user = User::factory()->superAdmin()->create();
    Passport::actingAs($user, [Scope::ALL->value]);

    return $user;
}

/**
 * 以只有指定權限的使用者身分登入
 */
function actingAsUserWithPermission(string ...$permissions): User
{
    $user = User::factory()->create();
    setPermissionsTeamId(1);

    foreach ($permissions as $permission) {
        $user->givePermissionTo(Permission::findOrCreate($permission, 'api'));
    }

    Passport::actingAs($user, [Scope::ALL->value]);

    return $user;
}

/**
 * 依名稱取得 seeder 建立的權限 id
 */
function permissionId(string $name): int
{
    return Permission::query()
        ->where('guard_name', 'api')
        ->where('name', $name)
        ->value('id');
}
