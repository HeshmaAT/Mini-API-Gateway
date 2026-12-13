<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GatewayDecoratorService;
use InvalidArgumentException;

class GatewayController extends Controller
{
    public function __construct(private GatewayDecoratorService $decorators)
    {
    }

    public function __invoke(Request $request, string $service, string $path = '')
    {
        $validated = $request->validate([
            'type' => ['required', 'string'],
        ]);

        $types = array_map('trim', explode(',', $validated['type']));

        try {
            $handler = $this->decorators->build($types);
        } catch (InvalidArgumentException) {
            return response()->json(['message' => 'Unknown decorator type'], 400);
        }

        return $handler->handle($request, $service, $path);
    }
}
