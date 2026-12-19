<?php

namespace App\Services;

use App\Contracts\ServiceClient;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ServiceClientResolver
{
    public function send(Request $request, string $service, string $path = ''): Response
    {
        $settings = config("services.gateway.{$service}");

        if (! is_array($settings) || empty($settings['base_url'])) {
            return response()->json(['message' => 'Service not configured'], 404);
        }

        $clientClass = $settings['client'] ?? HttpServiceClient::class;
        $client = app()->make($clientClass);

        if (! $client instanceof ServiceClient) {
            return response()->json(['message' => 'Invalid service client'], 500);
        }

        return $client->send($request, $settings['base_url'], $path);
    }
}
