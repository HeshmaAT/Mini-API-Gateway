<?php

namespace App\Http\Decorators;

use App\Contracts\RequestHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LoggingDecorator implements RequestHandler
{
    public function __construct(private RequestHandler $next)
    {
    }

    public function handle(Request $request, string $service, string $path = ''): Response
    {
        $startedAt = microtime(true);
        $response = $this->next->handle($request, $service, $path);

        Log::info('Gateway request', [
            'method' => $request->method(),
            'path' => $request->path(),
            'status' => $response->getStatusCode(),
            'duration_ms' => round((microtime(true) - $startedAt) * 1000, 2),
        ]);

        return $response;
    }
}
