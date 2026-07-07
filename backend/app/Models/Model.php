<?php

declare(strict_types=1);

namespace SmartShop\Models;

use SmartShop\Core\Database;

abstract class Model
{
    protected static string $table;
    protected static string $primaryKey = 'id';
    protected Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public static function find(int|string $id): ?array
    {
        $db = Database::getInstance();
        $table = static::$table;
        $pk = static::$primaryKey;

        return $db->fetchOne("SELECT * FROM {$table} WHERE {$pk} = ?", [$id]) ?: null;
    }

    public static function findAll(array $conditions = [], string $orderBy = '', int $limit = 0, int $offset = 0): array
    {
        $db = Database::getInstance();
        $table = static::$table;

        $where = '';
        $params = [];

        if (!empty($conditions)) {
            $clauses = [];
            foreach ($conditions as $column => $value) {
                $clauses[] = "{$column} = ?";
                $params[] = $value;
            }
            $where = 'WHERE ' . implode(' AND ', $clauses);
        }

        $order = $orderBy ? "ORDER BY {$orderBy}" : '';
        $limitClause = $limit > 0 ? "LIMIT {$limit}" : '';
        $offsetClause = $offset > 0 ? "OFFSET {$offset}" : '';

        return $db->fetchAll(
            "SELECT * FROM {$table} {$where} {$order} {$limitClause} {$offsetClause}",
            $params
        );
    }

    public static function count(array $conditions = []): int
    {
        $db = Database::getInstance();
        $table = static::$table;

        $where = '';
        $params = [];

        if (!empty($conditions)) {
            $clauses = [];
            foreach ($conditions as $column => $value) {
                $clauses[] = "{$column} = ?";
                $params[] = $value;
            }
            $where = 'WHERE ' . implode(' AND ', $clauses);
        }

        $result = $db->fetchOne("SELECT COUNT(*) as count FROM {$table} {$where}", $params);

        return (int) ($result['count'] ?? 0);
    }

    public static function create(array $data): int
    {
        $db = Database::getInstance();
        return $db->insert(static::$table, $data);
    }

    public static function update(int|string $id, array $data): int
    {
        $db = Database::getInstance();
        $pk = static::$primaryKey;

        return $db->update(static::$table, $data, "{$pk} = ?", [$id]);
    }

    public static function delete(int|string $id): int
    {
        $db = Database::getInstance();
        $pk = static::$primaryKey;

        return $db->delete(static::$table, "{$pk} = ?", [$id]);
    }

    public static function paginate(int $page = 1, int $perPage = 15, array $conditions = [], string $orderBy = ''): array
    {
        $total = static::count($conditions);
        $offset = ($page - 1) * $perPage;

        $items = static::findAll($conditions, $orderBy, $perPage, $offset);

        return [
            'items'    => $items,
            'total'    => $total,
            'page'     => $page,
            'per_page' => $perPage,
        ];
    }

    public static function where(string $column, mixed $value): ?array
    {
        $db = Database::getInstance();
        $table = static::$table;

        return $db->fetchOne("SELECT * FROM {$table} WHERE {$column} = ?", [$value]) ?: null;
    }

    public static function whereAll(string $column, mixed $value, string $orderBy = ''): array
    {
        $db = Database::getInstance();
        $table = static::$table;
        $order = $orderBy ? "ORDER BY {$orderBy}" : '';

        return $db->fetchAll("SELECT * FROM {$table} WHERE {$column} = ? {$order}", [$value]);
    }
}
