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

    public function build(array $types): RequestHandler
    {
        $handler = $this->gateway;

        foreach (array_reverse($types) as $type) {
            $decorator = self::DECORATORS[$type] ?? null;

            if (! $decorator) {
                throw new InvalidArgumentException("Unknown gateway decorator type: {$type}");
            }

            $handler = app()->make($decorator, ['next' => $handler]);
        }

        return $handler;
    }
}
