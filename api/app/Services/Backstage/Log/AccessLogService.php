<?php

namespace App\Services\Backstage\Log;

use App\Enums\Filter\ListType;
use App\Models\AccessLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;
use Spatie\QueryBuilder\QueryBuilder;

class AccessLogService
{
    /**
     * 取得登入紀錄
     *
     * @param \Illuminate\Support\Collection $data
     *
     * @return \Illuminate\Database\Eloquent\Collection|\Illuminate\Pagination\LengthAwarePaginator
     */
    public function list(Collection $data): EloquentCollection|LengthAwarePaginator
    {
        $type = $data->get('type');

        $queryBuilder = QueryBuilder::for(AccessLog::class)
            ->allowedFilters(
                AllowedFilter::scope('search'),
                AllowedFilter::scope('start_date'),
            )
            ->allowedSorts(
                AllowedSort::field('date', 'created_at'),
            )
            ->with([
                'model',
            ]);

        return match ($type) {
            ListType::PAGINATION => $queryBuilder->jsonPaginate(),
            default => $queryBuilder->get()
        };
    }

    /**
     * create access log
     *
     * @param \App\Models\User|null $user
     * @param array $attributes
     * @return void
     */
    public function create(?User $user = null, array $attributes = []): void
    {
        if (is_null($user)) {
            AccessLog::query()->create($attributes);
            return;
        }

        $user->accessLogs()->create($attributes);
    }
}
