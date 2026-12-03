<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;

#[Hidden(['re486'])]
class PasswordHistory extends Model
{
    /**
     * {@inheritDoc}
     */
    protected $connection = 'mysql';

    /**
     * {@inheritDoc}
     */
    protected $table = 'password_histories';

    /**
     * {@inheritDoc}
     */
    protected $guarded = [];

    /**
     * {@inheritDoc}
     */
    protected $casts = [
        're486' => 'hashed',
        'expires_at' => 'immutable_datetime',
    ];
}
