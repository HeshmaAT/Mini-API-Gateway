<?php

namespace App\Http\Decorators;

use App\Contracts\RequestHandler;
use App\Services\TokenBucket;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RateLimitDecorator implements RequestHandler
{
    public function __construct(
        private RequestHandler $next,
        private TokenBucket $bucket,
    ) {
    }

    public function handle(Request $request, string $service, string $path = ''): Response
    {
        $identity = $request->header('X-API-Key') ?: $request->ip() ?: 'anonymous';
        $result = $this->bucket->consume($identity);

        if (! $result['allowed']) {
            return response()->json(['message' => 'Too Many Requests'], 429)
                ->header('Retry-After', (string) $result['retry_after']);
        }

        return $this->next->handle($request, $service, $path);
    }
}
