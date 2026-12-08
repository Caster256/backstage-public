<?php

namespace App\Services\Backstage\RateLimiter;

use Illuminate\Cache\RateLimiter;
use Illuminate\Support\InteractsWithTime;

class RateLimiterService
{
    use InteractsWithTime;

    private RateLimiter $limiter;

    public function __construct(
        private readonly string $key,
        private readonly int    $maxAttempts = 5,
        private readonly int $interval = 1
    ) {
        $this->limiter = app(RateLimiter::class);
    }

    public static function make(
        string $key,
        int $maxAttempts = 5,
        int $interval = 1
    ) : static {
        return new static($key, $maxAttempts, $interval);
    }

    /**
     * 是否嘗試太多次
     *
     * @return bool
     */
    public function hasTooManyAttempts() : bool
    {
        return $this->limiter->tooManyAttempts($this->key, $this->getMaxAttempts());
    }

    /**
     * 增加嘗試次數
     *
     * @return void
     */
    public function incrementAttempts() : void
    {
        $this->limiter->hit($this->key, $this->getInterval() * 60);
    }

    /**
     * 取得 response headers
     *
     * @return array
     */
    public function getHeaders() : array
    {
        $headers = [
            'X-RateLimit-Limit' => $this->getMaxAttempts(),
        ];

        if ($this->hasTooManyAttempts()) {
            $retryAfter = $this->limiter->availableIn($this->key);

            $headers['X-RateLimit-Remaining'] = 0;
            $headers['Retry-After'] = $retryAfter;
            $headers['X-RateLimit-Reset'] = $this->availableAt($retryAfter);
        } else {
            $headers['X-RateLimit-Remaining'] = $this->getRemainingAttempts();
        }

        return $headers;
    }

    /**
     * 清除嘗試次數
     *
     * @return void
     */
    public function clearAttempts() : void
    {
        $this->limiter->clear($this->key);
    }

    /**
     * 取得最大嘗試次數
     *
     * @return int
     */
    public function getMaxAttempts() : int
    {
        return $this->maxAttempts;
    }

    /**
     * 取得時間範圍
     *
     * @return int
     */
    public function getInterval() : int
    {
        return $this->interval;
    }

    /**
     * 取得剩餘的嘗試次數
     *
     * @return int
     */
    public function getRemainingAttempts() : int
    {
        return $this->limiter->retriesLeft($this->key, $this->getMaxAttempts());
    }
}
