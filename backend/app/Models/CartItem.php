<?php

declare(strict_types=1);

namespace SmartShop\Models;

class CartItem extends Model
{
    protected static string $table = 'cart_items';

    public static function getUserCart(int $userId): array
    {
        $db = \SmartShop\Core\Database::getInstance();

        return $db->fetchAll(
            "SELECT ci.*, p.name, p.price, p.old_price, p.icon, p.image, p.stock
             FROM cart_items ci
             JOIN products p ON ci.product_id = p.id
             WHERE ci.user_id = ?
             ORDER BY ci.created_at DESC",
            [$userId]
        );
    }

    public static function getUserCartTotal(int $userId): float
    {
        $db = \SmartShop\Core\Database::getInstance();

        $result = $db->fetchOne(
            "SELECT SUM(ci.quantity * p.price) as total
             FROM cart_items ci
             JOIN products p ON ci.product_id = p.id
             WHERE ci.user_id = ?",
            [$userId]
        );

        return (float) ($result['total'] ?? 0);
    }

    public static function findUserProduct(int $userId, int $productId): ?array
    {
        $db = \SmartShop\Core\Database::getInstance();

        return $db->fetchOne(
            "SELECT * FROM cart_items WHERE user_id = ? AND product_id = ?",
            [$userId, $productId]
        ) ?: null;
    }

    public static function updateQuantity(int $userId, int $productId, int $quantity): void
    {
        $db = \SmartShop\Core\Database::getInstance();

        $db->execute(
            "UPDATE cart_items SET quantity = ? WHERE user_id = ? AND product_id = ?",
            [$quantity, $userId, $productId]
        );
    }

    public static function clearUserCart(int $userId): void
    {
        $db = \SmartShop\Core\Database::getInstance();
        $db->delete(static::$table, 'user_id = ?', [$userId]);
    }

    public static function getCartCount(int $userId): int
    {
        $db = \SmartShop\Core\Database::getInstance();

        $result = $db->fetchOne(
            "SELECT SUM(quantity) as count FROM cart_items WHERE user_id = ?",
            [$userId]
        );

        return (int) ($result['count'] ?? 0);
    }
}
