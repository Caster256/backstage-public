<?php

namespace App\Http\Requests\Backstage\Role;

use Illuminate\Validation\Rules\Unique;

class UpdateRequest extends StoreRequest
{
    /**
     * 排除目前修改的角色
     */
    protected function uniqueRole(string $column): Unique
    {
        return parent::uniqueRole($column)->ignore($this->route('role'));
    }
}
