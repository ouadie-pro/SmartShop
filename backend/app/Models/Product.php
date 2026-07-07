<?php

declare(strict_types=1);

namespace SmartShop\Models;

class Product extends Model
{
    protected static string $table = 'products';

    public static function findByCategory(int $categoryId, int $page = 1, int $perPage = 15): array
    {
        return self::paginate($page, $perPage, ['category_id' => $categoryId], 'created_at DESC');
    }

    public static function search(string $query, int $page = 1, int $perPage = 15): array
    {
        $db = \SmartShop\Core\Database::getInstance();
        $searchTerm = "%{$query}%";

        $totalResult = $db->fetchOne(
            "SELECT COUNT(*) as count FROM products WHERE name LIKE ? OR description LIKE ?",
            [$searchTerm, $searchTerm]
        );
        $total = (int) ($totalResult['count'] ?? 0);

        $offset = ($page - 1) * $perPage;
        $items = $db->fetchAll(
            "SELECT p.*, c.name as category_name
             FROM products p
             LEFT JOIN categories c ON p.category_id = c.id
             WHERE p.name LIKE ? OR p.description LIKE ?
             ORDER BY p.created_at DESC
             LIMIT {$perPage} OFFSET {$offset}",
            [$searchTerm, $searchTerm]
        );

        return [
            'items'    => $items,
            'total'    => $total,
            'page'     => $page,
            'per_page' => $perPage,
        ];
    }

    public static function getFeatured(int $limit = 8): array
    {
        return self::findAll(['is_featured' => 1], 'created_at DESC', $limit);
    }

    public static function getByPriceRange(float $min, float $max, int $page = 1, int $perPage = 15): array
    {
        $db = \SmartShop\Core\Database::getInstance();

        $totalResult = $db->fetchOne(
            "SELECT COUNT(*) as count FROM products WHERE price >= ? AND price <= ?",
            [$min, $max]
        );
        $total = (int) ($totalResult['count'] ?? 0);

        $offset = ($page - 1) * $perPage;

        $items = $db->fetchAll(
            "SELECT * FROM products WHERE price >= ? AND price <= ? ORDER BY price ASC LIMIT {$perPage} OFFSET {$offset}",
            [$min, $max]
        );

        return [
            'items'    => $items,
            'total'    => $total,
            'page'     => $page,
            'per_page' => $perPage,
        ];
    }

    public static function toPublicArray(array $product): array
    {
        if (isset($product['image'])) {
            $product['image_url'] = env('APP_URL', '') . '/storage/uploads/' . $product['image'];
        }

        return $product;
    }
}
