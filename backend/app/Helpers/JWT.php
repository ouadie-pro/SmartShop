<?php

declare(strict_types=1);

namespace SmartShop\Helpers;

use RuntimeException;

class JWT
{
    private static function getSecret(): string
    {
        return env('JWT_SECRET', 'your-256-bit-secret');
    }

    public static function encode(array $payload): string
    {
        $header = self::base64Encode(json_encode([
            'typ' => 'JWT',
            'alg' => 'HS256',
        ]));

        $payload['iss'] = $payload['iss'] ?? env('JWT_ISSUER', 'SmartShop');
        $payload['iat'] = $payload['iat'] ?? time();
        $payload['exp'] = $payload['exp'] ?? time() + (int) env('JWT_EXPIRY', 3600);

        $payloadEncoded = self::base64Encode(json_encode($payload));
        $signature = self::base64Encode(
            hash_hmac('sha256', "{$header}.{$payloadEncoded}", self::getSecret(), true)
        );

        return "{$header}.{$payloadEncoded}.{$signature}";
    }

    public static function decode(string $token): ?array
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return null;
        }

        [$header, $payload, $signature] = $parts;

        $expectedSignature = self::base64Encode(
            hash_hmac('sha256', "{$header}.{$payload}", self::getSecret(), true)
        );

        if (!hash_equals($expectedSignature, $signature)) {
            return null;
        }

        $data = json_decode(self::base64Decode($payload), true);

        if (!$data || !isset($data['exp']) || $data['exp'] < time()) {
            return null;
        }

        return $data;
    }

    private static function base64Encode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private static function base64Decode(string $data): string
    {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $data .= str_repeat('=', 4 - $remainder);
        }

        return base64_decode(strtr($data, '-_', '+/'));
    }
}
