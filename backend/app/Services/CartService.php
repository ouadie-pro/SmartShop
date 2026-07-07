<?php

declare(strict_types=1);

namespace SmartShop\Services;

use SmartShop\Models\CartItem;
use SmartShop\Models\Product;

class CartService
{
    public function getCart(int $userId): array
    {
        $items = CartItem::getUserCart($userId);
        $total = CartItem::getUserCartTotal($userId);
        $count = CartItem::getCartCount($userId);

        return [
            'items' => $items,
            'total' => $total,
            'count' => $count,
        ];
    }

    public function addItem(int $userId, int $productId, int $quantity = 1): array
    {
        if ($quantity < 1) {
            return ['success' => false, 'message' => 'Quantity must be at least 1'];
        }

        $product = Product::find($productId);
        if (!$product) {
            return ['success' => false, 'message' => 'Product not found'];
        }

        $existing = CartItem::findUserProduct($userId, $productId);

        if ($existing) {
            $newQuantity = $existing['quantity'] + $quantity;

            if ($product['stock'] < $newQuantity) {
                return ['success' => false, 'message' => 'Insufficient stock'];
            }

            CartItem::updateQuantity($userId, $productId, $newQuantity);
        } else {
            if ($product['stock'] < $quantity) {
                return ['success' => false, 'message' => 'Insufficient stock'];
            }

            CartItem::create([
                'user_id'    => $userId,
                'product_id' => $productId,
                'quantity'   => $quantity,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }

        return ['success' => true, 'cart' => $this->getCart($userId)];
    }

    public function updateQuantity(int $userId, int $productId, int $quantity): array
    {
        if ($quantity < 0) {
            return ['success' => false, 'message' => 'Quantity must be 0 or more'];
        }

        $existing = CartItem::findUserProduct($userId, $productId);
        if (!$existing) {
            return ['success' => false, 'message' => 'Item not found in cart'];
        }

        if ($quantity === 0) {
            CartItem::delete($existing['id']);
        } else {
            $product = Product::find($productId);

            if ($product && $product['stock'] < $quantity) {
                return ['success' => false, 'message' => 'Insufficient stock'];
            }

            CartItem::updateQuantity($userId, $productId, $quantity);
        }

        return ['success' => true, 'cart' => $this->getCart($userId)];
    }

    public function removeItem(int $userId, int $productId): array
    {
        $existing = CartItem::findUserProduct($userId, $productId);
        if (!$existing) {
            return ['success' => false, 'message' => 'Item not found in cart'];
        }

        CartItem::delete($existing['id']);

        return ['success' => true, 'cart' => $this->getCart($userId)];
    }

    public function clearCart(int $userId): array
    {
        CartItem::clearUserCart($userId);

        return ['success' => true, 'message' => 'Cart cleared'];
    }
}
