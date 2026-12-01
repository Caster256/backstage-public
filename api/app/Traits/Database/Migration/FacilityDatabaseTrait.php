<?php

namespace App\Traits\Database\Migration;

use App\Models\Facility;
use App\Traits\Database\FacilityDatabaseTrait as EloquentFacilityDatabaseTrait;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

trait FacilityDatabaseTrait
{
    use EloquentFacilityDatabaseTrait;

    /**
     * Get entity database names.
     *
     * @return \Illuminate\Support\Collection
     */
    public function getFacilityDatabaseNames(): Collection
    {
        $facility = new Facility;

        return Schema::connection($facility->getConnectionName())->hasTable($facility->getTable())
            ? $facility->pluck('database_name')
            : collect();
    }
}
