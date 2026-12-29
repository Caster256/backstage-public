<?php

namespace App\Services\Backstage\Role;

use App\Enums\Http\ResponseStatus;
use App\Models\Permission;
use App\Models\Role;
use App\Services\Backstage\Permission\PermissionService;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;
use Spatie\QueryBuilder\QueryBuilder;

class RoleService
{
    /**
     * 列表每頁筆數
     */
    private const PER_PAGE = 10;

    /**
     * 取得角色列表
     */
    public function list(): LengthAwarePaginator
    {
        return QueryBuilder::for(Role::class)
            ->select(['id', 'name', 'code', 'is_enabled'])
            ->allowedFilters(
                AllowedFilter::scope('search'),
            )
            ->allowedSorts(
                AllowedSort::field('name'),
                AllowedSort::field('code'),
                AllowedSort::field('is_enabled'),
            )
            // 預設排序，同時避免排序值相同時分頁資料重複或遺漏
            ->orderByDesc('id')
            ->jsonPaginate(self::PER_PAGE, self::PER_PAGE);
    }

    /**
     * 所有角色與其綁定的權限
     *
     * @return EloquentCollection<int, Role>
     */
    public function listWithPermissions(): EloquentCollection
    {
        return Role::query()
            ->with('permissions:id')
            ->where('guard_name', PermissionService::GUARD_NAME)
            ->orderBy('id')
            ->get(['id']);
    }

    /**
     * 新增角色並綁定權限，啟用多租戶時才有 tenant_id，目前固定為 null
     */
    public function create(Collection $data): Role
    {
        return DB::transaction(function () use ($data) {
            $role = Role::create([
                ...$this->toAttributes($data),
                ...(config('permission.teams') ? ['tenant_id' => null] : []),
                'guard_name' => PermissionService::GUARD_NAME,
            ]);

            $this->syncPermissions($role, $data);

            // 取得資料庫預設值
            return $role->refresh()->load('permissions');
        });
    }

    /**
     * 修改角色並同步權限
     */
    public function update(Role $role, Collection $data): Role
    {
        return DB::transaction(function () use ($role, $data) {
            $role->update($this->toAttributes($data));

            $this->syncPermissions($role, $data);

            return $role->load('permissions');
        });
    }

    /**
     * 刪除角色，已指派給使用者時不可刪除並回傳失敗原因，成功時回傳 null
     */
    public function delete(Role $role): ?ResponseStatus
    {
        return DB::transaction(function () use ($role) {
            if ($role->users()->exists()) {
                return ResponseStatus::ROLE_IS_IN_USE;
            }

            $role->delete();

            return null;
        });
    }

    /**
     * 將驗證後的資料轉為資料表欄位
     *
     * @return array<string, mixed>
     */
    private function toAttributes(Collection $data): array
    {
        return $data->only([
            'name',
            'code',
            'remarks',
            'is_enabled',
        ])->all();
    }

    /**
     * 同步角色的權限
     */
    private function syncPermissions(Role $role, Collection $data): void
    {
        $permissions = Permission::query()
            ->where('guard_name', PermissionService::GUARD_NAME)
            ->whereKey($data->get('permission_ids', []))
            ->get();

        $role->syncPermissions($permissions);
    }
}
