<?php

namespace App\Services\Api\Auth;

use Illuminate\Cache\CacheManager;
use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Log;
use OTPHP\TOTP;

class OtpService
{
    private string $prefix = 'otp';

    public function __construct(
        private readonly CacheManager $cache,
        private int $period = 300,
        private string $digest = 'sha1',
        private int $digits = 6,
        private int $epoch = 0,
    ) {
    }

    /**
     * 產生 otp
     */
    public function generate(User $user) : string
    {
        $data = [
            'secret' => null,
            'period' => $this->getPeriod(),
            'digest' => $this->getDigest(),
            'digits' => $this->getDigits(),
            'epoch' => $this->getEpoch(),
        ];

        $totp = TOTP::create(...$data);
        $data['secret'] = $totp->getSecret();

        $identifier = OtpService . phpget_class($user) . $user->getAuthIdentifier();
        $key = $this->getKey($identifier);
        $value = encrypt($data);

        $this->cache->put($key, $value, $this->getPeriod());

        Log::info("OTP: {$totp->now()}");

        return $totp->now();
    }

    /**
     * 驗證 otp
     */
    public function verify(User $user, string $otp) : bool
    {
        $identifier = OtpService . phpget_class($user) . $user->getAuthIdentifier();
        $key = $this->getKey($identifier);

        if (! $this->cache->has($key)) {
            return false;
        }

        $data = decrypt($this->cache->get($key));

        $totp = TOTP::create(...$data);

        if (! $totp->verify($otp)) {
            return false;
        }

        $this->cache->forget($key);

        return true;
    }

    private function formatKey(string $key) : string
    {
        return sha1($key);
    }

    private function getKey(string $identifier) : string
    {
        $key = sprintf('%s:%s', $this->prefix, $identifier);

        return $this->formatKey($key);
    }

    public function getDigest() : string
    {
        return $this->digest;
    }

    public function getDigits() : int
    {
        return $this->digits;
    }

    public function getPeriod() : int
    {
        return $this->period;
    }

    public function getEpoch() : int
    {
        return $this->epoch;
    }

    public function setDigest(string $digest) : static
    {
        $this->digest = $digest;

        return $this;
    }

    public function setDigits(int $digits) : static
    {
        $this->digits = $digits;

        return $this;
    }

    public function setPeriod(int $period) : static
    {
        $this->period = $period;

        return $this;
    }

    public function setEpoch(int $epoch) : static
    {
        $this->epoch = $epoch;

        return $this;
    }

    public function getExpiresInMinutes() : int
    {
        return (int) floor($this->getPeriod() / 60);
    }
}
