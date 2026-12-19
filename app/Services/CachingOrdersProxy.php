<?php

namespace App\Services;

use App\Contracts\OrdersClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class CachingOrdersProxy implements OrdersClient
{
    public function __construct(private HttpOrdersClient $client)
    {
    }

    public function send(Request $request, string $baseUrl, string $path = ''): Response
    {
        $query = http_build_query($request->query());
        $key = 'orders:get:'.hash('sha256', $baseUrl.'/'.$path.'?'.$query);
        $cache = Cache::store('file');
        $cached = $cache->get($key);

        if ($cached !== null) {
            return response($cached['body'], $cached['status'])
                ->header('Content-Type', $cached['content_type']);
        }

        $response = $this->client->send($request, $baseUrl, $path);

        if ($response->isSuccessful()) {
            $cache->put($key, [
                'body' => $response->getContent(),
                'status' => $response->getStatusCode(),
                'content_type' => $response->headers->get('Content-Type', 'application/json'),
            ], 30);
        }

        return $response;
    }
}
