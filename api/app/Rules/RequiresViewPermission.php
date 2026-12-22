<?php

namespace App\Rules;

use App\Services\Backstage\Permission\PermissionService;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

/**
 * 選取的權限必須包含所屬分組與所有上層分組的檢視權限
 */
class RequiresViewPermission implements ValidationRule
{
    public function __construct(
        private readonly PermissionService $permissionService,
    ) {}

    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_array($value)) {
            return;
        }

        $selectedIds = collect($value)->map(fn (mixed $id) => (int) $id);

        $this->permissionService
            ->groupsMissingView($selectedIds)
            ->each(fn (array $group) => $fail("The :attribute field must include the view permission of {$group['name']}."));
    }
}
