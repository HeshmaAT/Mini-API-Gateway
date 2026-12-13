<?php

namespace App\Services;

use App\Contracts\RequestHandler;
use App\Http\Decorators\AuthDecorator;
use App\Http\Decorators\LoggingDecorator;
use App\Http\Decorators\RateLimitDecorator;
use InvalidArgumentException;

class GatewayDecoratorService
{
    private const DECORATORS = [
        'auth' => AuthDecorator::class,
        'log' => LoggingDecorator::class,
        'rate_limit' => RateLimitDecorator::class,
    ];

    public function __construct(private GatewayHandler $gateway)
    {
    }

    public function build(string $type): RequestHandler
    {
        $decorator = self::DECORATORS[$type] ?? null;

        return app()->make($decorator, ['next' => $this->gateway]);
    }
}
