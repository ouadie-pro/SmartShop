<?php

declare(strict_types=1);

namespace SmartShop\Controllers;

use SmartShop\Core\Request;
use SmartShop\Core\Response;
use SmartShop\Models\Order;
use SmartShop\Models\Product;
use SmartShop\Models\User;
use SmartShop\Services\OrderService;

class AdminController
{
    private OrderService $orderService;

    public function __construct()
    {
        $this->orderService = new OrderService();
    }

    public function dashboard(Request $request): void
    {
        $totalUsers = User::count();
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $recentOrders = Order::findAll([], 'created_at DESC', 5);

        $db = \SmartShop\Core\Database::getInstance();
        $revenueResult = $db->fetchOne("SELECT COALESCE(SUM(total), 0) as revenue FROM orders WHERE status != 'cancelled'");
        $totalRevenue = (float) ($revenueResult['revenue'] ?? 0);

        Response::success([
            'total_users'    => $totalUsers,
            'total_products' => $totalProducts,
            'total_orders'   => $totalOrders,
            'total_revenue'  => $totalRevenue,
            'recent_orders'  => $recentOrders,
        ]);
    }

    public function orders(Request $request): void
    {
        $page = (int) $request->get('page', 1);
        $perPage = (int) $request->get('per_page', 15);
        $filters = [
            'status' => $request->get('status'),
        ];

        $result = $this->orderService->getAll($page, $perPage, $filters);

        Response::paginated($result['items'], $result['total'], $result['page'], $result['per_page']);
    }

    public function updateOrderStatus(Request $request, string $id): void
    {
        $data = $request->all();
        $status = $data['status'] ?? '';
        $note = $data['note'] ?? null;

        $result = $this->orderService->updateStatus((int) $id, $status, $note);

        if (!$result['success']) {
            if (isset($result['errors'])) {
                Response::validationError($result['errors']);
            }
            Response::error($result['message'], 400, 'UPDATE_FAILED');
        }

        Response::success($result['order'], 'Order status updated');
    }
}
