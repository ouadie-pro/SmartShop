<?php

declare(strict_types=1);

namespace SmartShop\Models;

class User extends Model
{
    protected static string $table = 'users';

    public static function findByEmail(string $email): ?array
    {
        return self::where('email', $email);
    }

    public static function findByResetToken(string $token): ?array
    {
        $db = self::getDatabaseInstance();

        return $db->fetchOne(
            "SELECT u.* FROM users u
             INNER JOIN password_resets pr ON u.id = pr.user_id
             WHERE pr.token = ?
             AND pr.expires_at > NOW()
             AND pr.used = 0",
            [$token]
        ) ?: null;
    }

    private static function getDatabaseInstance(): \SmartShop\Core\Database
    {
        return \SmartShop\Core\Database::getInstance();
    }

    public static function createUser(array $data): int
    {
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]);
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        return self::create($data);
    }

    public static function updatePassword(int $userId, string $password): int
    {
        return self::update($userId, [
            'password'   => password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    public static function toPublicArray(array $user): array
    {
        unset($user['password']);

        return $user;
    }
}
