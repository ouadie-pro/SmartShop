<?php

declare(strict_types=1);

namespace SmartShop\Controllers;

use SmartShop\Core\Request;
use SmartShop\Core\Response;
use SmartShop\Services\CartService;

class CartController
{
    private CartService $cartService;

    public function __construct()
    {
        $this->cartService = new CartService();
    }

    public function index(Request $request): void
    {
        $user = $request->getUser();
        $cart = $this->cartService->getCart((int) $user['user_id']);

        Response::success($cart);
    }

    public function add(Request $request): void
    {
        $user = $request->getUser();
        $data = $request->all();

        $productId = (int) ($data['product_id'] ?? 0);
        $quantity = (int) ($data['quantity'] ?? 1);

        if ($productId <= 0) {
            Response::validationError(['product_id' => 'Valid product ID is required']);
        }

        $result = $this->cartService->addItem((int) $user['user_id'], $productId, $quantity);

        if (!$result['success']) {
            Response::error($result['message'], 400, 'CART_ERROR');
        }

        Response::success($result['cart'], 'Item added to cart');
    }

    public function update(Request $request, string $productId): void
    {
        $user = $request->getUser();
        $data = $request->all();

        $quantity = (int) ($data['quantity'] ?? 0);

        $result = $this->cartService->updateQuantity(
            (int) $user['user_id'],
            (int) $productId,
            $quantity
        );

        if (!$result['success']) {
            Response::error($result['message'], 400, 'CART_ERROR');
        }

        Response::success($result['cart'], 'Cart updated');
    }

    public function remove(Request $request, string $productId): void
    {
        $user = $request->getUser();

        $result = $this->cartService->removeItem(
            (int) $user['user_id'],
            (int) $productId
        );

        if (!$result['success']) {
            Response::error($result['message'], 400, 'CART_ERROR');
        }

        Response::success($result['cart'], 'Item removed from cart');
    }

    public function clear(Request $request): void
    {
        $user = $request->getUser();
        $result = $this->cartService->clearCart((int) $user['user_id']);

        Response::success(null, $result['message']);
    }
}
