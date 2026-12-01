<?php

namespace App\Traits\Database\Eloquent;

trait HasCrossDatabaseRelationshipsTrait
{
    public function initializeHasCrossDatabaseRelationshipsTrait(): void
    {
        $this->setTable(
            sprintf('%s.%s', $this->getConnection()->getDatabaseName(), $this->getTable())
        );
    }
}
