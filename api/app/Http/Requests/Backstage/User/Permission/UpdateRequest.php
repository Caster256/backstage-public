<?php

namespace App\Http\Requests\Backstage\User\Permission;

use App\Models\Permission;
use App\Models\Role;
use App\Services\Backstage\Permission\PermissionService;
use App\Services\Backstage\User\UserPermissionService;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateRequest extends ShowRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'role_ids' => [
                'present',
                'array',
            ],
            'role_ids.*' => [
                'integer',
                'distinct',
                Rule::exists(Role::class, 'id')->where('guard_name', PermissionService::GUARD_NAME),
            ],
            // 自選權限，角色已有的權限會自動排除
            'permission_ids' => [
                'present',
                'array',
            ],
            'permission_ids.*' => [
                'integer',
                'distinct',
                Rule::exists(Permission::class, 'id')->where('guard_name', PermissionService::GUARD_NAME),
            ],
        ];
    }

    /**
     * 格式正確後，再檢查綁定規則
     *
     * @return array<int, Closure(Validator): void>
     */
    public function after(UserPermissionService $userPermissionService): array
    {
        return [
            function (Validator $validator) use ($userPermissionService) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $violations = $userPermissionService->violations(
                    $this->user(),
                    $this->route('user'),
                    $this->roleIds(),
                    $this->permissionIds(),
                );

                foreach ($violations as $field => $messages) {
                    foreach ($messages as $message) {
                        $validator->errors()->add($field, $message);
                    }
                }
            },
        ];
    }

    /**
     * @return Collection<int, int>
     */
    public function roleIds(): Collection
    {
        return $this->collect('role_ids')->map(fn (mixed $id) => (int) $id)->values();
    }

    /**
     * @return Collection<int, int>
     */
    public function permissionIds(): Collection
    {
        return $this->collect('permission_ids')->map(fn (mixed $id) => (int) $id)->values();
    }
}
