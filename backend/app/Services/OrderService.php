<?php

declare(strict_types=1);

namespace SmartShop\Services;

use SmartShop\Models\Order;
use SmartShop\Models\OrderItem;
use SmartShop\Models\OrderStatus;
use SmartShop\Models\CartItem;
use SmartShop\Validators\OrderValidator;

class OrderService
{
    public function list(int $userId, int $page, int $perPage): array
    {
        $result = Order::findByUser($userId, $page, $perPage);
        $result['items'] = array_map([Order::class, 'toPublicArray'], $result['items']);

        return $result;
    }

    public function get(int $orderId, int $userId): ?array
    {
        $order = Order::getWithItems($orderId);

        if (!$order) {
            return null;
        }

        if ($order['user_id'] !== $userId) {
            return null;
        }

        return Order::toPublicArray($order);
    }

    public function createFromCart(int $userId, array $shippingAddress): array
    {
        $cartItems = CartItem::getUserCart($userId);

        if (empty($cartItems)) {
            return ['success' => false, 'message' => 'Cart is empty'];
        }

        $errors = OrderValidator::validateCreate([
            'items'            => $cartItems,
            'shipping_address' => $shippingAddress,
        ]);

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $subtotal = 0;
        $items = [];

        foreach ($cartItems as $item) {
            if ($item['stock'] < $item['quantity']) {
                return [
                    'success' => false,
                    'message' => "Insufficient stock for {$item['name']}",
                ];
            }

            $subtotal += $item['price'] * $item['quantity'];
            $items[] = [
                'product_id' => $item['product_id'],
                'quantity'   => $item['quantity'],
                'price'      => $item['price'],
            ];
        }

        $tax = round($subtotal * 0.1, 2);
        $shipping = $subtotal >= 100 ? 0 : 9.99;
        $total = round($subtotal + $tax + $shipping, 2);

        $orderId = Order::createOrder(
            $userId,
            $items,
            $shippingAddress,
            $subtotal,
            $tax,
            $shipping,
            $total
        );

        CartItem::clearUserCart($userId);

        $order = Order::getWithItems($orderId);
        return ['success' => true, 'order' => Order::toPublicArray($order)];
    }

    public function getAll(int $page, int $perPage, array $filters = []): array
    {
        $conditions = [];

        if (!empty($filters['status'])) {
            $conditions['status'] = $filters['status'];
        }

        $orderBy = 'created_at DESC';
        $result = Order::paginate($page, $perPage, $conditions, $orderBy);
        $result['items'] = array_map([Order::class, 'toPublicArray'], $result['items']);

        return $result;
    }

    public function updateStatus(int $orderId, string $status, ?string $note = null): array
    {
        $order = Order::find($orderId);
        if (!$order) {
            return ['success' => false, 'message' => 'Order not found'];
        }

        $errors = OrderValidator::validateStatusUpdate(['status' => $status, 'note' => $note]);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        Order::update($orderId, [
            'status'     => $status,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        OrderStatus::create([
            'order_id'   => $orderId,
            'status'     => $status,
            'note'       => $note ?? "Status changed to {$status}",
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $order = Order::getWithItems($orderId);
        return ['success' => true, 'order' => Order::toPublicArray($order)];
    }
}
