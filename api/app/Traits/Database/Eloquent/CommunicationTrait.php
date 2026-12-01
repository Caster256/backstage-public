<?php

namespace App\Traits\Database\Eloquent;

use App\Models\Communication;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Collection;

trait CommunicationTrait
{
    protected static function booted(): void
    {
        static::deleting(function ($model) {
            $model->communications()->delete();
        });
    }

    /**
     * Set the polymorphic relation.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany
     */
    public function communications(): MorphMany
    {
        return $this->morphMany(Communication::class, 'model');
    }

    /**
     * 同步聯絡資料
     *
     * @param \Illuminate\Support\Collection $data
     *
     * @return void
     */
    public function syncCommunication(Collection $data): void
    {
        $this->communications()->delete();

        if ($data->isEmpty()) {
            return;
        }

        foreach ($data as $communication) {
            $communicationData = collect($communication)
                ->only([
                    'method',
                    'identifier',
                    'is_primary',
                    'verified_at',
                ])
                ->toArray();

            $this->communications()->create($communicationData);
        }
    }
}
