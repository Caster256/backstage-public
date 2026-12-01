<?php

namespace App\Models;

use App\Enums\Permission\ActionName;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Mattiverse\Userstamps\Traits\Userstamps;
use Spatie\Permission\Models\Permission as SpatiePermission;

class Permission extends SpatiePermission
{
    use Userstamps;

    /**
     * The connection name for the model.
     *
     * @var string|null
     */
    protected $connection = 'mysql';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'permissions';

    /**
     * scope a query to ignore menu permission
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeIgnoreMenu(Builder $query): Builder
    {
        $viewActionName = ActionName::VIEW->value;

        return $query->where(function ($query) use ($viewActionName) {
            $query->where('name', 'NOT LIKE', "{$viewActionName}%")
                ->where('name', 'NOT LIKE', "%menu%");
        });
    }
}
