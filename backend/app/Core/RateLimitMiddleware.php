<?php

declare(strict_types=1);

namespace SmartShop\Core;

class RateLimitMiddleware
{
    private static array $requests = [];

    public static function handle(Request $request, ?callable $next = null): mixed
    {
        $ip = $request->getClientIp();
        $limit = env('RATE_LIMIT_PER_MINUTE', 60);
        $window = 60;

        $now = time();
        $key = "{$ip}:{$now}";

        if (!isset(self::$requests[$key])) {
            self::$requests[$key] = 0;
        }

        self::$requests[$key]++;

        $total = self::$requests[$key];

        if (self::$requests[$key] > $limit) {
            Response::error('Too many requests. Please try again later.', 429, 'RATE_LIMIT_EXCEEDED');
        }

        $remaining = $limit - $total;
        header("X-RateLimit-Limit: {$limit}");
        header("X-RateLimit-Remaining: {$remaining}");

        return $next ? $next($request) : null;
    }

    public function handleRequest(Request $request, callable $next): mixed
    {
        return self::handle($request, $next);
    }
}
