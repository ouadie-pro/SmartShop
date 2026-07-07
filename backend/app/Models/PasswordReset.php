<?php

declare(strict_types=1);

namespace SmartShop\Models;

class PasswordReset extends Model
{
    protected static string $table = 'password_resets';

    public static function createToken(int $userId): string
    {
        $token = bin2hex(random_bytes(32));

        self::create([
            'user_id'    => $userId,
            'token'      => hash('sha256', $token),
            'expires_at' => date('Y-m-d H:i:s', strtotime('+1 hour')),
            'used'       => 0,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return $token;
    }

    public static function markAsUsed(string $token): void
    {
        $db = \SmartShop\Core\Database::getInstance();

        $db->execute(
            "UPDATE password_resets SET used = 1 WHERE token = ?",
            [$token]
        );
    }

    public static function cleanExpired(): void
    {
        $db = \SmartShop\Core\Database::getInstance();

        $db->execute(
            "DELETE FROM password_resets WHERE expires_at < NOW()"
        );
    }
}
