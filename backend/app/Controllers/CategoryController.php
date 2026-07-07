<?php

declare(strict_types=1);

namespace SmartShop\Controllers;

use SmartShop\Core\Request;
use SmartShop\Core\Response;
use SmartShop\Models\Category;

class CategoryController
{
    public function index(Request $request): void
    {
        $withCount = $request->get('with_count', false);

        if ($withCount) {
            $categories = Category::getWithProductCount();
        } else {
            $categories = Category::getActive();
        }

        Response::success($categories);
    }

    public function show(Request $request, string $id): void
    {
        $category = Category::find((int) $id);

        if (!$category) {
            Response::notFound('Category not found');
        }

        Response::success($category);
    }

    public function showBySlug(Request $request, string $slug): void
    {
        $category = Category::findBySlug($slug);

        if (!$category) {
            Response::notFound('Category not found');
        }

        Response::success($category);
    }

    public function store(Request $request): void
    {
        $data = $request->all();

        if (empty($data['name'])) {
            Response::validationError(['name' => 'Category name is required']);
        }

        $categoryData = [
            'name'       => $data['name'],
            'slug'       => $data['slug'] ?? strtolower(str_replace(' ', '-', $data['name'])),
            'is_active'  => (int) ($data['is_active'] ?? 1),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if (isset($data['description'])) {
            $categoryData['description'] = $data['description'];
        }

        $categoryId = Category::create($categoryData);
        $category = Category::find($categoryId);

        Response::created($category, 'Category created');
    }

    public function update(Request $request, string $id): void
    {
        $existing = Category::find((int) $id);
        if (!$existing) {
            Response::notFound('Category not found');
        }

        $data = $request->all();
        $updateData = [];
        $allowed = ['name', 'slug', 'description', 'is_active', 'sort_order'];

        foreach ($allowed as $field) {
            if (isset($data[$field])) {
                $updateData[$field] = $data[$field];
            }
        }

        if (empty($updateData)) {
            Response::error('No data to update', 400, 'NO_DATA');
        }

        $updateData['updated_at'] = date('Y-m-d H:i:s');
        Category::update((int) $id, $updateData);

        $category = Category::find((int) $id);
        Response::success($category, 'Category updated');
    }

    public function destroy(Request $request, string $id): void
    {
        $existing = Category::find((int) $id);
        if (!$existing) {
            Response::notFound('Category not found');
        }

        Category::delete((int) $id);
        Response::success(null, 'Category deleted');
    }
}
