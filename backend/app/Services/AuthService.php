<?php

declare(strict_types=1);

namespace SmartShop\Services;

use SmartShop\Helpers\JWT;
use SmartShop\Models\User;
use SmartShop\Models\PasswordReset;
use SmartShop\Validators\AuthValidator;

class AuthService
{
    public function register(array $data): array
    {
        $errors = AuthValidator::validateRegister($data);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $existing = User::findByEmail($data['email']);
        if ($existing) {
            return ['success' => false, 'errors' => ['email' => 'Email already registered']];
        }

        $userId = User::createUser([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => $data['password'],
        ]);

        $user = User::find($userId);
        $token = JWT::encode(['user_id' => $userId, 'role' => $user['role'] ?? 'customer']);

        return [
            'success' => true,
            'user'    => User::toPublicArray($user),
            'token'   => $token,
        ];
    }

    public function login(array $data): array
    {
        $errors = AuthValidator::validateLogin($data);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $user = User::findByEmail($data['email']);
        if (!$user) {
            return ['success' => false, 'errors' => ['email' => 'Invalid credentials']];
        }

        if (!User::verifyPassword($data['password'], $user['password'])) {
            return ['success' => false, 'errors' => ['password' => 'Invalid credentials']];
        }

        $token = JWT::encode(['user_id' => $user['id'], 'role' => $user['role'] ?? 'customer']);

        return [
            'success' => true,
            'user'    => User::toPublicArray($user),
            'token'   => $token,
        ];
    }

    public function me(int $userId): array
    {
        $user = User::find($userId);

        if (!$user) {
            return ['success' => false, 'message' => 'User not found'];
        }

        return ['success' => true, 'user' => User::toPublicArray($user)];
    }

    public function updateProfile(int $userId, array $data): array
    {
        $updateData = [];
        $allowed = ['name', 'phone', 'address'];

        foreach ($allowed as $field) {
            if (isset($data[$field])) {
                $updateData[$field] = $data[$field];
            }
        }

        if (empty($updateData)) {
            return ['success' => false, 'message' => 'No data to update'];
        }

        $updateData['updated_at'] = date('Y-m-d H:i:s');
        User::update($userId, $updateData);

        $user = User::find($userId);
        return ['success' => true, 'user' => User::toPublicArray($user)];
    }

    public function forgotPassword(string $email): array
    {
        $errors = AuthValidator::validateForgotPassword(['email' => $email]);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $user = User::findByEmail($email);
        if (!$user) {
            return ['success' => true, 'message' => 'If the email exists, a reset link has been sent'];
        }

        $token = PasswordReset::createToken($user['id']);

        return [
            'success' => true,
            'message' => 'Password reset link sent to your email',
            'token'   => $token,
        ];
    }

    public function resetPassword(array $data): array
    {
        $errors = AuthValidator::validateResetPassword($data);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $hashedToken = hash('sha256', $data['token']);
        $user = User::findByResetToken($hashedToken);

        if (!$user) {
            return ['success' => false, 'errors' => ['token' => 'Invalid or expired reset token']];
        }

        PasswordReset::markAsUsed($hashedToken);
        User::updatePassword($user['id'], $data['password']);

        return ['success' => true, 'message' => 'Password reset successfully'];
    }
}
