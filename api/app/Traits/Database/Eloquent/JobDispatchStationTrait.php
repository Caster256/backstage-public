<?php

namespace App\Traits\Database\Eloquent;

use App\Models\JobDispatchStation;
use App\Models\JobDispatchStationable;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait JobDispatchStationTrait
{
    /**
     * 關聯 job_dispatch_stations
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany
     */
    public function jobDispatchStations(): MorphToMany
    {
        return $this
            ->morphToMany(
                JobDispatchStation::class,
                'job_dispatch_stationable',
                'job_dispatch_stationables',
                'job_dispatch_stationable_id',
                'job_dispatch_station_id',
            )
            ->using(JobDispatchStationable::class)
            ->withPivot(['extra_data', 'remark', 'sort_order']);
    }
}