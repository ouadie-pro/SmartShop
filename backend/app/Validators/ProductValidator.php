<?php

declare(strict_types=1);

namespace SmartShop\Validators;

class ProductValidator
{
    public static function validateCreate(array $data): array
    {
        $errors = [];

        if (empty($data['name'])) {
            $errors['name'] = 'Product name is required';
        } elseif (mb_strlen($data['name']) > 255) {
            $errors['name'] = 'Product name must not exceed 255 characters';
        }

        if (isset($data['description']) && mb_strlen($data['description']) > 65535) {
            $errors['description'] = 'Description must not exceed 65535 characters';
        }

        if (!isset($data['price'])) {
            $errors['price'] = 'Price is required';
        } elseif (!is_numeric($data['price']) || (float) $data['price'] < 0) {
            $errors['price'] = 'Price must be a non-negative number';
        }

        if (isset($data['old_price']) && $data['old_price'] !== '') {
            if (!is_numeric($data['old_price']) || (float) $data['old_price'] < 0) {
                $errors['old_price'] = 'Old price must be a non-negative number';
            } elseif ((float) $data['old_price'] <= (float) $data['price']) {
                $errors['old_price'] = 'Old price must be greater than current price';
            }
        }

        if (!isset($data['category_id'])) {
            $errors['category_id'] = 'Category is required';
        } elseif (!is_numeric($data['category_id']) || (int) $data['category_id'] <= 0) {
            $errors['category_id'] = 'Invalid category';
        }

        if (!isset($data['stock'])) {
            $errors['stock'] = 'Stock is required';
        } elseif (!is_numeric($data['stock']) || (int) $data['stock'] < 0) {
            $errors['stock'] = 'Stock must be a non-negative integer';
        }

        if (isset($data['slug']) && !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $data['slug'])) {
            $errors['slug'] = 'Slug must be lowercase alphanumeric with hyphens';
        }

        return $errors;
    }

    public static function validateUpdate(array $data): array
    {
        $errors = [];

        if (isset($data['name']) && mb_strlen($data['name']) > 255) {
            $errors['name'] = 'Product name must not exceed 255 characters';
        }

        if (isset($data['description']) && mb_strlen($data['description']) > 65535) {
            $errors['description'] = 'Description must not exceed 65535 characters';
        }

        if (isset($data['price']) && (!is_numeric($data['price']) || (float) $data['price'] < 0)) {
            $errors['price'] = 'Price must be a non-negative number';
        }

        if (isset($data['old_price']) && $data['old_price'] !== '') {
            if (!is_numeric($data['old_price']) || (float) $data['old_price'] < 0) {
                $errors['old_price'] = 'Old price must be a non-negative number';
            }
        }

        if (isset($data['category_id']) && (!is_numeric($data['category_id']) || (int) $data['category_id'] <= 0)) {
            $errors['category_id'] = 'Invalid category';
        }

        if (isset($data['stock']) && (!is_numeric($data['stock']) || (int) $data['stock'] < 0)) {
            $errors['stock'] = 'Stock must be a non-negative integer';
        }

        if (isset($data['slug']) && !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $data['slug'])) {
            $errors['slug'] = 'Slug must be lowercase alphanumeric with hyphens';
        }

        return $errors;
    }
}
