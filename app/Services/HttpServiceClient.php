<?php

namespace App\Services;

use App\Contracts\ServiceClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;

class HttpServiceClient implements ServiceClient
{
    public function send(Request $request, string $baseUrl, string $path = ''): Response
    {
        $url = rtrim($baseUrl, '/').'/'.$path;
        $upstream = Http::timeout((int) config('services.gateway.timeout', 10))
            ->send($request->method(), $url, [
                'query' => $request->query(),
                'body' => $request->getContent(),
            ]);

        return response($upstream->body(), $upstream->status())
            ->header('Content-Type', $upstream->header('Content-Type', 'application/json'));
    }
}
