<?php

declare(strict_types=1);

namespace SmartShop\Controllers;

use SmartShop\Core\Request;
use SmartShop\Core\Response;
use SmartShop\Services\EmailService;

class EmailController
{
    private EmailService $emailService;

    public function __construct()
    {
        $this->emailService = new EmailService();
    }

    public function contact(Request $request): void
    {
        $data = $request->all();

        if (empty($data['name'])) {
            Response::validationError(['name' => 'Name is required']);
        }

        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            Response::validationError(['email' => 'Valid email is required']);
        }

        if (empty($data['message'])) {
            Response::validationError(['message' => 'Message is required']);
        }

        $result = $this->emailService->sendContactForm($data);

        if (!$result['success']) {
            Response::error('Failed to send message', 500, 'EMAIL_ERROR');
        }

        Response::success(null, 'Message sent successfully');
    }

    public function sendOrderConfirmation(Request $request, string $orderId): void
    {
        $user = $request->getUser();

        $result = $this->emailService->sendOrderConfirmation(
            $user['email'] ?? '',
            (int) $orderId
        );

        if (!$result['success']) {
            Response::error('Failed to send confirmation', 500, 'EMAIL_ERROR');
        }

        Response::success(null, 'Order confirmation sent');
    }
}
