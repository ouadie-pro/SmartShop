<?php

declare(strict_types=1);

namespace SmartShop\Controllers;

use SmartShop\Core\Request;
use SmartShop\Core\Response;
use SmartShop\Services\AuthService;

class AuthController
{
    private AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    public function register(Request $request): void
    {
        $data = $request->all();
        $result = $this->authService->register($data);

        if (!$result['success']) {
            Response::validationError($result['errors']);
        }

        Response::created([
            'user'  => $result['user'],
            'token' => $result['token'],
        ], 'Registration successful');
    }

    public function login(Request $request): void
    {
        $data = $request->all();
        $result = $this->authService->login($data);

        if (!$result['success']) {
            Response::error($result['errors']['email'] ?? 'Invalid credentials', 401, 'AUTH_FAILED', $result['errors']);
        }

        Response::success([
            'user'  => $result['user'],
            'token' => $result['token'],
        ], 'Login successful');
    }

    public function me(Request $request): void
    {
        $user = $request->getUser();
        $result = $this->authService->me((int) $user['user_id']);

        if (!$result['success']) {
            Response::notFound('User not found');
        }

        Response::success($result['user']);
    }

    public function updateProfile(Request $request): void
    {
        $user = $request->getUser();
        $data = $request->all();
        $result = $this->authService->updateProfile((int) $user['user_id'], $data);

        if (!$result['success']) {
            Response::error($result['message'] ?? 'Update failed', 400, 'UPDATE_FAILED');
        }

        Response::success($result['user'], 'Profile updated');
    }

    public function forgotPassword(Request $request): void
    {
        $data = $request->all();
        $email = $data['email'] ?? '';
        $result = $this->authService->forgotPassword($email);

        if (!$result['success']) {
            Response::validationError($result['errors']);
        }

        Response::success(['token' => $result['token'] ?? null], $result['message']);
    }

    public function resetPassword(Request $request): void
    {
        $data = $request->all();
        $result = $this->authService->resetPassword($data);

        if (!$result['success']) {
            Response::error('Password reset failed', 400, 'RESET_FAILED', $result['errors'] ?? null);
        }

        Response::success(null, $result['message']);
    }
}
