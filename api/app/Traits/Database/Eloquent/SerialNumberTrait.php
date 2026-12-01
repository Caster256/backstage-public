<?php

namespace App\Traits\Database\Eloquent;

use App\Models\SerialNumber;
use Illuminate\Database\Eloquent\Relations\MorphOne;

trait SerialNumberTrait
{
    /**
     * Set the polymorphic relation.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphOne
     */
    public function serialNumber(): MorphOne
    {
        return $this->morphOne(SerialNumber::class, 'model');
    }
}
