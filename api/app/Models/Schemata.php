<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schemata extends Model
{
    /**
     * The connection name for the model.
     *
     * @var string|null
     */
    protected $connection = 'information_schema';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'SCHEMATA';
}
