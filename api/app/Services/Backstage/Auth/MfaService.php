<?php

namespace App\Services\Backstage\Auth;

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
