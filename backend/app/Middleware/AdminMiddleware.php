<?php

declare(strict_types=1);

namespace SmartShop\Middleware;

use SmartShop\Core\Request;
use SmartShop\Core\Response;

class AdminMiddleware
{
    public function handle(Request $request, callable $next): mixed
    {
        $user = $request->getUser();

        if (!$user || !isset($user['role']) || $user['role'] !== 'admin') {
            Response::forbidden('Admin access required');
        }

        return $next($request);
    }
}
