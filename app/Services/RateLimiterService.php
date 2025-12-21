<?php

namespace App\Services;

use Illuminate\Support\Facades\RateLimiter;

class RateLimiterService
{
    public function check(string $ip, int $maxAttemps): void
    {
        if (RateLimiter::tooManyAttempts($this->key($ip), $maxAttemps)) {
            abort(429, 'Too Many Requests!');
        }
    }

    public function hit(string $ip): void
    {
        RateLimiter::hit($this->key($ip));
    }

    public function clear(string $ip): void
    {
        RateLimiter::clear($this->key($ip));
    }

    protected function key(string $ip): string
    {
        return "request-ip:$ip";
    }
}
