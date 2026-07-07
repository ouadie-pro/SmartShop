<?php

declare(strict_types=1);

namespace SmartShop\Controllers;

use SmartShop\Core\Request;
use SmartShop\Core\Response;
use SmartShop\Services\ProductService;
use SmartShop\Services\ReviewService;

class ProductController
{
    private ProductService $productService;

    public function __construct()
    {
        $this->productService = new ProductService();
    }

    public function index(Request $request): void
    {
        $page = (int) $request->get('page', 1);
        $perPage = (int) $request->get('per_page', 15);
        $filters = [
            'category_id' => $request->get('category_id'),
            'is_featured' => $request->get('is_featured'),
            'search'      => $request->get('search'),
            'min_price'   => $request->get('min_price'),
            'max_price'   => $request->get('max_price'),
            'sort'        => $request->get('sort'),
        ];

        $result = $this->productService->list($page, $perPage, $filters);

        Response::paginated($result['items'], $result['total'], $result['page'], $result['per_page']);
    }

    public function show(Request $request, string $id): void
    {
        $product = $this->productService->get((int) $id);

        if (!$product) {
            Response::notFound('Product not found');
        }

        Response::success($product);
    }

    public function store(Request $request): void
    {
        $data = $request->all();
        $result = $this->productService->create($data);

        if (!$result['success']) {
            if (isset($result['errors'])) {
                Response::validationError($result['errors']);
            }
            Response::error($result['message'], 400, 'CREATE_FAILED');
        }

        Response::created($result['product'], 'Product created');
    }

    public function update(Request $request, string $id): void
    {
        $data = $request->all();
        $result = $this->productService->update((int) $id, $data);

        if (!$result['success']) {
            if (isset($result['errors'])) {
                Response::validationError($result['errors']);
            }
            Response::error($result['message'] ?? 'Update failed', 400, 'UPDATE_FAILED');
        }

        Response::success($result['product'], 'Product updated');
    }

    public function destroy(Request $request, string $id): void
    {
        $result = $this->productService->delete((int) $id);

        if (!$result['success']) {
            Response::notFound($result['message']);
        }

        Response::success(null, $result['message']);
    }

    public function featured(Request $request): void
    {
        $limit = (int) $request->get('limit', 8);
        $products = $this->productService->getFeatured($limit);

        Response::success($products);
    }
}
