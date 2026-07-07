<?php

declare(strict_types=1);

namespace SmartShop\Models;

class Review extends Model
{
    protected static string $table = 'reviews';

    public static function findByProduct(int $productId, int $page = 1, int $perPage = 15): array
    {
        $db = \SmartShop\Core\Database::getInstance();

        $totalResult = $db->fetchOne(
            "SELECT COUNT(*) as count FROM reviews WHERE product_id = ?",
            [$productId]
        );
        $total = (int) ($totalResult['count'] ?? 0);

        $offset = ($page - 1) * $perPage;

        $items = $db->fetchAll(
            "SELECT r.*, u.name as user_name
             FROM reviews r
             LEFT JOIN users u ON r.user_id = u.id
             WHERE r.product_id = ?
             ORDER BY r.created_at DESC
             LIMIT {$perPage} OFFSET {$offset}",
            [$productId]
        );

        return [
            'items'    => $items,
            'total'    => $total,
            'page'     => $page,
            'per_page' => $perPage,
        ];
    }

    public static function getAverageRating(int $productId): array
    {
        $db = \SmartShop\Core\Database::getInstance();

        $result = $db->fetchOne(
            "SELECT AVG(rating) as avg, COUNT(*) as count FROM reviews WHERE product_id = ?",
            [$productId]
        );

        return [
            'average' => round((float) ($result['avg'] ?? 0), 1),
            'count'   => (int) ($result['count'] ?? 0),
        ];
    }

    public static function hasUserReviewed(int $userId, int $productId): bool
    {
        $db = \SmartShop\Core\Database::getInstance();

        $result = $db->fetchOne(
            "SELECT id FROM reviews WHERE user_id = ? AND product_id = ?",
            [$userId, $productId]
        );

        return $result !== false;
    }
}
