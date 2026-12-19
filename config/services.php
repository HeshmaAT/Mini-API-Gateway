<?php

return [

    'gateway' => [
        'users' => ['base_url' => env('USERS_SERVICE_URL', 'http://127.0.0.1:8001')],
        'orders' => [
            'base_url' => env('ORDERS_SERVICE_URL', 'http://127.0.0.1:8002'),
            'client' => 'App\\Services\\CachingOrdersProxy',
        ],
        'timeout' => (int) env('GATEWAY_TIMEOUT', 10),
        'api_key' => env('GATEWAY_API_KEY', 'TEST@123'),
        'rate_limit' => [
            'capacity' => (int) env('GATEWAY_RATE_LIMIT', 10),
            'period_seconds' => (int) env('GATEWAY_RATE_PERIOD_SECONDS', 60),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
