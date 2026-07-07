<?php

declare(strict_types=1);

namespace SmartShop\Models;

class Category extends Model
{
    protected static string $table = 'categories';

    public static function findBySlug(string $slug): ?array
    {
        return self::where('slug', $slug);
    }

    public static function getActive(): array
    {
        return self::findAll(['is_active' => 1], 'sort_order ASC');
    }

    public static function getWithProductCount(): array
    {
        $db = \SmartShop\Core\Database::getInstance();

        return $db->fetchAll(
            "SELECT c.*, COUNT(p.id) as product_count
             FROM categories c
             LEFT JOIN products p ON c.id = p.category_id
             WHERE c.is_active = 1
             GROUP BY c.id
             ORDER BY c.sort_order ASC"
        );
    }
}
