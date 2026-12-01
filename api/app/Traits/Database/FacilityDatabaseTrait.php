<?php

namespace App\Traits\Database;

use App\Models\Facility;
use Closure;
use Illuminate\Support\Collection;

trait FacilityDatabaseTrait
{
    use DatabaseTrait;

    /**
     * Get entities.
     *
     * @param array $filter
     * @return \Illuminate\Support\Collection
     */
    public function getFacilities(array $filter = []): Collection
    {
        return Facility::query()
            ->when(isset($filter['database_names']), function ($query) use ($filter) {
                $query->whereIn('database_name', $filter['database_names']);
            })
            ->where('status', true)
            ->get();
    }

    /**
     * Get entity database names.
     *
     * @return \Illuminate\Support\Collection
     */
    public function getFacilityDatabaseNames(): Collection
    {
        return Facility::all()->pluck('database_name');
    }

    /**
     * Get existing entities.
     *
     * @return \Illuminate\Support\Collection
     */
    public function getExistingFacilities(): Collection
    {
        $existingDatabaseNames = $this->getExistingDatabaseNames();

        return $this->getFacilities([
            'database_names' => $existingDatabaseNames,
        ]);
    }

    /**
     * Get existing entity database names.
     *
     * @param bool $includeConfigDatabaseName
     * @return \Illuminate\Support\Collection
     */
    public function getExistingFacilityDatabaseNames(bool $includeConfigDatabaseName = false): Collection
    {
        $entityDatabaseNames = $this
            ->getFacilityDatabaseNames()
            ->when($includeConfigDatabaseName, function ($collection) {
                return $collection->merge([$this->getConfigDatabaseName('facility')]);
            })
            ->unique();
        $existingDatabaseNames = $this->getExistingDatabaseNames();

        return $entityDatabaseNames->intersect($existingDatabaseNames);
    }

    /**
     * Switch entity database.
     *
     * @param \Closure $callback
     * @param string $targetDatabaseName
     * @param string|null $originalDatabaseName
     * @return void
     */
    public function switchEntityDatabase(
        Closure $callback,
        string $targetDatabaseName,
        ?string $originalDatabaseName = null
    ): void {
        $connection = 'facility';
        switch_database($connection, $targetDatabaseName);

        $callback();

        if (!is_null($originalDatabaseName)) {
            switch_database($connection, $originalDatabaseName);
        }
    }
}
