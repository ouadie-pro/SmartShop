<?php

declare(strict_types=1);

namespace SmartShop\Controllers;

use SmartShop\Core\Request;
use SmartShop\Core\Response;
use SmartShop\Services\OrderService;

class OrderController
{
    private OrderService $orderService;

    public function __construct()
    {
        $this->orderService = new OrderService();
    }

    public function index(Request $request): void
    {
        $user = $request->getUser();
        $page = (int) $request->get('page', 1);
        $perPage = (int) $request->get('per_page', 15);

        $result = $this->orderService->list((int) $user['user_id'], $page, $perPage);

        Response::paginated($result['items'], $result['total'], $result['page'], $result['per_page']);
    }

    public function show(Request $request, string $id): void
    {
        $user = $request->getUser();
        $order = $this->orderService->get((int) $id, (int) $user['user_id']);

        if (!$order) {
            Response::notFound('Order not found');
        }

        Response::success($order);
    }

    public function store(Request $request): void
    {
        $user = $request->getUser();
        $data = $request->all();

        $shippingAddress = $data['shipping_address'] ?? [];

        $result = $this->orderService->createFromCart((int) $user['user_id'], $shippingAddress);

        if (!$result['success']) {
            if (isset($result['errors'])) {
                Response::validationError($result['errors']);
            }
            Response::error($result['message'], 400, 'ORDER_FAILED');
        }

        Response::created($result['order'], 'Order placed successfully');
    }
}
