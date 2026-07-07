<?php

declare(strict_types=1);

return [
    'name'      => env('APP_NAME', 'SmartShop'),
    'env'       => env('APP_ENV', 'production'),
    'debug'     => filter_var(env('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOLEAN),
    'url'       => env('APP_URL', 'http://localhost/SmartShop'),
    'timezone'  => env('APP_TIMEZONE', 'UTC'),
    'jwt'       => [
        'secret' => env('JWT_SECRET', 'your-256-bit-secret'),
        'issuer' => env('JWT_ISSUER', 'SmartShop'),
        'expiry' => (int) env('JWT_EXPIRY', 3600),
    ],
    'cors'      => [
        'allowed_origins' => explode(',', env('CORS_ALLOWED_ORIGINS', 'http://localhost')),
    ],
    'rate_limit' => (int) env('RATE_LIMIT_PER_MINUTE', 60),
    'upload'    => [
        'max_size'       => (int) env('UPLOAD_MAX_SIZE', 5242880),
        'allowed_types'  => explode(',', env('UPLOAD_ALLOWED_TYPES', 'jpg,jpeg,png,gif,webp')),
    ],
];
