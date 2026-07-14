<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Thin wrapper around PayMongo's Hosted Checkout API (/v2/checkout_sessions).
 * https://docs.paymongo.com/docs/payment-channels-hosted-checkout
 */
class Paymongo
{
    private const BASE_URL = 'https://api.paymongo.com/v2';

    public static function isConfigured(): bool
    {
        return filled(config('services.paymongo.secret_key'));
    }

    /**
     * Create a Checkout Session and return its checkout_url, or null on failure.
     *
     * @param array<int, array{name: string, amount: int, quantity: int}> $lineItems amount in centavos
     */
    public static function createCheckoutSession(
        array $lineItems,
        string $referenceNumber,
        string $successUrl,
        string $cancelUrl,
        ?string $customerEmail = null
    ): ?array {
        if (!self::isConfigured()) {
            return null;
        }

        try {
            $response = Http::withBasicAuth(config('services.paymongo.secret_key'), '')
                ->asJson()
                ->timeout(10)
                ->connectTimeout(5)
                ->post(self::BASE_URL . '/checkout_sessions', [
                    'data' => [
                        'attributes' => [
                            'line_items' => $lineItems,
                            'payment_method_types' => ['card', 'gcash', 'qrph'],
                            'success_url' => $successUrl,
                            'cancel_url' => $cancelUrl,
                            'reference_number' => $referenceNumber,
                            'send_email_receipt' => (bool) $customerEmail,
                            'billing' => $customerEmail ? ['email' => $customerEmail] : null,
                        ],
                    ],
                ]);
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            // Timeout, DNS failure, refused connection, etc. — never let a slow
            // or unreachable PayMongo take the customer's checkout request down.
            Log::error('PayMongo checkout session request failed: ' . $e->getMessage());
            return null;
        }

        if (!$response->successful()) {
            Log::error('PayMongo checkout session creation failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            return null;
        }

        $data = $response->json('data');

        return [
            'id' => $data['id'] ?? null,
            'checkout_url' => $data['attributes']['checkout_url'] ?? null,
        ];
    }
}
