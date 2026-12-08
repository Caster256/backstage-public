<?php

namespace App\Services\Api\Auth;

class MfaService
{
    /**
     * Determine if mfa is enabled.
     *
     * @return bool
     */
    public function isEnabled(): bool
    {
        return config('mfa.enabled');
    }
}
