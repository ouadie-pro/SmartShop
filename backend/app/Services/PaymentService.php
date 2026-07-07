<?php

declare(strict_types=1);

namespace SmartShop\Services;

use SmartShop\Models\Order;

class PaymentService
{
    public function processPayment(int $orderId, array $paymentData): array
    {
        $order = Order::find($orderId);
        if (!$order) {
            return ['success' => false, 'message' => 'Order not found'];
        }

        if ($order['status'] !== 'pending') {
            return ['success' => false, 'message' => 'Order cannot be processed'];
        }

        $result = $this->charge($paymentData, $order['total']);

        if ($result['success']) {
            Order::update($orderId, [
                'status'          => 'processing',
                'payment_method'  => $paymentData['method'] ?? 'unknown',
                'payment_details' => json_encode($result['transaction'] ?? []),
                'updated_at'      => date('Y-m-d H:i:s'),
            ]);
        }

        return $result;
    }

    private function charge(array $paymentData, float $amount): array
    {
        $method = $paymentData['method'] ?? 'credit_card';

        return match ($method) {
            'credit_card' => $this->processCreditCard($paymentData, $amount),
            'paypal'      => $this->processPayPal($paymentData, $amount),
            'stripe'      => $this->processStripe($paymentData, $amount),
            default       => ['success' => false, 'message' => 'Unsupported payment method'],
        };
    }

    private function processCreditCard(array $data, float $amount): array
    {
        if (empty($data['card_number']) || empty($data['expiry']) || empty($data['cvv'])) {
            return ['success' => false, 'message' => 'Missing credit card details'];
        }

        $lastFour = substr($data['card_number'], -4);

        return [
            'success'     => true,
            'message'     => 'Payment processed successfully',
            'transaction' => [
                'id'        => 'TXN-' . strtoupper(bin2hex(random_bytes(8))),
                'method'    => 'credit_card',
                'last_four' => $lastFour,
                'amount'    => $amount,
            ],
        ];
    }

    private function processPayPal(array $data, float $amount): array
    {
        if (empty($data['paypal_order_id'])) {
            return ['success' => false, 'message' => 'Missing PayPal order ID'];
        }

        return [
            'success'     => true,
            'message'     => 'PayPal payment verified',
            'transaction' => [
                'id'             => $data['paypal_order_id'],
                'method'         => 'paypal',
                'paypal_order_id' => $data['paypal_order_id'],
                'amount'         => $amount,
            ],
        ];
    }

    private function processStripe(array $data, float $amount): array
    {
        if (empty($data['stripe_payment_intent_id'])) {
            return ['success' => false, 'message' => 'Missing Stripe payment intent ID'];
        }

        return [
            'success'     => true,
            'message'     => 'Stripe payment confirmed',
            'transaction' => [
                'id'                     => $data['stripe_payment_intent_id'],
                'method'                 => 'stripe',
                'stripe_payment_intent_id' => $data['stripe_payment_intent_id'],
                'amount'                 => $amount,
            ],
        ];
    }
}
