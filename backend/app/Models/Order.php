<?php

declare(strict_types=1);

namespace SmartShop\Models;

class Order extends Model
{
    protected static string $table = 'orders';

    public static function findByUser(int $userId, int $page = 1, int $perPage = 15): array
    {
        return self::paginate($page, $perPage, ['user_id' => $userId], 'created_at DESC');
    }

    public static function findByOrderNumber(string $orderNumber): ?array
    {
        return self::where('order_number', $orderNumber);
    }

    public static function getWithItems(int $orderId): ?array
    {
        $order = self::find($orderId);
        if (!$order) {
            return null;
        }

        $order['items'] = OrderItem::findByOrder($orderId);
        $order['status_history'] = OrderStatus::findByOrder($orderId);

        return $order;
    }

    public static function generateOrderNumber(): string
    {
        $prefix = 'ORD-' . date('Y') . '-';
        $random = strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));

        return $prefix . $random;
    }

    public static function createOrder(int $userId, array $items, array $shippingAddress, float $subtotal, float $tax, float $shipping, float $total): int
    {
        $db = \SmartShop\Core\Database::getInstance();
        $db->beginTransaction();

        try {
            $orderNumber = self::generateOrderNumber();

            $orderId = self::create([
                'user_id'          => $userId,
                'order_number'     => $orderNumber,
                'status'           => 'pending',
                'subtotal'         => $subtotal,
                'tax'              => $tax,
                'shipping_cost'    => $shipping,
                'total'            => $total,
                'shipping_address' => json_encode($shippingAddress),
                'created_at'       => date('Y-m-d H:i:s'),
                'updated_at'       => date('Y-m-d H:i:s'),
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id'   => $orderId,
                    'product_id' => $item['product_id'],
                    'quantity'   => $item['quantity'],
                    'price'      => $item['price'],
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            }

            OrderStatus::create([
                'order_id'   => $orderId,
                'status'     => 'pending',
                'note'       => 'Order placed successfully',
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            $db->commit();

            return $orderId;
        } catch (\Throwable $e) {
            $db->rollback();
            throw $e;
        }
    }

    public static function toPublicArray(array $order): array
    {
        if (isset($order['shipping_address']) && is_string($order['shipping_address'])) {
            $order['shipping_address'] = json_decode($order['shipping_address'], true);
        }

        return $order;
    }
}

class OrderItem extends Model
{
    protected static string $table = 'order_items';

    public static function findByOrder(int $orderId): array
    {
        $db = \SmartShop\Core\Database::getInstance();

        return $db->fetchAll(
            "SELECT oi.*, p.name, p.icon, p.image
             FROM order_items oi
             LEFT JOIN products p ON oi.product_id = p.id
             WHERE oi.order_id = ?
             ORDER BY oi.id ASC",
            [$orderId]
        );
    }
}

class OrderStatus extends Model
{
    protected static string $table = 'order_statuses';

    public static function findByOrder(int $orderId): array
    {
        return self::whereAll('order_id', $orderId, 'created_at DESC');
    }
}
