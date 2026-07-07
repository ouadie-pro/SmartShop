<?php

declare(strict_types=1);

namespace SmartShop\Validators;

class AuthValidator
{
    public static function validateRegister(array $data): array
    {
        $errors = [];

        if (empty($data['name'])) {
            $errors['name'] = 'Name is required';
        } elseif (mb_strlen($data['name']) < 2) {
            $errors['name'] = 'Name must be at least 2 characters';
        } elseif (mb_strlen($data['name']) > 100) {
            $errors['name'] = 'Name must not exceed 100 characters';
        }

        if (empty($data['email'])) {
            $errors['email'] = 'Email is required';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email format';
        } elseif (mb_strlen($data['email']) > 255) {
            $errors['email'] = 'Email must not exceed 255 characters';
        }

        if (empty($data['password'])) {
            $errors['password'] = 'Password is required';
        } elseif (mb_strlen($data['password']) < 8) {
            $errors['password'] = 'Password must be at least 8 characters';
        } elseif (mb_strlen($data['password']) > 72) {
            $errors['password'] = 'Password must not exceed 72 characters';
        }

        if (isset($data['password_confirmation']) && $data['password'] !== $data['password_confirmation']) {
            $errors['password_confirmation'] = 'Passwords do not match';
        }

        return $errors;
    }

    public static function validateLogin(array $data): array
    {
        $errors = [];

        if (empty($data['email'])) {
            $errors['email'] = 'Email is required';
        }

        if (empty($data['password'])) {
            $errors['password'] = 'Password is required';
        }

        return $errors;
    }

    public static function validateForgotPassword(array $data): array
    {
        $errors = [];

        if (empty($data['email'])) {
            $errors['email'] = 'Email is required';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email format';
        }

        return $errors;
    }

    public static function validateResetPassword(array $data): array
    {
        $errors = [];

        if (empty($data['token'])) {
            $errors['token'] = 'Reset token is required';
        }

        if (empty($data['password'])) {
            $errors['password'] = 'Password is required';
        } elseif (mb_strlen($data['password']) < 8) {
            $errors['password'] = 'Password must be at least 8 characters';
        } elseif (mb_strlen($data['password']) > 72) {
            $errors['password'] = 'Password must not exceed 72 characters';
        }

        if (isset($data['password_confirmation']) && $data['password'] !== $data['password_confirmation']) {
            $errors['password_confirmation'] = 'Passwords do not match';
        }

        return $errors;
    }
}
