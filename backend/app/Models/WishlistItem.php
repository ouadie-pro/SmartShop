<?php

declare(strict_types=1);

namespace SmartShop\Models;

class WishlistItem extends Model
{
    protected static string $table = 'wishlist_items';

    public static function getUserWishlist(int $userId): array
    {
        $db = \SmartShop\Core\Database::getInstance();

        return $db->fetchAll(
            "SELECT wi.*, p.name, p.price, p.old_price, p.icon, p.image
             FROM wishlist_items wi
             JOIN products p ON wi.product_id = p.id
             WHERE wi.user_id = ?
             ORDER BY wi.created_at DESC",
            [$userId]
        );
    }

    public static function isWishlisted(int $userId, int $productId): bool
    {
        $db = \SmartShop\Core\Database::getInstance();

        $result = $db->fetchOne(
            "SELECT id FROM wishlist_items WHERE user_id = ? AND product_id = ?",
            [$userId, $productId]
        );

        return $result !== false;
    }

    public static function toggle(int $userId, int $productId): array
    {
        $existing = self::findUserProduct($userId, $productId);

        if ($existing) {
            self::delete($existing['id']);
            return ['action' => 'removed', 'wishlisted' => false];
        }

        self::create([
            'user_id'    => $userId,
            'product_id' => $productId,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return ['action' => 'added', 'wishlisted' => true];
    }

    private static function findUserProduct(int $userId, int $productId): ?array
    {
        $db = \SmartShop\Core\Database::getInstance();

        return $db->fetchOne(
            "SELECT * FROM wishlist_items WHERE user_id = ? AND product_id = ?",
            [$userId, $productId]
        ) ?: null;
    }
}
