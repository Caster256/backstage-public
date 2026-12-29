<?php

namespace App\Services\Backstage\Option;

use App\Enums\Option\Type;
use App\Models\Role;
use App\Services\Backstage\Permission\PermissionService;
use Illuminate\Database\Eloquent\Collection;

class OptionService
{
    public function list(Type $type): Collection
    {
        return match ($type) {
            Type::ROLE => $this->roles(),
        };
    }

    /**
     * @return Collection<int, Role>
     */
    private function roles(): Collection
    {
        return Role::query()
            ->where('guard_name', PermissionService::GUARD_NAME)
            ->orderBy('name')
            ->orderBy('id')
            ->get(['id', 'name', 'is_enabled']);
    }
}
