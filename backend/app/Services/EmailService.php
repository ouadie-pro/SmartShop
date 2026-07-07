<?php

declare(strict_types=1);

namespace SmartShop\Services;

use SmartShop\Models\Order;

class EmailService
{
    private array $config;

    public function __construct()
    {
        $this->config = require dirname(__DIR__, 2) . '/config/mail.php';
    }

    public function sendPasswordResetEmail(string $email, string $token): array
    {
        $subject = 'Password Reset - SmartShop';
        $resetUrl = env('APP_URL', '') . '/reset-password?token=' . $token;

        $body = <<<HTML
        <h2>Password Reset Request</h2>
        <p>Click the link below to reset your password:</p>
        <p><a href="{$resetUrl}">Reset Password</a></p>
        <p>This link expires in 1 hour.</p>
        <p>If you did not request this, please ignore this email.</p>
        HTML;

        return $this->send($email, $subject, $body);
    }

    public function sendOrderConfirmation(string $email, int $orderId): array
    {
        $order = Order::getWithItems($orderId);
        if (!$order) {
            return ['success' => false, 'message' => 'Order not found'];
        }

        $subject = 'Order Confirmation - #' . $order['order_number'];

        $itemsHtml = '';
        foreach ($order['items'] as $item) {
            $itemsHtml .= "<tr><td>{$item['name']}</td><td>{$item['quantity']}x</td><td>\${$item['price']}</td></tr>";
        }

        $body = <<<HTML
        <h2>Thank you for your order!</h2>
        <p>Order #{$order['order_number']}</p>
        <table border="1" cellpadding="8" cellspacing="0" style="border-collapse:collapse;">
            <thead><tr><th>Item</th><th>Qty</th><th>Price</th></tr></thead>
            <tbody>{$itemsHtml}</tbody>
        </table>
        <p><strong>Total: \${$order['total']}</strong></p>
        <p>Status: {$order['status']}</p>
        HTML;

        return $this->send($email, $subject, $body);
    }

    public function sendOrderStatusUpdate(string $email, string $orderNumber, string $status): array
    {
        $subject = "Order {$orderNumber} - Status Updated to {$status}";

        $body = <<<HTML
        <h2>Order Status Update</h2>
        <p>Order #{$orderNumber} status has been updated to: <strong>{$status}</strong></p>
        HTML;

        return $this->send($email, $subject, $body);
    }

    public function sendContactForm(array $data): array
    {
        $subject = 'Contact Form Message - SmartShop';
        $body = <<<HTML
        <h2>New Contact Form Submission</h2>
        <p><strong>Name:</strong> {$data['name']}</p>
        <p><strong>Email:</strong> {$data['email']}</p>
        <p><strong>Message:</strong></p>
        <p>{$data['message']}</p>
        HTML;

        $adminEmail = env('MAIL_ADMIN_ADDRESS', 'admin@smartshop.com');
        return $this->send($adminEmail, $subject, $body);
    }

    private function send(string $to, string $subject, string $body): array
    {
        $mailConfig = $this->config;

        if ($mailConfig['driver'] !== 'smtp' || empty($mailConfig['host'])) {
            return $this->logEmail($to, $subject, $body);
        }

        try {
            $headers = "MIME-Version: 1.0\r\n";
            $headers .= "Content-Type: text/html; charset=utf-8\r\n";
            $headers .= "From: {$mailConfig['from_name']} <{$mailConfig['from_address']}>\r\n";
            $headers .= "Reply-To: {$mailConfig['from_address']}\r\n";
            $headers .= "X-Mailer: SmartShop/" . phpversion() . "\r\n";

            $success = mail($to, $subject, $body, $headers, "-f {$mailConfig['from_address']}");

            return [
                'success' => $success,
                'message' => $success ? 'Email sent successfully' : 'Failed to send email',
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => 'Failed to send email: ' . $e->getMessage(),
            ];
        }
    }

    private function logEmail(string $to, string $subject, string $body): array
    {
        $logDir = dirname(__DIR__, 2) . '/storage/logs';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0775, true);
        }

        $logFile = $logDir . '/emails.log';
        $entry = sprintf(
            "[%s] To: %s | Subject: %s\n",
            date('Y-m-d H:i:s'),
            $to,
            $subject
        );

        file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);

        return [
            'success' => true,
            'message' => 'Email logged (mail driver not configured)',
        ];
    }
}
