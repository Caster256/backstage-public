<?php

use App\Enums\Menu\Type;
use App\Enums\Passport\Scope;
use App\Models\MenuItem;
use App\Models\Permission;
use App\Models\User;
use Laravel\Passport\Passport;

use function Pest\Laravel\getJson;

/**
 * 依 seeder 設定的權限取得選單
 */
function menuItemOf(string $permission): MenuItem
{
    return MenuItem::where('permission_id', permissionId($permission))->firstOrFail();
}

/**
 * 將回傳的選單簡化為「名稱 → 子選單」
 */
function menuNames(array $items): array
{
    return collect($items)
        ->mapWithKeys(fn (array $item) => [$item['name'] => menuNames($item['children'])])
        ->all();
}

describe('access', function () {
    it('returns 401 when no token is provided', function () {
        getJson('/api/backstage/menus')
            ->assertUnauthorized()
            ->assertExactJson(['status' => 401, 'message' => 'Unauthenticated.']);
    });

    it('returns 403 when the token only has the mfa scope', function () {
        Passport::actingAs(User::factory()->create(), [Scope::MFA->value]);

        getJson('/api/backstage/menus')->assertForbidden();
    });
});

describe('index', function () {
    it('returns the whole tree in menu order to a super admin', function () {
        actingAsSuperAdmin();

        $result = getJson('/api/backstage/menus')->assertOk()->json('result');

        expect(menuNames($result))->toBe([
            '系統管理' => [
                '訪問紀錄' => [],
                '基本資料管理' => [
                    '帳號管理' => [],
                    '角色管理' => [],
                ],
            ],
        ]);
    });

    it('returns only the menus the user can view, without internal fields', function () {
        actingAsUserWithPermission('view backstage menu system', 'view backstage menu access log');

        getJson('/api/backstage/menus')
            ->assertOk()
            ->assertExactJson([
                'status' => 200,
                'message' => 'Success.',
                'result' => [
                    [
                        'id' => menuItemOf('view backstage menu system')->id,
                        'name' => '系統管理',
                        'icon' => null,
                        'key' => null,
                        'url' => null,
                        'is_external' => false,
                        'is_new_page' => false,
                        'children' => [
                            [
                                'id' => menuItemOf('view backstage menu access log')->id,
                                'name' => '訪問紀錄',
                                'icon' => 'ScrollText',
                                'key' => 'ACCESS-LOG',
                                'url' => null,
                                'is_external' => false,
                                'is_new_page' => false,
                                'children' => [],
                            ],
                        ],
                    ],
                ],
            ]);
    });

    it('keeps a directory without visible children', function () {
        actingAsUserWithPermission('view backstage menu system', 'view backstage menu basic data');

        $result = getJson('/api/backstage/menus')->assertOk()->json('result');

        expect(menuNames($result))->toBe(['系統管理' => ['基本資料管理' => []]]);
    });

    it('hides the children of a menu the user cannot view', function () {
        actingAsUserWithPermission('view backstage menu access log', 'view backstage menu user');

        getJson('/api/backstage/menus')
            ->assertOk()
            ->assertJsonPath('result', []);
    });

    it('hides a menu that is disabled or not shown together with its children', function (string $column) {
        actingAsSuperAdmin();
        menuItemOf('view backstage menu basic data')->update([$column => false]);

        $result = getJson('/api/backstage/menus')->assertOk()->json('result');

        expect(menuNames($result))->toBe(['系統管理' => ['訪問紀錄' => []]]);
    })->with(['is_enabled', 'is_show']);

    it('shows a menu without a permission to every logged-in user', function () {
        Passport::actingAs(User::factory()->create(), [Scope::ALL->value]);
        MenuItem::create(['menu_id' => Type::BACKSTAGE, 'name' => '首頁', 'is_enabled' => true]);

        $result = getJson('/api/backstage/menus')->assertOk()->json('result');

        expect(menuNames($result))->toBe(['首頁' => []]);
    });

    it('hides a menu whose permission no longer exists', function () {
        actingAsSuperAdmin();
        menuItemOf('view backstage menu access log')->update([
            'permission_id' => Permission::max('id') + 1,
        ]);

        $result = getJson('/api/backstage/menus')->assertOk()->json('result');

        expect(menuNames($result))->toBe([
            '系統管理' => ['基本資料管理' => ['帳號管理' => [], '角色管理' => []]],
        ]);
    });
});
