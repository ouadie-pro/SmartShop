<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Helpers/env.php';

$envPath = dirname(__DIR__) . '/.env';
if (file_exists($envPath)) {
    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        if (str_contains($line, '=')) {
            [$key, $value] = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            $value = trim($value, '"\'');
            $_ENV[$key] = $value;
            putenv("{$key}={$value}");
        }
    }
}

require_once dirname(__DIR__) . '/app/Core/Autoloader.php';

$autoloader = new \SmartShop\Core\Autoloader();
$autoloader->register();

$app = new \SmartShop\Core\App();
$app->run();
