<?php

namespace App\Traits\Database\Eloquent;

use App\Enums\Review\Status;
use App\Models\Review;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

trait ReviewTrait
{
    /**
     * Set the polymorphic relation.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany
     */
    public function reviews(): MorphMany
    {
        return $this->morphMany(Review::class, 'model');
    }

    /**
     * 取得最後一筆資料
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphOne
     */
    public function lastReview(): MorphOne
    {
        return $this->morphOne(Review::class, 'model')->latestOfMany();
    }

    /**
     * 取得最後一筆審核通過的資料
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphOne
     */
    public function lastApprovedReview(): MorphOne
    {
        return $this
            ->morphOne(Review::class, 'model')
            ->where('status', Status::APPROVED)
            ->latestOfMany();
    }
}
