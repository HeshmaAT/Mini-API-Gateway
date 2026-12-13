<?php

namespace App\Services;

use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Cache;

class TokenBucket
{
    public function consume(string $identity): array
    {
        $capacity = max(1, (int) config('services.gateway.rate_limit.capacity', 10));
        $period = max(1, (int) config('services.gateway.rate_limit.period_seconds', 60));
        $refillPerSecond = $capacity / $period;
        $key = 'gateway:token-bucket:'.hash('sha256', $identity);

        try {
            return Cache::lock($key.':lock', 5)->block(1, function () use ($key, $capacity, $period, $refillPerSecond) {
                $now = microtime(true);
                $bucket = Cache::get($key, ['tokens' => $capacity, 'updated_at' => $now]);
                $tokens = min($capacity, $bucket['tokens'] + max(0, $now - $bucket['updated_at']) * $refillPerSecond);

                if ($tokens >= 1) {
                    Cache::put($key, ['tokens' => $tokens - 1, 'updated_at' => $now], $period);

                    return ['allowed' => true, 'retry_after' => 0];
                }

                Cache::put($key, ['tokens' => $tokens, 'updated_at' => $now], $period);

                return [
                    'allowed' => false,
                    'retry_after' => max(1, (int) ceil((1 - $tokens) / $refillPerSecond)),
                ];
            });
        } catch (LockTimeoutException) {
            return ['allowed' => false, 'retry_after' => 1];
        }
    }
}
