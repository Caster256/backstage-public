<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Mattiverse\Userstamps\Traits\Userstamps;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable as AuditableInterface;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole implements AuditableInterface
{
    use AuditableTrait;
    use Userstamps;

    /**
     * {@inheritDoc}
     */
    protected $connection = 'mysql';

    /**
     * {@inheritDoc}
     */
    protected $table = 'roles';

    /**
     * {@inheritDoc}
     */
    protected $guarded = [];

    /**
     * {@inheritDoc}
     */
    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    /**
     * {@inheritDoc}
     */
    protected $auditInclude = [
        'tenant_id',
        'name',
        'guard_name',
        'status',
    ];

    /**
     * {@inheritDoc}
     */
    protected $auditEvents = [
        'created',
        'updated',
        'deleted',
    ];

    /**
     * scope a query to search
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string ...$values
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSearch(Builder $query, string ...$values): Builder
    {
        return $query->where(function ($query) use ($values) {
            foreach ($values as $value) {
                $query
                    ->orWhere('name', 'LIKE', "%{$value}%")
                    ->orWhere('code', 'LIKE', "%{$value}%");
            }
        });
    }
}
