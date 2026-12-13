<?php

namespace App\Http\Decorators;

use App\Contracts\RequestHandler;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthDecorator implements RequestHandler
{
    public function __construct(private RequestHandler $next)
    {
    }

    public function handle(Request $request, string $service, string $path = ''): Response
    {
        $expectedKey = (string) config('services.gateway.api_key', '');
        $providedKey = (string) $request->header('Heshmat', '');

        if ($expectedKey === '' || ! hash_equals($expectedKey, $providedKey)) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        return $this->next->handle($request, $service, $path);
    }
}
