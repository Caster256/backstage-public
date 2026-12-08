<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class AccessLog extends Model
{
    /**
     * {@inheritDoc}
     */
    protected $connection = 'mysql';

    /**
     * {@inheritDoc}
     */
    protected $table = 'access_logs';

    /**
     * {@inheritDoc}
     */
    protected $guarded = [];

    /**
     * {@inheritDoc}
     */
    protected $casts = [
        'context' => 'array',
        'success' => 'boolean',
    ];

    /**
     * Get the parent imageable model (user or post).
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphTo
     */
    public function model(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * 篩選開始日期
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $startDate
     * @param string|null $endDate
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeStartDate(Builder $query, string $startDate, ?string $endDate = null): Builder
    {
        if (is_null($endDate)) {
            return $query->where(function ($query) use ($startDate) {
                $query->whereDate('created_at', '<=', $startDate)
                    ->orWhereNull('created_at');
            });
        } else {
            return $query->where(function ($query) use ($startDate, $endDate) {
                $query
                    ->where(function ($query) use ($startDate, $endDate) {
                        $query
                            ->whereDate('created_at', '>=', $startDate)
                            ->whereDate('created_at', '<=', $endDate);
                    })
                    ->orWhereNull('created_at');
            });
        }
    }

    /**
     * 篩選開始日期
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param array $values
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSearch(Builder $query, array ...$values): Builder
    {
        return $query->where(function ($query) use ($values) {
            foreach ($values as $value) {
                $query
                    ->orWhere('ip_address', 'LIKE', "%$value")
                    ->orWhereHas('model', function (Builder $query) use ($value) {
                        $query->where(function (Builder $query) use ($value) {
                            $query
                                ->where('name', 'LIKE', "%{$value}%")
                                ->orWhere('account', 'LIKE', "%{$value}%");
                        });
                    });
            }
        });
    }
}
