<?php

namespace App\Traits\Database\Eloquent;

use App\Enums\Http\ResponseStatus;
use App\Exceptions\ApiHttpException;
use App\Models\Consumable;
use App\Models\ConsumableBatchNo;
use App\Models\ConsumableStockDetail;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Symfony\Component\HttpFoundation\Response;

trait ConsumableStockDetailTrait
{
    /**
     * Set the polymorphic relation.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany
     */
    public function consumableStockDetails(): MorphMany
    {
        return $this->morphMany(ConsumableStockDetail::class, 'adjustment');
    }

    /**
     * Set the polymorphic relation.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphOne
     */
    public function latestConsumableStockDetail(): MorphOne
    {
        return $this->morphOne(ConsumableStockDetail::class, 'adjustment')->latestOfMany();
    }

    /**
     * 新增資料
     *
     * @param \App\Models\Consumable $consumable
     * @param int $adjustmentQuantity
     * @param \App\Models\ConsumableBatchNo|null $consumableStockNo
     * @param int|null $consumableQuantity
     * @param int|null $consumableBatchNoQuantity
     * @param int|null $adjustedStockQuantity
     *
     * @return void
     */
    public function createStockDetail(
        Consumable $consumable,
        int $adjustmentQuantity,
        ?ConsumableBatchNo $consumableStockNo = null,
        ?int $consumableQuantity = null,
        ?int $consumableBatchNoQuantity = null,
        ?int $adjustedStockQuantity = null,
        bool $isCover = false,
    ): void {
        // 耗材總數量
        $consumableQuantity ??= $consumable->getCurrentStockQuantity(false);
        // 批號總數量
        $consumableBatchNoQuantity ??= $consumableStockNo?->consumableStockDetails()
            ->sum('adjustment_quantity') ?? 0;

        $currentStockQuantity = $consumable->is_batch_no_manage
            ? $consumableBatchNoQuantity
            : $consumableQuantity;

        $adjustedStockQuantity ??= $currentStockQuantity + $adjustmentQuantity;
        if ($adjustedStockQuantity < 0) {
            throw new ApiHttpException(
                ResponseStatus::CURRENT_STOCK_QUANTITY_INSUFFICIENTY,
                Response::HTTP_BAD_REQUEST,
            );
        }

        $attributes = collect([
            'consumable_id' => $consumable->id,
            'consumable_batch_no_id' => $consumable->is_batch_no_manage
                ? $consumableStockNo?->id
                : null,
            'adjustment_quantity' => $adjustmentQuantity,
            'adjusted_stock_quantity' => $adjustedStockQuantity,
            'is_cover' => $isCover,
        ]);

        $this->consumableStockDetails()->create($attributes->all());

        // 回補批號總數量
        if ($consumable->is_batch_no_manage) {
            $consumableStockNo?->update([
                'current_stock_quantity' => $adjustedStockQuantity,
            ]);
        }

        // 回補耗材總數量
        $consumable->update([
            'current_stock_quantity_sortable' => $consumable->getCurrentStockQuantity(false),
        ]);
    }

    /**
     * 取得對應的總數量
     *
     * @param bool $includeCover
     * @param int|null $consumableBatchNoId
     *
     * @return int
     */
    public function getTotalQuantity(bool $includeCover = false, ?int $consumableBatchNoId = null): int
    {
        return $this->consumableStockDetails()
            ->when(!$includeCover, function ($query) {
                return $query->where('is_cover', false);
            })
            ->when($consumableBatchNoId, function ($query) use ($consumableBatchNoId) {
                return $query->where('consumable_batch_no_id', $consumableBatchNoId);
            })
            ->sum('adjustment_quantity');
    }
}
