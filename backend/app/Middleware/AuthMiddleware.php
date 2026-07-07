<?php

declare(strict_types=1);

namespace SmartShop\Middleware;

use SmartShop\Core\Request;
use SmartShop\Core\Response;
use SmartShop\Helpers\JWT;

class AuthMiddleware
{
    public function handle(Request $request, callable $next): mixed
    {
        $token = $request->getBearerToken();

        if (!$token) {
            Response::unauthorized('Access token is required');
        }

        $payload = JWT::decode($token);

        if (!$payload) {
            Response::unauthorized('Invalid or expired access token');
        }

        $request->setUser($payload);

        return $next($request);
    }
}
