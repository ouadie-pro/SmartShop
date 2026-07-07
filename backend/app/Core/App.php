<?php

declare(strict_types=1);

namespace SmartShop\Core;

class App
{
    private Router $router;
    private Request $request;

    public function __construct()
    {
        $this->request = new Request();
        $this->router = new Router();

        $this->bootstrap();
    }

    private function bootstrap(): void
    {
        date_default_timezone_set(env('APP_TIMEZONE', 'UTC'));

        if (env('APP_DEBUG', false)) {
            ini_set('display_errors', '1');
            error_reporting(E_ALL);
        } else {
            ini_set('display_errors', '0');
            error_reporting(0);
        }

        $appConfig = require dirname(__DIR__, 2) . '/config/app.php';
        CorsMiddleware::handle($appConfig['cors']['allowed_origins'] ?? ['*']);

        $this->router->addGlobalMiddleware(RateLimitMiddleware::class);
    }

    public function getRouter(): Router
    {
        return $this->router;
    }

    public function run(): void
    {
        try {
            require dirname(__DIR__, 2) . '/routes/api.php';
            $this->router->dispatch($this->request);
        } catch (\Throwable $e) {
            $this->handleException($e);
        }
    }

    private function handleException(\Throwable $e): void
    {
        $debug = env('APP_DEBUG', false);

        $payload = [
            'success' => false,
            'message' => $debug ? $e->getMessage() : 'Internal server error',
            'code'    => 'SERVER_ERROR',
        ];

        if ($debug) {
            $payload['trace'] = $e->getTraceAsString();
            $payload['file']  = $e->getFile();
            $payload['line']  = $e->getLine();
        }

        $statusCode = $e->getCode();

        if (is_int($statusCode) && $statusCode >= 400 && $statusCode < 600) {
            http_response_code($statusCode);
        } else {
            http_response_code(500);
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
