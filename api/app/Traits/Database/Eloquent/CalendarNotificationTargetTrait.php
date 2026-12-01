<?php

namespace App\Traits\Database\Eloquent;

use App\Models\CalendarNotificationTarget;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Collection;

trait CalendarNotificationTargetTrait
{
    protected static function booted(): void
    {
        static::deleting(function ($model) {
            $model->calendarNotificationTargets()->delete();
        });
    }

    /**
     * Set the polymorphic relation.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany
     */
    public function calendarNotificationTargets(): MorphMany
    {
        return $this->morphMany(CalendarNotificationTarget::class, 'model');
    }

    /**
     * 同步行事曆通知對象
     *
     * @param \Illuminate\Support\Collection $data
     *
     * @return void
     */
    public function syncCalendarNotificationTarget(Collection $data): void
    {
        $this->calendarNotificationTargets()->delete();

        if ($data->isEmpty()) {
            return;
        }

        foreach ($data as $targets) {
            $targetData = collect($targets)
                ->only([
                    'method',
                    'identifier',
                    'is_primary',
                    'verified_at',
                ])
                ->toArray();

            $this->calendarNotificationTargets()->create($targetData);
        }
    }
}
