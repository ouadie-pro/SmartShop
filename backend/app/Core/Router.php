<?php

declare(strict_types=1);

namespace SmartShop\Core;

use RuntimeException;

class Router
{
    private array $routes = [];
    private array $globalMiddleware = [];
    private array $patterns = [
        '{id}'       => '(\d+)',
        '{uuid}'     => '([a-f0-9\-]{36})',
        '{slug}'     => '([a-z0-9\-]+)',
        '{any}'      => '([^/]+)',
    ];

    public function addRoute(
        string $method,
        string $path,
        array $handler,
        array $middleware = []
    ): void {
        $this->routes[] = [
            'method'     => strtoupper($method),
            'path'       => $path,
            'handler'    => $handler,
            'middleware' => $middleware,
        ];
    }

    public function get(string $path, array $handler, array $middleware = []): void
    {
        $this->addRoute('GET', $path, $handler, $middleware);
    }

    public function post(string $path, array $handler, array $middleware = []): void
    {
        $this->addRoute('POST', $path, $handler, $middleware);
    }

    public function put(string $path, array $handler, array $middleware = []): void
    {
        $this->addRoute('PUT', $path, $handler, $middleware);
    }

    public function patch(string $path, array $handler, array $middleware = []): void
    {
        $this->addRoute('PATCH', $path, $handler, $middleware);
    }

    public function delete(string $path, array $handler, array $middleware = []): void
    {
        $this->addRoute('DELETE', $path, $handler, $middleware);
    }

    public function group(array $middleware, callable $callback): void
    {
        $previous = $this->globalMiddleware;
        $this->globalMiddleware = array_merge($this->globalMiddleware, $middleware);
        $callback($this);
        $this->globalMiddleware = $previous;
    }

    public function addGlobalMiddleware(string $middleware): void
    {
        $this->globalMiddleware[] = $middleware;
    }

    public function dispatch(Request $request): mixed
    {
        $method = $request->getMethod();
        $path = $request->getPath();

        if ($method === 'OPTIONS') {
            Response::json(null, 204);
            exit;
        }

        foreach ($this->routes as $route) {
            $pattern = $this->buildPattern($route['path']);

            if ($route['method'] !== $method) {
                continue;
            }

            if (preg_match($pattern, $path, $matches)) {
                array_shift($matches);
                $params = array_values($matches);

                $middlewareChain = array_merge(
                    $this->globalMiddleware,
                    $route['middleware']
                );

                $handler = $route['handler'];
                return $this->runMiddlewareChain(
                    $middlewareChain,
                    $request,
                    $handler,
                    $params
                );
            }
        }

        Response::json([
            'error'   => true,
            'message' => 'Route not found',
            'code'    => 'NOT_FOUND',
        ], 404);
        exit;
    }

    private function buildPattern(string $path): string
    {
        $pattern = str_replace('/', '\/', $path);
        $pattern = str_replace(
            array_keys($this->patterns),
            array_values($this->patterns),
            $pattern
        );

        return '/^' . $pattern . '$/';
    }

    private function runMiddlewareChain(
        array $middleware,
        Request $request,
        array $handler,
        array $params
    ): mixed {
        if (empty($middleware)) {
            return $this->callHandler($handler, $request, $params);
        }

        $middlewareClass = array_shift($middleware);

        if (!class_exists($middlewareClass)) {
            throw new RuntimeException("Middleware '{$middlewareClass}' not found");
        }

        $instance = new $middlewareClass();

        return $instance->handle($request, function (Request $req) use ($middleware, $handler, $params) {
            return $this->runMiddlewareChain($middleware, $req, $handler, $params);
        });
    }

    private function callHandler(array $handler, Request $request, array $params): mixed
    {
        [$class, $method] = $handler;

        if (!class_exists($class)) {
            throw new RuntimeException("Controller '{$class}' not found");
        }

        $controller = new $class();
        return $controller->{$method}($request, ...$params);
    }
}
