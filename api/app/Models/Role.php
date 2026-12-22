<?php

namespace App\Models;

use Database\Factories\RoleFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Mattiverse\Userstamps\Traits\Userstamps;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable as AuditableInterface;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole implements AuditableInterface
{
    use AuditableTrait;

    /** @use HasFactory<RoleFactory> */
    use HasFactory;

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
            'is_enabled' => 'boolean',
        ];
    }

    /**
     * {@inheritDoc}
     */
    protected $auditInclude = [
        'tenant_id',
        'name',
        'code',
        'guard_name',
        'remarks',
        'is_enabled',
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
