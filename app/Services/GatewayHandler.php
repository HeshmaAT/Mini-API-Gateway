<?php

namespace App\Services;

use App\Contracts\RequestHandler;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GatewayHandler implements RequestHandler
{
    public function __construct(private ServiceClientResolver $clients)
    {
    }

    public function handle(Request $request, string $service, string $path = ''): Response
    {
        return $this->clients->send($request, $service, $path);
    }
}
