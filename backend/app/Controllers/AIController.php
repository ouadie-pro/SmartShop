<?php

declare(strict_types=1);

namespace SmartShop\Controllers;

use SmartShop\Core\Request;
use SmartShop\Core\Response;
use SmartShop\Services\AIService;

class AIController
{
    private AIService $aiService;

    public function __construct()
    {
        $this->aiService = new AIService();
    }

    public function generateDescription(Request $request): void
    {
        $data = $request->all();

        if (empty($data['name'])) {
            Response::validationError(['name' => 'Product name is required']);
        }

        $result = $this->aiService->generateDescription($data);

        if (!$result['success']) {
            Response::error('Failed to generate description', 500, 'AI_ERROR');
        }

        Response::success(['description' => $result['description']]);
    }

    public function getSuggestions(Request $request): void
    {
        $query = $request->get('q', '');

        if (empty($query)) {
            Response::validationError(['q' => 'Search query is required']);
        }

        $result = $this->aiService->generateSuggestions($query);

        if (!$result['success']) {
            Response::error('Failed to generate suggestions', 500, 'AI_ERROR');
        }

        Response::success(['suggestions' => $result['suggestions']]);
    }

    public function getRecommendations(Request $request): void
    {
        $user = $request->getUser();
        $data = $request->all();

        $purchaseHistory = $data['purchase_history'] ?? [];
        $viewedProducts = $data['viewed_products'] ?? [];

        $result = $this->aiService->getRecommendations(
            (int) $user['user_id'],
            $purchaseHistory,
            $viewedProducts
        );

        if (!$result['success']) {
            Response::error('Failed to generate recommendations', 500, 'AI_ERROR');
        }

        Response::success(['recommendations' => $result['recommendations']]);
    }
}
