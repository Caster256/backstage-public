<?php

namespace App\Services\Backstage\User;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\Backstage\Permission\PermissionService;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class UserPermissionService
{
    public function __construct(
        private readonly PermissionService $permissionService,
    ) {}

    /**
     * 載入帳號綁定的角色、角色權限與自選權限
     */
    public function load(User $user): User
    {
        return $user->load(['roles.permissions', 'permissions']);
    }

    /**
     * 檢查綁定內容是否符合規則，回傳各欄位的錯誤訊息
     *
     * @param  Collection<int, int>  $roleIds
     * @param  Collection<int, int>  $permissionIds
     * @return array<string, array<int, string>>
     */
    public function violations(User $actor, User $user, Collection $roleIds, Collection $permissionIds): array
    {
        $this->load($user);

        $roles = $this->findRoles($roleIds);
        $rolePermissionIds = $this->rolePermissionIds($roles);
        $addedRoles = $roles->diff($user->roles);
        $changedRoles = $addedRoles->merge($user->roles->diff($roles));

        // 角色已有的權限會自動排除，不影響實際權限，因此不視為異動
        $changedPermissionIds = $this->symmetricDiff($user->permissions->pluck('id'), $permissionIds)
            ->diff($rolePermissionIds);

        $errors = ['role_ids' => [], 'permission_ids' => []];

        foreach ($addedRoles->where('is_enabled', false) as $role) {
            $errors['role_ids'][] = "The role {$role->name} is disabled and cannot be assigned.";
        }

        foreach ($this->permissionService->groupsMissingView($rolePermissionIds->merge($permissionIds)) as $group) {
            $errors['permission_ids'][] = "The permission ids field must include the view permission of {$group['name']}.";
        }

        if (! $actor->is_super_admin) {
            $isSelf = $actor->is($user);
            $ownPermissionIds = $actor->getAllPermissions()->pluck('id');

            if ($isSelf && $changedRoles->isNotEmpty()) {
                $errors['role_ids'][] = 'You cannot change your own roles.';
            }

            if ($isSelf && $changedPermissionIds->isNotEmpty()) {
                $errors['permission_ids'][] = 'You cannot change your own permissions.';
            }

            foreach ($changedRoles as $role) {
                if ($role->permissions->pluck('id')->diff($ownPermissionIds)->isNotEmpty()) {
                    $errors['role_ids'][] = "The role {$role->name} has permissions that you do not have.";
                }
            }

            if ($changedPermissionIds->diff($ownPermissionIds)->isNotEmpty()) {
                $errors['permission_ids'][] = 'You can only add or remove permissions that you have.';
            }
        }

        return array_filter($errors);
    }

    /**
     * 以傳入的內容覆蓋帳號綁定的角色與自選權限
     *
     * @param  Collection<int, int>  $roleIds
     * @param  Collection<int, int>  $permissionIds
     */
    public function update(User $user, Collection $roleIds, Collection $permissionIds): User
    {
        return DB::transaction(function () use ($user, $roleIds, $permissionIds) {
            $directPermissionIds = $permissionIds->diff($this->rolePermissionIds($this->findRoles($roleIds)));

            $this->sync($user, 'roles', $roleIds);
            $this->sync($user, 'permissions', $directPermissionIds);

            return $this->load($user);
        });
    }

    /**
     * 有異動時才同步並寫入稽核紀錄
     *
     * @param  Collection<int, int>  $ids
     */
    private function sync(User $user, string $relation, Collection $ids): void
    {
        $table = $user->{$relation}()->getRelated()->getTable();
        $currentIds = $user->{$relation}()->pluck("{$table}.id");

        if ($this->symmetricDiff($currentIds, $ids)->isEmpty()) {
            return;
        }

        $user->auditSync($relation, $ids->values()->all(), columns: ["{$table}.id", "{$table}.name"]);
    }

    /**
     * @param  Collection<int, int>  $roleIds
     * @return EloquentCollection<int, Role>
     */
    private function findRoles(Collection $roleIds): EloquentCollection
    {
        return Role::query()
            ->with('permissions')
            ->where('guard_name', PermissionService::GUARD_NAME)
            ->whereKey($roleIds)
            ->get();
    }

    /**
     * 啟用中的角色帶來的權限 id，停用的角色不給予權限
     *
     * @param  EloquentCollection<int, Role>  $roles
     * @return Collection<int, int>
     */
    private function rolePermissionIds(EloquentCollection $roles): Collection
    {
        return $roles
            ->where('is_enabled', true)
            ->flatMap(fn (Role $role) => $role->permissions->map(fn (Permission $permission) => $permission->id))
            ->unique()
            ->values();
    }

    /**
     * @param  Collection<int, int>  $current
     * @param  Collection<int, int>  $new
     * @return Collection<int, int>
     */
    private function symmetricDiff(Collection $current, Collection $new): Collection
    {
        return $current->diff($new)->merge($new->diff($current))->values();
    }
}
