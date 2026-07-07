<?php

declare(strict_types=1);

namespace SmartShop\Core;

class Request
{
    private array $queryParams;
    private array $body;
    private array $files;
    private array $server;
    private ?string $rawBody = null;
    private ?array $user = null;

    public function __construct()
    {
        $this->queryParams = $_GET;
        $this->files = $_FILES;
        $this->server = $_SERVER;
        $this->body = $this->parseBody();
    }

    private function parseBody(): array
    {
        $method = $this->getMethod();

        if (in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            $contentType = $this->getHeader('Content-Type');

            if (str_contains($contentType ?? '', 'application/json')) {
                $this->rawBody = file_get_contents('php://input');
                $decoded = json_decode($this->rawBody, true);

                return is_array($decoded) ? $decoded : [];
            }

            if (in_array($method, ['PUT', 'PATCH', 'DELETE'])) {
                $this->rawBody = file_get_contents('php://input');
                parse_str($this->rawBody, $parsed);

                return $parsed;
            }

            return $_POST;
        }

        return [];
    }

    public function getMethod(): string
    {
        return strtoupper($this->server['REQUEST_METHOD'] ?? 'GET');
    }

    public function getPath(): string
    {
        $path = $this->server['PATH_INFO'] ?? $this->server['REQUEST_URI'] ?? '/';
        $path = parse_url($path, PHP_URL_PATH);

        return rtrim($path, '/') ?: '/';
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->queryParams[$key] ?? $default;
    }

    public function input(string $key, mixed $default = null): mixed
    {
        return $this->body[$key] ?? $default;
    }

    public function all(): array
    {
        return $this->body;
    }

    public function file(string $key): ?array
    {
        return isset($this->files[$key]) && $this->files[$key]['error'] !== UPLOAD_ERR_NO_FILE
            ? $this->files[$key]
            : null;
    }

    public function hasFile(string $key): bool
    {
        return $this->file($key) !== null;
    }

    public function getHeader(string $name): ?string
    {
        $header = 'HTTP_' . strtoupper(str_replace('-', '_', $name));

        return $this->server[$header] ?? null;
    }

    public function getBearerToken(): ?string
    {
        $auth = $this->getHeader('Authorization');

        if ($auth && str_starts_with($auth, 'Bearer ')) {
            return substr($auth, 7);
        }

        return null;
    }

    public function wantsJson(): bool
    {
        $accept = $this->getHeader('Accept');
        return $accept !== null && str_contains($accept, 'application/json');
    }

    public function isMethod(string $method): bool
    {
        return $this->getMethod() === strtoupper($method);
    }

    public function getClientIp(): string
    {
        return $this->server['HTTP_X_FORWARDED_FOR']
            ?? $this->server['HTTP_CLIENT_IP']
            ?? $this->server['REMOTE_ADDR']
            ?? '127.0.0.1';
    }

    public function getRawBody(): ?string
    {
        return $this->rawBody;
    }

    public function setUser(array $user): void
    {
        $this->user = $user;
    }

    public function getUser(): ?array
    {
        return $this->user;
    }
}
