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

        $handler = $this->decorators->build($validated['type']);

        return $handler->handle($request, $service, $path);
    }
}
