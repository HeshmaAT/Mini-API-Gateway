<?php

namespace App\Services;

use App\Contracts\RequestHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;

class GatewayHandler implements RequestHandler
{
    public function handle(Request $request, string $service, string $path = ''): Response
    {
        $baseUrl = config("services.gateway.{$service}.base_url");

        if (! $baseUrl) {
            return response()->json(['message' => 'Service not configured'], 404);
        }

        $url = rtrim($baseUrl, '/').'/'.$path;

        $upstream = Http::send($request->method(), $url, [
            'query' => $request->query(),
            'body' => $request->getContent(),
        ]);

        return response($upstream->body(), $upstream->status())
            ->header('Content-Type', $upstream->header('Content-Type', 'application/json'));
    }
}
