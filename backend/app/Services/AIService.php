<?php

declare(strict_types=1);

namespace SmartShop\Services;

class AIService
{
    private ?string $apiKey;
    private string $endpoint;

    public function __construct()
    {
        $this->apiKey = env('AI_API_KEY');
        $this->endpoint = env('AI_ENDPOINT', 'https://api.openai.com/v1/chat/completions');
    }

    public function generateDescription(array $productData): array
    {
        $prompt = $this->buildDescriptionPrompt($productData);
        $result = $this->callAI($prompt);

        if (!$result['success']) {
            return $result;
        }

        return [
            'success'     => true,
            'description' => $result['text'],
        ];
    }

    public function generateSuggestions(string $query): array
    {
        $prompt = "Suggest relevant product search terms for: {$query}";
        $result = $this->callAI($prompt);

        if (!$result['success']) {
            return $result;
        }

        $suggestions = explode("\n", trim($result['text']));
        $suggestions = array_filter(array_map('trim', $suggestions));

        return [
            'success'     => true,
            'suggestions' => array_slice(array_values($suggestions), 0, 5),
        ];
    }

    public function getRecommendations(int $userId, array $purchaseHistory, array $viewedProducts): array
    {
        $history = array_slice($purchaseHistory, 0, 10);
        $viewed = array_slice($viewedProducts, 0, 5);

        $prompt = $this->buildRecommendationPrompt($history, $viewed);
        $result = $this->callAI($prompt);

        if (!$result['success']) {
            return $result;
        }

        $recommendations = explode("\n", trim($result['text']));
        $recommendations = array_filter(array_map('trim', $recommendations));

        return [
            'success'         => true,
            'recommendations' => array_slice(array_values($recommendations), 0, 10),
        ];
    }

    private function buildDescriptionPrompt(array $productData): string
    {
        return "Write a compelling e-commerce product description for:\n" .
               "Name: {$productData['name']}\n" .
               "Category: " . ($productData['category_name'] ?? 'General') . "\n" .
               "Key features: " . ($productData['features'] ?? 'Not specified') . "\n\n" .
               "Write in a professional yet engaging tone. Include benefits and specifications. Keep it under 200 words.";
    }

    private function buildRecommendationPrompt(array $history, array $viewed): string
    {
        $historyText = !empty($history)
            ? "Past purchases: " . implode(', ', array_column($history, 'name'))
            : 'No purchase history';

        $viewedText = !empty($viewed)
            ? "Recently viewed: " . implode(', ', array_column($viewed, 'name'))
            : 'No recently viewed items';

        return "Based on the following, suggest 5 product categories or types the customer might like:\n{$historyText}\n{$viewedText}\n\nList one suggestion per line.";
    }

    private function callAI(string|array $prompt): array
    {
        if (!$this->apiKey) {
            return $this->getMockResponse($prompt);
        }

        $messages = is_string($prompt)
            ? [['role' => 'user', 'content' => $prompt]]
            : $prompt;

        try {
            $ch = curl_init($this->endpoint);
            curl_setopt_array($ch, [
                CURLOPT_POST           => true,
                CURLOPT_HTTPHEADER     => [
                    'Content-Type: application/json',
                    'Authorization: Bearer ' . $this->apiKey,
                ],
                CURLOPT_POSTFIELDS     => json_encode([
                    'model'    => env('AI_MODEL', 'gpt-3.5-turbo'),
                    'messages' => $messages,
                    'temperature' => 0.7,
                    'max_tokens'   => 300,
                ]),
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 30,
            ]);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode !== 200) {
                return $this->getMockResponse($prompt);
            }

            $data = json_decode($response, true);
            $text = $data['choices'][0]['message']['content'] ?? '';

            return ['success' => true, 'text' => $text];
        } catch (\Throwable $e) {
            return $this->getMockResponse($prompt);
        }
    }

    private function getMockResponse(string|array $prompt): array
    {
        return [
            'success' => true,
            'text'    => 'This is a high-quality product that offers excellent value. ' .
                         'Made with premium materials and designed for durability, ' .
                         'it is perfect for everyday use. Features include modern design, ' .
                         'easy maintenance, and reliable performance.',
        ];
    }
}
