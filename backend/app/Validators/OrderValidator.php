<?php

declare(strict_types=1);

namespace SmartShop\Validators;

class OrderValidator
{
    public static function validateCreate(array $data): array
    {
        $errors = [];

        if (empty($data['items']) || !is_array($data['items'])) {
            $errors['items'] = 'Order must contain at least one item';
        } else {
            foreach ($data['items'] as $index => $item) {
                if (empty($item['product_id'])) {
                    $errors["items.{$index}.product_id"] = 'Product ID is required';
                } elseif (!is_numeric($item['product_id']) || (int) $item['product_id'] <= 0) {
                    $errors["items.{$index}.product_id"] = 'Invalid product ID';
                }

                if (!isset($item['quantity']) || (int) $item['quantity'] < 1) {
                    $errors["items.{$index}.quantity"] = 'Quantity must be at least 1';
                }
            }
        }

        if (empty($data['shipping_address']) || !is_array($data['shipping_address'])) {
            $errors['shipping_address'] = 'Shipping address is required';
        } else {
            $address = $data['shipping_address'];

            if (empty($address['full_name'])) {
                $errors['shipping_address.full_name'] = 'Full name is required';
            }

            if (empty($address['phone'])) {
                $errors['shipping_address.phone'] = 'Phone number is required';
            }

            if (empty($address['street'])) {
                $errors['shipping_address.street'] = 'Street address is required';
            }

            if (empty($address['city'])) {
                $errors['shipping_address.city'] = 'City is required';
            }

            if (empty($address['country'])) {
                $errors['shipping_address.country'] = 'Country is required';
            }

            if (empty($address['postal_code'])) {
                $errors['shipping_address.postal_code'] = 'Postal code is required';
            }
        }

        return $errors;
    }

    public static function validateStatusUpdate(array $data): array
    {
        $errors = [];
        $validStatuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];

        if (empty($data['status'])) {
            $errors['status'] = 'Status is required';
        } elseif (!in_array($data['status'], $validStatuses, true)) {
            $errors['status'] = 'Invalid status. Valid statuses: ' . implode(', ', $validStatuses);
        }

        if (isset($data['note']) && mb_strlen($data['note']) > 1000) {
            $errors['note'] = 'Note must not exceed 1000 characters';
        }

        return $errors;
    }
}
