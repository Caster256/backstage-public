<?php

namespace App\Models;

use App\Enums\Menu\Type;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Kalnoy\Nestedset\NodeTrait;
use Mattiverse\Userstamps\Traits\Userstamps;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable as AuditableInterface;

class MenuItem extends Model implements AuditableInterface
{
    use AuditableTrait;
    use NodeTrait;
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
    protected $table = 'menu_items';

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => 'boolean',
            'is_external' => 'boolean',
            'is_new_page' => 'boolean',
            'is_show' => 'boolean',
            'menu_id' => Type::class,
        ];
    }

    /**
     * mapping to lft column
     */
    public function getLftName()
    {
        return 'lft';
    }

    /**
     * mapping to rgt column
     */
    public function getRgtName()
    {
        return 'rgt';
    }

    /**
     * nestedset scope
     *
     * @return array|null
     */
    protected function getScopeAttributes(): ?array
    {
        return ['menu_id'];
    }

    /**
     * {@inheritDoc}
     */
    protected $auditInclude = [
        'name',
        'icon',
        'status',
    ];

    /**
     * {@inheritDoc}
     */
    protected $auditEvents = [
        'updated',
    ];

    /**
     * relationship with menu
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class, 'menu_id');
    }

    /**
     * relationship with permission
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function permission(): BelongsTo
    {
        return $this->belongsTo(Permission::class, 'permission_id');
    }
}
