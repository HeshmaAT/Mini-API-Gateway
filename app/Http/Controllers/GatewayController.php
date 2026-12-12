<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class GatewayController extends Controller
{
    public function __invoke(Request $request, string $service, string $path = '')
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
