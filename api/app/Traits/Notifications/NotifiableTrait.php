<?php

namespace App\Traits\Notifications;

use App\Models\Notification;
use Illuminate\Notifications\Notifiable as BaseNotifiable;

trait NotifiableTrait
{
    use BaseNotifiable;

    /**
     * Get the entity's notifications.
     */
    public function notifications()
    {
        return $this->morphMany(Notification::class, 'notifiable')->latest();
    }
}
