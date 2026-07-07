<?php

declare(strict_types=1);

namespace SmartShop\Controllers;

use SmartShop\Core\Request;
use SmartShop\Core\Response;
use SmartShop\Models\User;

class UserController
{
    public function index(Request $request): void
    {
        $page = (int) $request->get('page', 1);
        $perPage = (int) $request->get('per_page', 15);

        $result = User::paginate($page, $perPage, [], 'created_at DESC');
        $result['items'] = array_map([User::class, 'toPublicArray'], $result['items']);

        Response::paginated($result['items'], $result['total'], $result['page'], $result['per_page']);
    }

    public function show(Request $request, string $id): void
    {
        $user = User::find((int) $id);

        if (!$user) {
            Response::notFound('User not found');
        }

        Response::success(User::toPublicArray($user));
    }

    public function destroy(Request $request, string $id): void
    {
        $existing = User::find((int) $id);
        if (!$existing) {
            Response::notFound('User not found');
        }

        User::delete((int) $id);
        Response::success(null, 'User deleted');
    }
}
