<?php

declare(strict_types=1);

use SmartShop\Core\Router;
use SmartShop\Middleware\AuthMiddleware;
use SmartShop\Middleware\AdminMiddleware;
use SmartShop\Controllers\AuthController;
use SmartShop\Controllers\ProductController;
use SmartShop\Controllers\CategoryController;
use SmartShop\Controllers\OrderController;
use SmartShop\Controllers\CartController;
use SmartShop\Controllers\UserController;
use SmartShop\Controllers\AdminController;
use SmartShop\Controllers\AIController;
use SmartShop\Controllers\EmailController;

/** @var Router $router */

$router->post('/auth/register', [AuthController::class, 'register']);
$router->post('/auth/login', [AuthController::class, 'login']);

$router->post('/auth/forgot-password', [AuthController::class, 'forgotPassword']);
$router->post('/auth/reset-password', [AuthController::class, 'resetPassword']);

$router->get('/products', [ProductController::class, 'index']);
$router->get('/products/featured', [ProductController::class, 'featured']);
$router->get('/products/{id}', [ProductController::class, 'show']);

$router->get('/categories', [CategoryController::class, 'index']);
$router->get('/categories/{id}', [CategoryController::class, 'show']);
$router->get('/categories/slug/{slug}', [CategoryController::class, 'showBySlug']);

$router->group([AuthMiddleware::class], function (Router $router) {
    $router->get('/auth/me', [AuthController::class, 'me']);
    $router->put('/auth/profile', [AuthController::class, 'updateProfile']);

    $router->get('/cart', [CartController::class, 'index']);
    $router->post('/cart', [CartController::class, 'add']);
    $router->put('/cart/{id}', [CartController::class, 'update']);
    $router->delete('/cart/{id}', [CartController::class, 'remove']);
    $router->delete('/cart', [CartController::class, 'clear']);

    $router->get('/orders', [OrderController::class, 'index']);
    $router->post('/orders', [OrderController::class, 'store']);
    $router->get('/orders/{id}', [OrderController::class, 'show']);

    $router->post('/email/contact', [EmailController::class, 'contact']);
    $router->post('/email/order-confirmation/{orderId}', [EmailController::class, 'sendOrderConfirmation']);

    $router->post('/ai/generate-description', [AIController::class, 'generateDescription']);
    $router->get('/ai/suggestions', [AIController::class, 'getSuggestions']);
    $router->post('/ai/recommendations', [AIController::class, 'getRecommendations']);
});

$router->group([AuthMiddleware::class, AdminMiddleware::class], function (Router $router) {
    $router->get('/admin/dashboard', [AdminController::class, 'dashboard']);

    $router->get('/admin/orders', [AdminController::class, 'orders']);
    $router->put('/admin/orders/{id}/status', [AdminController::class, 'updateOrderStatus']);

    $router->post('/admin/products', [ProductController::class, 'store']);
    $router->put('/admin/products/{id}', [ProductController::class, 'update']);
    $router->delete('/admin/products/{id}', [ProductController::class, 'destroy']);

    $router->get('/admin/users', [UserController::class, 'index']);
    $router->get('/admin/users/{id}', [UserController::class, 'show']);
    $router->delete('/admin/users/{id}', [UserController::class, 'destroy']);

    $router->post('/admin/categories', [CategoryController::class, 'store']);
    $router->put('/admin/categories/{id}', [CategoryController::class, 'update']);
    $router->delete('/admin/categories/{id}', [CategoryController::class, 'destroy']);
});
