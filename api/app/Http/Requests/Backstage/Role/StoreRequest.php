<?php

namespace App\Http\Requests\Backstage\Role;

use App\Models\Permission;
use App\Models\Role;
use App\Rules\RequiresViewPermission;
use App\Services\Backstage\Permission\PermissionService;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

class StoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:125',
                $this->uniqueRole('name'),
            ],
            'code' => [
                'required',
                'string',
                'max:50',
                $this->uniqueRole('code'),
            ],
            'remarks' => [
                'nullable',
                'string',
                'max:10000',
            ],
            'is_enabled' => [
                'boolean',
            ],
            'permission_ids' => [
                'present',
                'array',
                app(RequiresViewPermission::class),
            ],
            'permission_ids.*' => [
                'integer',
                'distinct',
                Rule::exists(Permission::class, 'id')->where('guard_name', PermissionService::GUARD_NAME),
            ],
        ];
    }

    /**
     * 角色欄位不可重複。啟用多租戶時才有 tenant_id，且為 null 時資料庫的 unique index 不會檢查，需由驗證處理
     */
    protected function uniqueRole(string $column): Unique
    {
        return Rule::unique(Role::class, $column)
            ->where('guard_name', PermissionService::GUARD_NAME)
            ->when(config('permission.teams'), fn (Unique $rule) => $rule->whereNull('tenant_id'));
    }
}
