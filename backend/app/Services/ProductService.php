<?php

declare(strict_types=1);

namespace SmartShop\Services;

use SmartShop\Models\Product;
use SmartShop\Models\Review;
use SmartShop\Validators\ProductValidator;

class ProductService
{
    public function list(int $page, int $perPage, array $filters = []): array
    {
        $conditions = [];

        if (!empty($filters['category_id'])) {
            $conditions['category_id'] = (int) $filters['category_id'];
        }

        if (!empty($filters['is_featured'])) {
            $conditions['is_featured'] = 1;
        }

        if (!empty($filters['search'])) {
            $result = Product::search($filters['search'], $page, $perPage);
        } elseif (!empty($filters['min_price']) && !empty($filters['max_price'])) {
            $result = Product::getByPriceRange(
                (float) $filters['min_price'],
                (float) $filters['max_price'],
                $page,
                $perPage
            );
        } else {
            $orderBy = $filters['sort'] ?? 'created_at DESC';
            $result = Product::paginate($page, $perPage, $conditions, $orderBy);
        }

        $result['items'] = array_map([Product::class, 'toPublicArray'], $result['items']);

        return $result;
    }

    public function get(int $id): ?array
    {
        $product = Product::find($id);

        if (!$product) {
            return null;
        }

        $product = Product::toPublicArray($product);
        $product['average_rating'] = Review::getAverageRating($id);

        return $product;
    }

    public function create(array $data): array
    {
        $errors = ProductValidator::validateCreate($data);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $productData = [
            'name'        => $data['name'],
            'description' => $data['description'] ?? '',
            'price'       => (float) $data['price'],
            'category_id' => (int) $data['category_id'],
            'stock'       => (int) $data['stock'],
            'created_at'  => date('Y-m-d H:i:s'),
            'updated_at'  => date('Y-m-d H:i:s'),
        ];

        if (isset($data['slug'])) {
            $productData['slug'] = $data['slug'];
        }

        if (isset($data['old_price']) && $data['old_price'] !== '') {
            $productData['old_price'] = (float) $data['old_price'];
        }

        if (isset($data['is_featured'])) {
            $productData['is_featured'] = (int) $data['is_featured'];
        }

        $productId = Product::create($productData);

        $product = Product::find($productId);
        return ['success' => true, 'product' => Product::toPublicArray($product)];
    }

    public function update(int $id, array $data): array
    {
        $existing = Product::find($id);
        if (!$existing) {
            return ['success' => false, 'message' => 'Product not found'];
        }

        $errors = ProductValidator::validateUpdate($data);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $updateData = [];
        $allowed = ['name', 'description', 'price', 'old_price', 'category_id', 'stock', 'slug', 'is_featured'];

        foreach ($allowed as $field) {
            if (isset($data[$field])) {
                $updateData[$field] = $data[$field];
            }
        }

        if (empty($updateData)) {
            return ['success' => false, 'message' => 'No data to update'];
        }

        $updateData['updated_at'] = date('Y-m-d H:i:s');
        Product::update($id, $updateData);

        $product = Product::find($id);
        return ['success' => true, 'product' => Product::toPublicArray($product)];
    }

    public function delete(int $id): array
    {
        $existing = Product::find($id);
        if (!$existing) {
            return ['success' => false, 'message' => 'Product not found'];
        }

        Product::delete($id);
        return ['success' => true, 'message' => 'Product deleted successfully'];
    }

    public function getFeatured(int $limit = 8): array
    {
        $products = Product::getFeatured($limit);
        return array_map([Product::class, 'toPublicArray'], $products);
    }
}
